<?php

namespace App\Http\Controllers;

use App\Models\PertanggungJawaban;
use App\Models\PertanggungJawabanTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PertanggungJawabanController extends Controller
{
    public function index(Request $request)
    {
        $allTrips = PertanggungJawaban::orderBy('tanggal', 'desc')->get();
        $currentTrip = $allTrips->first();

        if ($request->filled('trip_id')) {
            $currentTrip = PertanggungJawaban::find($request->trip_id) ?? $currentTrip;
        }

        $transactions = null;
        if ($currentTrip) {
            $transactions = $currentTrip->transactions()->orderBy('tanggal', 'asc')->paginate(6, ['*'], 'txn_page')->appends($request->all());
        }

        return view('pages.others.pertanggung-jawaban', [
            'title' => 'Pertanggung Jawaban',
            'allTrips' => $allTrips,
            'currentTrip' => $currentTrip,
            'transactions' => $transactions,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kegiatan' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        $datePrefix = date('Ymd', strtotime($request->tanggal));
        $count = PertanggungJawaban::whereDate('tanggal', $request->tanggal)->count() + 1;
        $nomorLaporan = 'TRIP-' . $datePrefix . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        // Ensure uniqueness
        while (PertanggungJawaban::where('nomor_laporan', $nomorLaporan)->exists()) {
            $count++;
            $nomorLaporan = 'TRIP-' . $datePrefix . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        }

        $trip = PertanggungJawaban::create([
            'nomor_laporan' => $nomorLaporan,
            'tanggal' => $request->tanggal,
            'kegiatan' => $request->kegiatan,
            'keterangan' => $request->keterangan,
            'status' => 'OPEN',
        ]);

        return redirect()->route('pertanggung-jawaban', ['trip_id' => $trip->id])->with('success', 'Laporan Pertanggung Jawaban berhasil dibuat.');
    }

    public function closeReport($id)
    {
        $report = PertanggungJawaban::findOrFail($id);
        $report->update(['status' => 'CLOSED']);

        return redirect()->back()->with('success', 'Laporan berhasil dikunci (Locked).');
    }

    public function unlockReport($id)
    {
        $report = PertanggungJawaban::findOrFail($id);
        $report->update(['status' => 'OPEN']);

        return redirect()->back()->with('success', 'Laporan berhasil dibuka (Unlocked).');
    }

    public function destroy($id)
    {
        $report = PertanggungJawaban::findOrFail($id);
        $report->delete();

        return redirect()->back()->with('success', 'Laporan berhasil dihapus.');
    }

    public function storeTransaction(Request $request, $reportId)
    {
        $request->validate([
            'tanggal' => 'nullable|date',
            'tipe' => 'required|in:IN,OUT',
            'uraian' => 'required|string',
            'kategori' => 'nullable|string',
            'jumlah' => 'required|numeric|min:0',
            'nota_foto' => 'nullable|file|max:10240',
        ]);

        $report = PertanggungJawaban::findOrFail($reportId);

        $transaction = new PertanggungJawabanTransaction([
            'pertanggung_jawaban_id' => $report->id,
            'tipe' => $request->tipe,
            'tanggal' => $request->tanggal ?? now(),
            'uraian' => $request->uraian,
            'kategori' => $request->kategori,
            'jumlah' => $request->jumlah,
        ]);

        if ($request->hasFile('nota_foto')) {
            $file = $request->file('nota_foto');
            $binaryData = file_get_contents($file->getRealPath());
            $mimeType = $file->getMimeType();
            
            $transaction->nota_mime = $mimeType;
            $transaction->save();

            DB::statement(
                'UPDATE pertanggung_jawaban_transactions SET nota_foto = decode(?, \'hex\') WHERE id = ?',
                [bin2hex($binaryData), $transaction->id]
            );
        } else {
            $transaction->save();
        }

        return redirect()->back()->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function updateTransaction(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'nullable|date',
            'tipe' => 'required|in:IN,OUT',
            'uraian' => 'required|string',
            'kategori' => 'nullable|string',
            'jumlah' => 'required|numeric|min:0',
            'nota_foto' => 'nullable|file|max:10240',
        ]);

        $txn = PertanggungJawabanTransaction::findOrFail($id);
        $txn->tipe = $request->tipe;
        $txn->tanggal = $request->tanggal ?? $txn->tanggal;
        $txn->uraian = $request->uraian;
        $txn->kategori = $request->kategori;
        $txn->jumlah = $request->jumlah;

        if ($request->hasFile('nota_foto')) {
            $file = $request->file('nota_foto');
            $binaryData = file_get_contents($file->getRealPath());
            $mimeType = $file->getMimeType();

            DB::statement(
                'UPDATE pertanggung_jawaban_transactions SET nota_foto = decode(?, \'hex\'), nota_mime = ? WHERE id = ?',
                [bin2hex($binaryData), $mimeType, $txn->id]
            );
        }

        $txn->save();

        return redirect()->back()->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroyTransaction($id)
    {
        $txn = PertanggungJawabanTransaction::findOrFail($id);
        $txn->delete();

        return redirect()->back()->with('success', 'Transaksi berhasil dihapus.');
    }

    public function viewNota($id)
    {
        $row = DB::selectOne('SELECT nota_foto, nota_mime FROM pertanggung_jawaban_transactions WHERE id = ?', [$id]);

        if (!$row || !$row->nota_foto) {
            abort(404, 'Foto nota tidak ditemukan.');
        }

        $stream = stream_get_contents($row->nota_foto);
        $mime = $row->nota_mime ?? 'image/jpeg';

        return response($stream, 200)->header('Content-Type', $mime);
    }

    public function printReport($id)
    {
        $report = PertanggungJawaban::with('transactions')->findOrFail($id);

        return view('pages.others.pertanggung-jawaban-print', [
            'report' => $report,
        ]);
    }
}
