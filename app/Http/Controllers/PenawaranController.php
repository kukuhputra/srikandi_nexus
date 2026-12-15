<?php

namespace App\Http\Controllers;

use App\Models\Penawaran;
use App\Models\PenawaranDetail;
use App\Models\Sppb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PenawaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Penawaran::with(['sppb', 'details'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('sppb', function($q) use ($search) {
                $q->where('no_sppb', 'ilike', "%{$search}%")
                  ->orWhere('customer', 'ilike', "%{$search}%")
                  ->orWhere('departement', 'ilike', "%{$search}%");
            })->orWhereHas('details', function($q) use ($search) {
                $q->where('nama_supplier', 'ilike', "%{$search}%")
                  ->orWhere('nama_barang', 'ilike', "%{$search}%");
            });
        }

        $penawarans = $query->paginate(10)->withQueryString();
        $sppbsCreate = Sppb::with(['details.penawaranDetails'])
            ->where('status', 'create')
            ->get()
            ->filter(function($sppb) {
                return $sppb->details->contains(function($detail) {
                    return $detail->penawaranDetails->isEmpty();
                });
            })
            ->values();

        return view('pages.retail.penawaran', compact('penawarans', 'sppbsCreate'));
    }

    public function getSppbDetails($id)
    {
        $sppb = Sppb::with(['details.penawaranDetails'])->findOrFail($id);
        
        $sppb->setRelation('details', $sppb->details->filter(function($detail) {
            return $detail->penawaranDetails->isEmpty();
        })->values());

        return response()->json($sppb);
    }

    public function store(Request $request)
    {
        $request->validate([
            'sppb_id' => 'required|exists:sppb,id',
            'tanggal_penawaran' => 'required|date',
            'items' => 'required|array|min:1',
        ]);

        try {
            DB::beginTransaction();

            $penawaran = Penawaran::create([
                'sppb_id' => $request->sppb_id,
                'tanggal_penawaran' => $request->tanggal_penawaran,
                'keterangan' => $request->keterangan,
            ]);

            foreach ($request->items as $itemData) {
                $jumlah = intval($itemData['jumlah'] ?? 1);
                $hargaSatuan = floatval($itemData['harga_satuan'] ?? 0);
                $totalHarga = $jumlah * $hargaSatuan;

                PenawaranDetail::create([
                    'penawaran_id' => $penawaran->id,
                    'detail_sppb_id' => $itemData['detail_sppb_id'] ?? null,
                    'nama_supplier' => $itemData['nama_supplier'],
                    'nama_barang' => $itemData['nama_barang'],
                    'merk_ukuran' => $itemData['merk_ukuran'] ?? null,
                    'jumlah' => $jumlah,
                    'satuan' => $itemData['satuan'] ?? 'Pcs',
                    'harga_satuan' => $hargaSatuan,
                    'total_harga' => $totalHarga,
                    'keterangan' => $itemData['keterangan'] ?? null,
                ]);
            }

            // Update SPPB status to 'find' automatically
            $sppb = Sppb::findOrFail($request->sppb_id);
            $sppb->status = 'find';
            $sppb->save();

            DB::commit();
            return redirect()->route('retail.penawaran.index')->with('success', 'Data penawaran harga berhasil disimpan dan status SPPB diubah menjadi FIND.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Penawaran Store Error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan penawaran: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $penawaran = Penawaran::findOrFail($id);

        $request->validate([
            'tanggal_penawaran' => 'required|date',
            'items' => 'required|array|min:1',
        ]);

        try {
            DB::beginTransaction();

            $penawaran->tanggal_penawaran = $request->tanggal_penawaran;
            $penawaran->keterangan = $request->keterangan;
            $penawaran->save();

            PenawaranDetail::where('penawaran_id', $penawaran->id)->delete();

            foreach ($request->items as $itemData) {
                $jumlah = intval($itemData['jumlah'] ?? 1);
                $hargaSatuan = floatval($itemData['harga_satuan'] ?? 0);
                $totalHarga = $jumlah * $hargaSatuan;

                PenawaranDetail::create([
                    'penawaran_id' => $penawaran->id,
                    'detail_sppb_id' => $itemData['detail_sppb_id'] ?? null,
                    'nama_supplier' => $itemData['nama_supplier'],
                    'nama_barang' => $itemData['nama_barang'],
                    'merk_ukuran' => $itemData['merk_ukuran'] ?? null,
                    'jumlah' => $jumlah,
                    'satuan' => $itemData['satuan'] ?? 'Pcs',
                    'harga_satuan' => $hargaSatuan,
                    'total_harga' => $totalHarga,
                    'keterangan' => $itemData['keterangan'] ?? null,
                ]);
            }

            DB::commit();
            return redirect()->route('retail.penawaran.index')->with('success', 'Data penawaran harga berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Penawaran Update Error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui penawaran: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $penawaran = Penawaran::findOrFail($id);
        $sppbId = $penawaran->sppb_id;
        
        $penawaran->delete();

        // Check if SPPB has other penawarans, if not, optionally revert to create or keep find
        $remaining = Penawaran::where('sppb_id', $sppbId)->count();
        if ($remaining === 0) {
            $sppb = Sppb::find($sppbId);
            if ($sppb && $sppb->status === 'find') {
                $sppb->status = 'create';
                $sppb->save();
            }
        }

        return redirect()->route('retail.penawaran.index')->with('success', 'Data penawaran berhasil dihapus.');
    }
}
