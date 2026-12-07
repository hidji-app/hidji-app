<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\OrderService;
use App\Services\StockService;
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

        $orders = Pesanan::query()
            ->where('status', $tab)
            ->with(['user', 'details', 'petugas'])
            ->orderBy('tanggal_ambil')
            ->orderBy('slot_waktu')
            ->orderBy('created_at')
            ->get();

        return view('staff.antrean', compact('tab', 'counts', 'orders'));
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
