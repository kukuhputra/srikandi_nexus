<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterItem;

class MasterItemController extends Controller
{
    public function index()
    {
        $items = MasterItem::latest()->get();
        return view('pages.retail.master-items', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|string|max:255',
            'nama_barang' => 'required|string|max:255',
            'merk_ukuran' => 'nullable|string|max:255',
            'satuan' => 'required|string|max:50',
        ]);

        MasterItem::create($validated);

        return back()->with('success', 'Master item berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        MasterItem::findOrFail($id)->delete();

        return back()->with('success', 'Master item berhasil dihapus.');
    }
}
