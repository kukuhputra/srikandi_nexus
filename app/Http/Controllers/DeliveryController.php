<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\DeliveryDetail;
use App\Models\Sppb;
use App\Models\DetailSppb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeliveryController extends Controller
{
    public function index(Request $request)
    {
        $query = Delivery::with(['details.sppb', 'sppbs'])->orderBy('tanggal_kirim', 'desc');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('no_delivery', 'like', "%{$search}%")
                  ->orWhere('customer', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $deliveries = $query->paginate(10)->appends($request->all());
        
        // Fetch SPPBs that are ready for delivery (status 'buy' or 'find')
        $sppbsReady = Sppb::with(['details.deliveryDetails'])
            ->whereIn('status', ['buy', 'find'])
            ->orderBy('tgl_sppb', 'desc')
            ->get();

        return view('pages.retail.delivery', compact('deliveries', 'sppbsReady'));
    }

    public function getSppbsData(Request $request)
    {
        $sppbIds = $request->input('sppb_ids', []);
        if (empty($sppbIds)) {
            return response()->json(['items' => []]);
        }

        $sppbs = Sppb::with(['details.deliveryDetails'])->whereIn('id', $sppbIds)->get();
        $items = [];

        foreach ($sppbs as $sppb) {
            foreach ($sppb->details as $detail) {
                // Calculate already delivered quantity
                $alreadyDelivered = $detail->deliveryDetails->sum('jumlah_kirim');
                $remaining = max(0, $detail->jumlah - $alreadyDelivered);

                if ($remaining > 0) {
                    $items[] = [
                        'sppb_id' => $sppb->id,
                        'no_sppb' => $sppb->no_sppb,
                        'detail_sppb_id' => $detail->id,
                        'nama_barang' => $detail->nama_barang,
                        'merk_ukuran' => $detail->merk_ukuran,
                        'jumlah_sppb' => $detail->jumlah,
                        'sudah_dikirim' => $alreadyDelivered,
                        'sisa_qty' => $remaining,
                        'satuan' => $detail->satuan,
                    ];
                }
            }
        }

        return response()->json(['items' => $items]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_kirim' => 'required|date',
            'customer' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.detail_sppb_id' => 'required|exists:detail_sppb,id',
            'items.*.sppb_id' => 'required|exists:sppb,id',
            'items.*.jumlah_kirim' => 'required|numeric|min:0.01',
        ]);

        DB::beginTransaction();
        try {
            $yearMonth = date('Ym');
            $count = Delivery::where('no_delivery', 'like', "SJ/{$yearMonth}/%")->count() + 1;
            $noDelivery = sprintf("SJ/%s/%04d", $yearMonth, $count);

            $delivery = Delivery::create([
                'no_delivery' => $noDelivery,
                'tanggal_kirim' => $request->tanggal_kirim,
                'customer' => $request->customer,
                'keterangan' => $request->keterangan,
                'status' => 'sent',
            ]);

            $affectedSppbIds = [];

            foreach ($request->items as $itemData) {
                $detailSppb = DetailSppb::findOrFail($itemData['detail_sppb_id']);

                DeliveryDetail::create([
                    'delivery_id' => $delivery->id,
                    'sppb_id' => $itemData['sppb_id'],
                    'detail_sppb_id' => $detailSppb->id,
                    'nama_barang' => $detailSppb->nama_barang,
                    'merk_ukuran' => $detailSppb->merk_ukuran,
                    'jumlah_kirim' => $itemData['jumlah_kirim'],
                    'satuan' => $detailSppb->satuan,
                    'keterangan' => $itemData['keterangan'] ?? null,
                ]);

                $affectedSppbIds[] = $itemData['sppb_id'];
            }

            // Update SPPB status to 'send' if all items are fully delivered, or keep/update
            foreach (array_unique($affectedSppbIds) as $sppbId) {
                $sppb = Sppb::with('details.deliveryDetails')->find($sppbId);
                if ($sppb) {
                    $isFullyDelivered = true;
                    foreach ($sppb->details as $d) {
                        $delivered = $d->deliveryDetails->sum('jumlah_kirim');
                        if ($delivered < $d->jumlah) {
                            $isFullyDelivered = false;
                            break;
                        }
                    }

                    if ($isFullyDelivered) {
                        $sppb->update(['status' => 'send']);
                    } else {
                        // Partially delivered
                        $sppb->update(['status' => 'buy']);
                    }
                }
            }

            DB::commit();
            return redirect()->route('retail.delivery.index')->with('success', 'Data pengiriman (Delivery) berhasil disimpan dan status SPPB diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Delivery Store Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal menyimpan pengiriman: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $delivery = Delivery::with('details')->findOrFail($id);
            $sppbIds = $delivery->details->pluck('sppb_id')->unique();

            $delivery->delete();

            // Re-evaluate SPPB statuses
            foreach ($sppbIds as $sppbId) {
                $sppb = Sppb::with('details.deliveryDetails')->find($sppbId);
                if ($sppb) {
                    $isFullyDelivered = true;
                    $hasAnyDelivery = false;
                    foreach ($sppb->details as $d) {
                        $delivered = $d->deliveryDetails->sum('jumlah_kirim');
                        if ($delivered > 0) {
                            $hasAnyDelivery = true;
                        }
                        if ($delivered < $d->jumlah) {
                            $isFullyDelivered = false;
                        }
                    }

                    if ($isFullyDelivered) {
                        $sppb->update(['status' => 'send']);
                    } elseif ($hasAnyDelivery) {
                        $sppb->update(['status' => 'buy']);
                    } else {
                        $sppb->update(['status' => 'buy']);
                    }
                }
            }

            DB::commit();
            return redirect()->route('retail.delivery.index')->with('success', 'Data pengiriman berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Delivery Delete Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal menghapus pengiriman: ' . $e->getMessage());
        }
    }
}
