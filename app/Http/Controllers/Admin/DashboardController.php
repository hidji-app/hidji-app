<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bahan;
use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Services\StockService;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(StockService $stockService): View
    {
        $stockService->releaseExpiredOrders();

        $today = now()->toDateString();
        $paidStatuses = [
            Pesanan::STATUS_DIBAYAR,
            Pesanan::STATUS_DIPROSES,
            Pesanan::STATUS_SIAP_AMBIL,
            Pesanan::STATUS_SELESAI,
        ];

        $pesananHariIni = Pesanan::query()
            ->whereDate('created_at', $today)
            ->whereIn('status', $paidStatuses)
            ->count();

        $penjualanHariIni = (int) Pesanan::query()
            ->whereDate('created_at', $today)
            ->whereIn('status', $paidStatuses)
            ->sum('total_harga');

        $menungguVerifikasi = Pesanan::query()
            ->where('status', Pesanan::STATUS_MENUNGGU_BAYAR)
            ->count();

        $stokMenipis = Bahan::query()
            ->get()
            ->filter(fn (Bahan $b) => in_array($b->status_stok, ['menipis', 'habis'], true))
            ->count();

        $startDate = now()->subDays(6)->startOfDay();
        $recentPaidOrders = Pesanan::query()
            ->whereIn('status', $paidStatuses)
            ->where('created_at', '>=', $startDate)
            ->get(['created_at', 'total_harga']);

        $dailySales = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            $dateKey = $day->toDateString();
            $total = $recentPaidOrders
                ->filter(fn (Pesanan $p) => $p->created_at->toDateString() === $dateKey)
                ->sum('total_harga');

            $dailySales[] = [
                'label' => $day->translatedFormat('D, d M'),
                'short' => $day->format('d/m'),
                'total' => (int) $total,
            ];
        }

        $maxDailySales = max(1, collect($dailySales)->max('total'));

        $topMenus = DetailPesanan::query()
            ->whereHas('pesanan', fn ($q) => $q->whereIn('status', $paidStatuses))
            ->selectRaw('nama_menu_snapshot, SUM(jumlah) as total_terjual, SUM(subtotal) as total_omzet')
            ->groupBy('nama_menu_snapshot')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        $maxMenuSold = max(1, (int) $topMenus->max('total_terjual'));

        $recentOrders = Pesanan::query()
            ->with(['user', 'details'])
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'pesananHariIni',
            'penjualanHariIni',
            'menungguVerifikasi',
            'stokMenipis',
            'dailySales',
            'maxDailySales',
            'topMenus',
            'maxMenuSold',
            'recentOrders',
        ));
    }
}
