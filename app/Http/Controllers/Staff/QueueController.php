<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\OrderService;
use App\Services\StockService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class QueueController extends Controller
{
    public function index(Request $request, StockService $stockService): View
    {
        $stockService->releaseExpiredOrders();

        $tab = $request->string('tab')->toString() ?: Pesanan::STATUS_DIBAYAR;
        if (! in_array($tab, [
            Pesanan::STATUS_DIBAYAR,
            Pesanan::STATUS_DIPROSES,
            Pesanan::STATUS_SIAP_AMBIL,
        ], true)) {
            $tab = Pesanan::STATUS_DIBAYAR;
        }

        $counts = [
            Pesanan::STATUS_DIBAYAR => Pesanan::query()->where('status', Pesanan::STATUS_DIBAYAR)->count(),
            Pesanan::STATUS_DIPROSES => Pesanan::query()->where('status', Pesanan::STATUS_DIPROSES)->count(),
            Pesanan::STATUS_SIAP_AMBIL => Pesanan::query()->where('status', Pesanan::STATUS_SIAP_AMBIL)->count(),
        ];

        $slotOptions = Pesanan::query()
            ->where('status', $tab)
            ->distinct()
            ->orderBy('slot_waktu')
            ->pluck('slot_waktu');
        $requestedSlot = $request->query('slot');
        $selectedSlot = is_string($requestedSlot) && in_array($requestedSlot, $slotOptions->all(), true)
            ? $requestedSlot
            : '';

        $ordersQuery = Pesanan::query()
            ->where('status', $tab)
            ->when($selectedSlot !== '', fn ($query) => $query->where('slot_waktu', $selectedSlot))
            ->with(['user', 'details', 'petugas']);
        $orders = $ordersQuery
            ->orderBy('tanggal_ambil')
            ->orderBy('slot_waktu')
            ->orderBy('created_at')
            ->get();

        $now = now();
        $orders->each(function (Pesanan $order) use ($now): void {
            $pickupAt = Carbon::parse(
                $order->tanggal_ambil->format('Y-m-d').' '.$order->slot_waktu,
                config('app.timezone')
            );
            $minutesUntilPickup = (int) ceil(($pickupAt->getTimestamp() - $now->getTimestamp()) / 60);

            if ($minutesUntilPickup <= 0) {
                $urgency = 'overdue';
                $alert = $minutesUntilPickup === 0
                    ? 'Waktu ambil sekarang'
                    : 'Terlambat '.abs($minutesUntilPickup).' menit';
            } elseif ($minutesUntilPickup <= 30) {
                $urgency = 'urgent';
                $alert = 'Ambil dalam '.$minutesUntilPickup.' menit';
            } elseif ($minutesUntilPickup <= 60) {
                $urgency = 'soon';
                $alert = 'Segera dalam '.$minutesUntilPickup.' menit';
            } else {
                $urgency = 'normal';
                $alert = null;
            }

            $order->setAttribute('pickup_urgency', $urgency);
            $order->setAttribute('pickup_alert', $alert);
            $order->setAttribute('pickup_priority', match ($urgency) {
                'overdue', 'urgent' => 0,
                'soon' => 1,
                default => 2,
            });
            $order->setAttribute('pickup_timestamp', $pickupAt->getTimestamp());
        });
        $orders = $orders->sortBy([
            ['pickup_priority', 'asc'],
            ['pickup_timestamp', 'asc'],
            ['created_at', 'asc'],
        ])->values();

        return view('staff.antrean', compact('tab', 'counts', 'orders', 'slotOptions', 'selectedSlot'));
    }

    public function advance(Request $request, string $kode, OrderService $orderService): RedirectResponse
    {
        $data = $request->validate([
            'target_status' => ['required', 'in:diproses,siap_ambil,selesai'],
        ]);

        $pesanan = Pesanan::query()->where('kode_pesanan', $kode)->firstOrFail();

        try {
            $updated = $orderService->transitionStatus($pesanan, $data['target_status'], Auth::user());
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        if ($updated->status === Pesanan::STATUS_SELESAI) {
            return redirect()
                ->route('staf.antrean.bukti', $updated->kode_pesanan)
                ->with('success', "Pesanan {$updated->kode_pesanan} telah diserahterimakan.");
        }

        $message = $updated->status === Pesanan::STATUS_DIPROSES
            ? "Pesanan {$updated->kode_pesanan} mulai diproses."
            : "Pesanan {$updated->kode_pesanan} ditandai siap ambil dan notifikasi telah dikirim.";

        return redirect()
            ->route('staf.antrean', ['tab' => $updated->status])
            ->with('success', $message);
    }

    public function receipt(string $kode): View
    {
        $pesanan = Pesanan::query()
            ->where('kode_pesanan', $kode)
            ->with(['user', 'details', 'petugas'])
            ->firstOrFail();

        return view('staff.bukti-serah-terima', compact('pesanan'));
    }
}
