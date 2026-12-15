<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\ShipCertificate;
use App\Models\CertificateHistory;

class CertificatesController extends Controller
{
    public function index()
    {
        $certificates = ShipCertificate::with('history')->latest('expiry_date')->get();
        $stats = [
            'total' => $certificates->count(),
            'active' => $certificates->filter(fn($c) => in_array($c->status, ['ACTIVE', 'PERMANENT']))->count(),
            'soon' => $certificates->where('status', 'EXPIRING SOON')->count(),
            'expired' => $certificates->where('status', 'EXPIRED')->count(),
        ];
        return view('pages.shipping.certificates', compact('certificates', 'stats'));
    }

    public function apiIndex()
    {
        try {
            $certificates = ShipCertificate::with('history')
                ->latest('expiry_date')
                ->get()
                ->map(function ($c) {
                    $status = 'ACTIVE';
                    $certType = $c->cert_type ?? 'FULL';

                    if ($certType === 'PERMANENT') {
                        $status = 'PERMANENT';
                    } elseif ($c->expiry_date) {
                        $delta = $c->expiry_date->diffInDays(now());
                        if ($delta < 0) {
                            $status = 'EXPIRED';
                        } elseif ($delta <= 30) {
                            $status = 'EXPIRING SOON';
                        }
                    }

                    // Fetch renewal history
                    $history = $c->history()
                        ->latest('created_at')
                        ->take(5)
                        ->get()
                        ->map(function ($h) {
                            return [
                                'renewed_at' => $h->created_at ? $h->created_at->format('Y-m-d') : null,
                                'cert_number' => $h->cert_number,
                                'expiry_date' => $h->expiry_date ? $h->expiry_date->format('Y-m-d') : null,
                            ];
                        })
                        ->toArray();

                    return [
                        'id' => $c->id,
                        'ship_name' => $c->ship_name,
                        'cert_name' => $c->cert_name,
                        'cert_number' => $c->cert_number,
                        'issue_date' => $c->issue_date?->format('Y-m-d') ?? '',
                        'expiry_date' => $c->expiry_date?->format('Y-m-d') ?? '-',
                        'issuing_authority' => $c->issuing_authority,
                        'document_path' => $c->document_path,
                        'status' => $status,
                        'cert_type' => $certType,
                        'endorse_1_date' => $c->endorse_1_date?->format('Y-m-d') ?? '',
                        'endorse_2_date' => $c->endorse_2_date?->format('Y-m-d') ?? '',
                        'endorse_3_date' => $c->endorse_3_date?->format('Y-m-d') ?? '',
                        'endorse_4_date' => $c->endorse_4_date?->format('Y-m-d') ?? '',
                        'days_left' => $c->expiry_date ? now()->diffInDays($c->expiry_date) : null,
                        'history' => $history,
                    ];
                })
                ->toArray();

            return response()->json(['success' => true, 'data' => $certificates]);
        } catch (\Exception $e) {
            Log::error('API Certificates Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'ship_name' => 'required|string',
                'cert_name' => 'required|string',
                'cert_number' => 'required|string|unique:ship_certificates',
                'issue_date' => 'required|date',
                'expiry_date' => 'nullable|date|after:issue_date',
                'issuing_authority' => 'required|string',
                'cert_type' => 'required|in:FULL,INTERIM,PERMANENT',
                'endorse_1_date' => 'nullable|date',
                'endorse_2_date' => 'nullable|date',
                'endorse_3_date' => 'nullable|date',
                'endorse_4_date' => 'nullable|date',
                'document' => 'nullable|file|max:10240', // 10MB
            ]);

            $documentPath = null;
            if ($request->hasFile('document') && $request->file('document')->isValid()) {
                $path = $request->file('document')->store('uploads/certificates', 'public');
                $documentPath = 'storage/' . $path;
            }

            $cert = ShipCertificate::create([
                'ship_name' => $validated['ship_name'],
                'cert_name' => $validated['cert_name'],
                'cert_number' => $validated['cert_number'],
                'issue_date' => $validated['issue_date'],
                'expiry_date' => $validated['expiry_date'] ?? null,
                'issuing_authority' => $validated['issuing_authority'],
                'document_path' => $documentPath,
                'cert_type' => $validated['cert_type'],
                'endorse_1_date' => $validated['endorse_1_date'] ?? null,
                'endorse_2_date' => $validated['endorse_2_date'] ?? null,
                'endorse_3_date' => $validated['endorse_3_date'] ?? null,
                'endorse_4_date' => $validated['endorse_4_date'] ?? null,
                'status' => $validated['cert_type'] === 'PERMANENT' ? 'PERMANENT' : 'ACTIVE',
            ]);

            // Log audit
            \Log::info("Added certificate {$cert->cert_name} for {$cert->ship_name}");

            return response()->json(['success' => true, 'data' => $cert]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $cert = ShipCertificate::findOrFail($id);

            $validated = $request->validate([
                'ship_name' => 'sometimes|required|string',
                'cert_name' => 'sometimes|required|string',
                'cert_number' => 'sometimes|required|string|unique:ship_certificates,cert_number,' . $id,
                'issue_date' => 'sometimes|required|date',
                'expiry_date' => 'nullable|date|after:issue_date',
                'issuing_authority' => 'sometimes|required|string',
                'cert_type' => 'sometimes|required|in:FULL,INTERIM,PERMANENT',
                'endorse_1_date' => 'nullable|date',
                'endorse_2_date' => 'nullable|date',
                'endorse_3_date' => 'nullable|date',
                'endorse_4_date' => 'nullable|date',
                'document' => 'nullable|file|max:10240',
            ]);

            if ($request->hasFile('document') && $request->file('document')->isValid()) {
                // Delete old document if exists
                if ($cert->document_path) {
                    \Storage::delete('public/' . str_replace('storage/', '', $cert->document_path));
                }
                $path = $request->file('document')->store('uploads/certificates', 'public');
                $cert->document_path = 'storage/' . $path;
            }

            $cert->ship_name = $validated['ship_name'] ?? $cert->ship_name;
            $cert->cert_name = $validated['cert_name'] ?? $cert->cert_name;
            $cert->cert_number = $validated['cert_number'] ?? $cert->cert_number;
            $cert->issue_date = $validated['issue_date'] ?? $cert->issue_date;
            $cert->expiry_date = $validated['expiry_date'] ?? $cert->expiry_date;
            $cert->issuing_authority = $validated['issuing_authority'] ?? $cert->issuing_authority;
            $cert->cert_type = $validated['cert_type'] ?? $cert->cert_type;
            $cert->endorse_1_date = $validated['endorse_1_date'] ?? $cert->endorse_1_date;
            $cert->endorse_2_date = $validated['endorse_2_date'] ?? $cert->endorse_2_date;
            $cert->endorse_3_date = $validated['endorse_3_date'] ?? $cert->endorse_3_date;
            $cert->endorse_4_date = $validated['endorse_4_date'] ?? $cert->endorse_4_date;
            
            // Update status based on cert_type and expiry
            if ($validated['cert_type'] === 'PERMANENT') {
                $cert->status = 'PERMANENT';
            } elseif ($validated['expiry_date']) {
                $delta = now()->diffInDays($validated['expiry_date']);
                $cert->status = ($delta < 0) ? 'EXPIRED' : (($delta <= 30) ? 'EXPIRING SOON' : 'ACTIVE');
            } else {
                $cert->status = 'ACTIVE';
            }

            $cert->save();

            return response()->json(['success' => true, 'data' => $cert]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function renew(Request $request, $id)
    {
        try {
            $cert = ShipCertificate::findOrFail($id);

            // 1. Fetch current active data to save to history table
            $oldData = [
                'ship_name' => $cert->ship_name,
                'cert_name' => $cert->cert_name,
                'cert_number' => $cert->cert_number,
                'issue_date' => $cert->issue_date,
                'expiry_date' => $cert->expiry_date,
                'issuing_authority' => $cert->issuing_authority,
                'document_path' => $cert->document_path,
                'cert_type' => $cert->cert_type,
            ];

            // 2. Insert into history
            CertificateHistory::create([
                'certificate_id' => $cert->id,
                'ship_name' => $oldData['ship_name'],
                'cert_name' => $oldData['cert_name'],
                'cert_number' => $oldData['cert_number'],
                'issue_date' => $oldData['issue_date'],
                'expiry_date' => $oldData['expiry_date'],
                'issuing_authority' => $oldData['issuing_authority'],
                'document_path' => $oldData['document_path'],
                'cert_type' => $oldData['cert_type'],
                'notes' => "Renewed from old certificate No: {$oldData['cert_number']}",
            ]);

            // 3. Update main certificate with new details
            $validated = $request->validate([
                'cert_number' => 'required|string',
                'issue_date' => 'required|date',
                'expiry_date' => 'required|date|after:issue_date',
                'issuing_authority' => 'required|string',
                'file' => 'nullable|file|max:10240',
            ]);

            if ($request->hasFile('file') && $request->file('file')->isValid()) {
                // Delete old document if exists
                if ($cert->document_path) {
                    \Storage::delete('public/' . str_replace('storage/', '', $cert->document_path));
                }
                $path = $request->file('file')->store('uploads/certificates', 'public');
                $validated['document_path'] = 'storage/' . $path;
            } else {
                $validated['document_path'] = $cert->document_path;
            }

            $cert->cert_number = $validated['cert_number'];
            $cert->issue_date = $validated['issue_date'];
            $cert->expiry_date = $validated['expiry_date'];
            $cert->issuing_authority = $validated['issuing_authority'];
            $cert->document_path = $validated['document_path'];
            $cert->cert_type = 'FULL'; // Renewal resets to FULL term
            $cert->endorse_1_date = null;
            $cert->endorse_2_date = null;
            $cert->endorse_3_date = null;
            $cert->endorse_4_date = null;
            $cert->status = 'ACTIVE';

            $cert->save();

            return response()->json(['success' => true, 'message' => 'Certificate renewed successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $cert = ShipCertificate::findOrFail($id);

            // Delete physical document if exists
            if ($cert->document_path) {
                \Storage::delete('public/' . str_replace('storage/', '', $cert->document_path));
            }

            $cert->delete();

            return response()->json(['success' => true, 'message' => 'Certificate deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}