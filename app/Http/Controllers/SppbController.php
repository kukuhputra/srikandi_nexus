<?php

namespace App\Http\Controllers;

use App\Models\Sppb;
use App\Models\DetailSppb;
use App\Models\MasterItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SppbController extends Controller
{
    public function index(Request $request)
    {
        $query = Sppb::with('details.penawaranDetails', 'details.deliveryDetails.delivery')->orderBy('tgl_sppb', 'desc');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('no_sppb', 'like', "%{$search}%")
                  ->orWhere('departement', 'like', "%{$search}%")
                  ->orWhere('customer', 'like', "%{$search}%");
            });
        }

        if ($request->has('customer') && $request->customer != '') {
            $query->where('customer', $request->customer);
        }

        $sppbs = $query->paginate(10)->appends($request->all());
        $masterItems = MasterItem::all();

        return view('pages.retail.sppb', compact('sppbs', 'masterItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_sppb' => 'required|string|unique:sppb,no_sppb',
            'customer' => 'required|in:LED,CFK,IED',
            'tgl_sppb' => 'required|date',
            'departement' => 'required|string',
            'dokumen_fisik' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'items' => 'required|array|min:1',
        ]);

        try {
            DB::beginTransaction();

            $sppb = new Sppb();
            $sppb->no_sppb = $request->no_sppb;
            $sppb->customer = $request->customer;
            $sppb->tgl_sppb = $request->tgl_sppb;
            $sppb->departement = $request->departement;

            // Handle file upload to BYTEA
            if ($request->hasFile('dokumen_fisik')) {
                $file = $request->file('dokumen_fisik');
                $sppb->dokumen_fisik_nama = $file->getClientOriginalName();
                $sppb->dokumen_fisik_mime = $file->getMimeType();
                $binaryData = file_get_contents($file->getRealPath());
                $sppb->save(); // Save first to get ID

                // Update BYTEA column via DB statement with hex decode
                $hexData = bin2hex($binaryData);
                DB::update('UPDATE sppb SET dokumen_fisik_data = decode(?, \'hex\') WHERE id = ?', [$hexData, $sppb->id]);
            } else {
                $sppb->save();
            }

            $headerKeterangan = $request->keterangan;

            // Save items & sync master items
            foreach ($request->items as $index => $itemData) {
                $kodeBarang = $itemData['kode_barang'] ?? 'BRG-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                $namaBarang = $itemData['nama_barang'];
                $merkUkuran = $itemData['merk_ukuran'] ?? null;
                $satuan = $itemData['satuan'] ?? 'Pcs';
                $itemKet = $itemData['keterangan'] ?? $headerKeterangan;

                // Auto-sync master items
                MasterItem::updateOrCreate(
                    ['nama_barang' => $namaBarang, 'merk_ukuran' => $merkUkuran],
                    [
                        'kode_barang' => $kodeBarang,
                        'satuan' => $satuan,
                        'keterangan' => $itemKet
                    ]
                );

                DetailSppb::create([
                    'sppb_id' => $sppb->id,
                    'no_urut' => $index + 1,
                    'kode_barang' => $kodeBarang,
                    'nama_barang' => $namaBarang,
                    'merk_ukuran' => $merkUkuran,
                    'jumlah' => $itemData['jumlah'] ?? 1,
                    'satuan' => $satuan,
                    'keterangan' => $itemKet,
                ]);
            }

            DB::commit();
            return redirect()->route('retail.sppb.index')->with('success', 'Data SPPB berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('SPPB Store Error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan SPPB: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $sppb = Sppb::findOrFail($id);

        if ($sppb->is_locked) {
            return redirect()->back()->with('error', 'SPPB terkunci dan tidak dapat diubah.');
        }

        $request->validate([
            'no_sppb' => 'required|string|unique:sppb,no_sppb,' . $id,
            'customer' => 'required|in:LED,CFK,IED',
            'tgl_sppb' => 'required|date',
            'departement' => 'required|string',
            'dokumen_fisik' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'items' => 'required|array|min:1',
        ]);

        try {
            DB::beginTransaction();

            $sppb->no_sppb = $request->no_sppb;
            $sppb->customer = $request->customer;
            $sppb->tgl_sppb = $request->tgl_sppb;
            $sppb->departement = $request->departement;

            if ($request->hasFile('dokumen_fisik')) {
                $file = $request->file('dokumen_fisik');
                $sppb->dokumen_fisik_nama = $file->getClientOriginalName();
                $sppb->dokumen_fisik_mime = $file->getMimeType();
                $binaryData = file_get_contents($file->getRealPath());
                $sppb->save();

                $hexData = bin2hex($binaryData);
                DB::update('UPDATE sppb SET dokumen_fisik_data = decode(?, \'hex\') WHERE id = ?', [$hexData, $sppb->id]);
            } else {
                $sppb->save();
            }

            $headerKeterangan = $request->keterangan;

            // Remove old details and recreate
            DetailSppb::where('sppb_id', $sppb->id)->delete();

            foreach ($request->items as $index => $itemData) {
                $kodeBarang = $itemData['kode_barang'] ?? 'BRG-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                $namaBarang = $itemData['nama_barang'];
                $merkUkuran = $itemData['merk_ukuran'] ?? null;
                $satuan = $itemData['satuan'] ?? 'Pcs';
                $itemKet = $itemData['keterangan'] ?? $headerKeterangan;

                MasterItem::updateOrCreate(
                    ['nama_barang' => $namaBarang, 'merk_ukuran' => $merkUkuran],
                    [
                        'kode_barang' => $kodeBarang,
                        'satuan' => $satuan,
                        'keterangan' => $itemKet
                    ]
                );

                DetailSppb::create([
                    'sppb_id' => $sppb->id,
                    'no_urut' => $index + 1,
                    'kode_barang' => $kodeBarang,
                    'nama_barang' => $namaBarang,
                    'merk_ukuran' => $merkUkuran,
                    'jumlah' => $itemData['jumlah'] ?? 1,
                    'satuan' => $satuan,
                    'keterangan' => $itemKet,
                ]);
            }

            DB::commit();
            return redirect()->route('retail.sppb.index')->with('success', 'Data SPPB berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('SPPB Update Error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui SPPB: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $sppb = Sppb::findOrFail($id);
        if ($sppb->is_locked) {
            return redirect()->back()->with('error', 'SPPB terkunci dan tidak dapat dihapus.');
        }

        $sppb->delete();
        return redirect()->route('retail.sppb.index')->with('success', 'SPPB berhasil dihapus.');
    }

    public function toggleLock($id)
    {
        $sppb = Sppb::findOrFail($id);
        $sppb->is_locked = !$sppb->is_locked;
        $sppb->save();

        $status = $sppb->is_locked ? 'dikunci' : 'dibuka kuncinya';
        return redirect()->route('retail.sppb.index')->with('success', "SPPB berhasil {$status}.");
    }

    public function updateStatus(Request $request, $id)
    {
        $sppb = Sppb::findOrFail($id);
        $request->validate([
            'status' => 'required|in:create,find,buy,send',
        ]);

        $sppb->status = $request->status;
        $sppb->save();

        return redirect()->route('retail.sppb.index')->with('success', 'Status SPPB berhasil diperbarui.');
    }

    public function viewDocument($id)
    {
        $sppb = Sppb::findOrFail($id);
        if (!$sppb->dokumen_fisik_data) {
            abort(404, 'Dokumen fisik tidak ditemukan.');
        }

        $row = DB::selectOne('SELECT dokumen_fisik_data, dokumen_fisik_mime, dokumen_fisik_nama FROM sppb WHERE id = ?', [$id]);
        
        if (!$row || !$row->dokumen_fisik_data) {
            abort(404, 'Dokumen fisik tidak ditemukan.');
        }

        // In PostgreSQL PDO returns BYTEA as stream or hex/binary string
        $stream = $row->dokumen_fisik_data;
        if (is_resource($stream)) {
            $binaryData = stream_get_contents($stream);
        } else {
            // If hex encoded or raw string
            $binaryData = str_starts_with($stream, '\\x') ? hex2bin(substr($stream, 2)) : $stream;
        }

        return response($binaryData, 200, [
            'Content-Type' => $row->dokumen_fisik_mime ?? 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . ($row->dokumen_fisik_nama ?? 'sppb_document.pdf') . '"',
        ]);
    }
}
