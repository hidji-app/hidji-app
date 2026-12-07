<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\RiwayatStok;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->buildReportData($request);

        return view('admin.laporan', $data);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $data = $this->buildReportData($request);
        $tab = $data['tab'];
        $filename = "laporan-hidji-{$tab}-".now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($data, $tab): void {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for clean Excel opening
            fwrite($handle, "\xEF\xBB\xBF");

            if ($tab === 'riwayat_stok') {
                fputcsv($handle, ['Waktu', 'Bahan', 'Satuan', 'Jenis', 'Jumlah', 'Stok Sebelum', 'Stok Sesudah', 'Alasan', 'Dicatat Oleh']);
                foreach ($data['riwayatStoks'] as $row) {
                    fputcsv($handle, [
                        $row->created_at->format('Y-m-d H:i'),
                        $row->bahan?->nama ?? '-',
                        $row->bahan?->satuan ?? '-',
                        strtoupper($row->jenis),
                        $row->jumlah,
                        $row->stok_sebelum,
                        $row->stok_sesudah,
                        $row->alasan,
                        $row->user?->name ?? 'Sistem',
                    ]);
                }
            } elseif ($tab === 'pembayaran') {
                fputcsv($handle, ['Kode Pesanan', 'Pelanggan', 'Waktu Bayar', 'Metode', 'Total (IDR)', 'Status', 'Bukti Bayar']);
                foreach ($data['pesanans'] as $order) {
                    fputcsv($handle, [
                        $order->kode_pesanan,
                        $order->user?->name ?? '-',
                        $order->paid_at?->format('Y-m-d H:i') ?? '-',
                        'QRIS / QR Hidji',
                        $order->total_harga,
                        $order->statusLabel(),
                        $order->bukti_bayar ? 'Ada Lampiran' : 'Simulasi / Langsung',
                    ]);
                }
            } else {
                fputcsv($handle, ['Kode Pesanan', 'Tanggal Ambil', 'Slot', 'Pelanggan', 'Item', 'Total (IDR)', 'Status']);
                foreach ($data['pesanans'] as $order) {
                    $itemsText = $order->details->map(fn ($d) => "{$d->nama_menu_snapshot} x{$d->jumlah}")->implode('; ');
                    fputcsv($handle, [
                        $order->kode_pesanan,
                        $order->tanggal_ambil->format('Y-m-d'),
                        $order->slot_waktu,
                        $order->user?->name ?? '-',
                        $itemsText,
                        $order->total_harga,
                        $order->statusLabel(),
                    ]);
                }
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(Request $request): View
    {
        $data = $this->buildReportData($request);

        return view('admin.laporan-print', $data);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildReportData(Request $request): array
    {
        $tab = $request->string('tab')->toString() ?: 'penjualan';
        if (! in_array($tab, ['penjualan', 'pembayaran', 'riwayat_stok'], true)) {
            $tab = 'penjualan';
        }

        $startDate = $request->string('start_date')->toString() ?: now()->subDays(6)->toDateString();
        $endDate = $request->string('end_date')->toString() ?: now()->toDateString();

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $paidStatuses = [
            Pesanan::STATUS_DIBAYAR,
            Pesanan::STATUS_DIPROSES,
            Pesanan::STATUS_SIAP_AMBIL,
            Pesanan::STATUS_SELESAI,
        ];

        $pesanans = Pesanan::query()
            ->with(['user', 'details', 'petugas'])
            ->whereBetween('created_at', [$start, $end])
            ->orderByDesc('created_at')
            ->get();

        $paidOrders = $pesanans->whereIn('status', $paidStatuses);

        $riwayatStoks = RiwayatStok::query()
            ->with(['bahan', 'user'])
            ->whereBetween('created_at', [$start, $end])
            ->orderByDesc('created_at')
            ->get();

        return [
            'tab' => $tab,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'pesanans' => $pesanans,
            'riwayatStoks' => $riwayatStoks,
            'summary' => [
                'total_penjualan' => (int) $paidOrders->sum('total_harga'),
                'jumlah_pesanan' => $paidOrders->count(),
                'total_item_terjual' => (int) $paidOrders->flatMap->details->sum('jumlah'),
                'stok_masuk_count' => $riwayatStoks->where('jenis', 'masuk')->count(),
                'stok_keluar_count' => $riwayatStoks->where('jenis', 'keluar')->count(),
            ],
        ];
    }
}
