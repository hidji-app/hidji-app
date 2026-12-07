<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Laporan Hidji — {{ ucfirst(str_replace('_', ' ', $tab)) }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white p-8 text-[#3F2616]">
    <div class="mx-auto max-w-4xl">
        <div class="no-print mb-6 flex items-center justify-between rounded-2xl border border-[#E8DECC] bg-[#F8F2E7] px-5 py-3">
            <span class="text-xs font-medium text-[#3F2616]">Pratinjau Cetak / Simpan sebagai PDF</span>
            <div class="flex gap-2">
                <button type="button" onclick="window.print()" class="rounded-full bg-[#2E4A34] px-5 py-2 text-xs font-semibold text-white">
                    Cetak / Simpan PDF
                </button>
                <a href="{{ route('admin.laporan', ['tab' => $tab, 'start_date' => $startDate, 'end_date' => $endDate]) }}"
                    class="rounded-full border border-[#E8DECC] bg-white px-4 py-2 text-xs font-semibold text-[#3F2616]">
                    Kembali
                </a>
            </div>
        </div>

        <header class="flex items-start justify-between border-b-2 border-[#3F2616] pb-4">
            <div>
                <h1 class="text-xl font-bold text-[#3F2616]">Hidji — Coffee &amp; Matcha</h1>
                <p class="text-xs text-[#85766A]">Gerai Fakultas Farmasi UGM, Yogyakarta</p>
            </div>
            <div class="text-right text-xs">
                <p class="font-bold uppercase text-[#2E4A34]">Laporan {{ str_replace('_', ' ', $tab) }}</p>
                <p class="text-[#85766A]">Periode: {{ $startDate }} s/d {{ $endDate }}</p>
                <p class="text-[#85766A]">Dicetak: {{ now()->format('d M Y H:i') }} WIB</p>
            </div>
        </header>

        <div class="my-6 grid grid-cols-3 gap-4 rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 p-4 text-xs">
            <div>
                <span class="text-[#85766A]">Total Penjualan Terbayar</span>
                <p class="text-base font-bold text-[#3F2616]">Rp {{ number_format($summary['total_penjualan'], 0, ',', '.') }}</p>
            </div>
            <div>
                <span class="text-[#85766A]">Jumlah Pesanan</span>
                <p class="text-base font-bold text-[#3F2616]">{{ $summary['jumlah_pesanan'] }} pesanan</p>
            </div>
            <div>
                <span class="text-[#85766A]">Total Porsi Terjual</span>
                <p class="text-base font-bold text-[#3F2616]">{{ $summary['total_item_terjual'] }} porsi</p>
            </div>
        </div>

        @if ($tab === 'riwayat_stok')
            <table class="w-full border-collapse text-left text-xs">
                <thead>
                    <tr class="border-b border-[#3F2616] bg-[#F8F2E7]">
                        <th class="p-2.5">Waktu</th>
                        <th class="p-2.5">Bahan</th>
                        <th class="p-2.5">Jenis</th>
                        <th class="p-2.5 text-right">Jumlah</th>
                        <th class="p-2.5 text-right">Stok Akhir</th>
                        <th class="p-2.5">Alasan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8DECC]">
                    @foreach ($riwayatStoks as $row)
                        <tr>
                            <td class="p-2.5">{{ $row->created_at->format('d/m/Y H:i') }}</td>
                            <td class="p-2.5 font-semibold">{{ $row->bahan?->nama ?? '-' }}</td>
                            <td class="p-2.5 uppercase">{{ $row->jenis }}</td>
                            <td class="p-2.5 text-right">{{ $row->jumlah }} {{ $row->bahan?->satuan }}</td>
                            <td class="p-2.5 text-right font-semibold">{{ $row->stok_sesudah }} {{ $row->bahan?->satuan }}</td>
                            <td class="p-2.5">{{ $row->alasan }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <table class="w-full border-collapse text-left text-xs">
                <thead>
                    <tr class="border-b border-[#3F2616] bg-[#F8F2E7]">
                        <th class="p-2.5">Kode</th>
                        <th class="p-2.5">Ambil</th>
                        <th class="p-2.5">Pelanggan</th>
                        <th class="p-2.5">Menu</th>
                        <th class="p-2.5 text-right">Total</th>
                        <th class="p-2.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8DECC]">
                    @foreach ($pesanans as $order)
                        <tr>
                            <td class="p-2.5 font-bold">{{ $order->kode_pesanan }}</td>
                            <td class="p-2.5">{{ $order->tanggal_ambil->format('d/m/Y') }} {{ $order->slot_waktu }}</td>
                            <td class="p-2.5">{{ $order->user?->name ?? '-' }}</td>
                            <td class="p-2.5">{{ $order->details->map(fn ($d) => "{$d->nama_menu_snapshot} x{$d->jumlah}")->implode(', ') }}</td>
                            <td class="p-2.5 text-right font-semibold">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            <td class="p-2.5">{{ $order->statusLabel() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</body>
</html>
