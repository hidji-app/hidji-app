@extends('layouts.admin')

@section('title', 'Laporan & Riwayat Stok — Admin Hidji')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#3F2616]">Laporan &amp; Riwayat Stok</h1>
            <p class="mt-1 text-sm text-[#85766A]">Pantau transaksi penjualan, pembayaran QR, dan mutasi stok masuk/keluar.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.laporan.csv', ['tab' => $tab, 'start_date' => $startDate, 'end_date' => $endDate]) }}"
                class="rounded-full border border-[#B4C9A8] bg-[#E3EBDA] px-5 py-2.5 text-sm font-semibold text-[#2E4A34] hover:bg-[#B4C9A8]/60">
                Ekspor Excel (.csv)
            </a>
            <a href="{{ route('admin.laporan.pdf', ['tab' => $tab, 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank"
                class="rounded-full bg-[#3F2616] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#6F4528]">
                Ekspor PDF (Print View)
            </a>
        </div>
    </div>

    {{-- Date Filter & Tabs --}}
    <div class="mb-6 flex flex-col justify-between gap-4 rounded-3xl border border-[#E8DECC] bg-white p-5 shadow-sm lg:flex-row lg:items-center">
        <div class="flex flex-wrap gap-2">
            @foreach (['penjualan' => 'Penjualan', 'pembayaran' => 'Pembayaran', 'riwayat_stok' => 'Riwayat Stok'] as $key => $label)
                <a href="{{ route('admin.laporan', ['tab' => $key, 'start_date' => $startDate, 'end_date' => $endDate]) }}"
                    class="rounded-full px-5 py-2 text-sm font-semibold {{ $tab === $key ? 'bg-[#3F2616] text-white' : 'border border-[#E8DECC] bg-[#F8F2E7] text-[#3F2616]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form action="{{ route('admin.laporan') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="date" name="start_date" value="{{ $startDate }}" class="rounded-full border border-[#E8DECC] bg-[#F8F2E7]/50 px-4 py-2 text-xs font-medium text-[#3F2616]">
            <span class="text-xs text-[#85766A]">s/d</span>
            <input type="date" name="end_date" value="{{ $endDate }}" class="rounded-full border border-[#E8DECC] bg-[#F8F2E7]/50 px-4 py-2 text-xs font-medium text-[#3F2616]">
            <button type="submit" class="rounded-full bg-[#6F4528] px-4 py-2 text-xs font-semibold text-white">Terapkan</button>
        </form>
    </div>

    {{-- 4 Summary Cards --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-3xl border border-[#B4C9A8] bg-[#E3EBDA] p-5">
            <span class="text-xs font-semibold uppercase text-[#2E4A34]">Total Penjualan</span>
            <p class="mt-1 text-2xl font-bold text-[#3F2616]">Rp {{ number_format($summary['total_penjualan'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-3xl border border-[#E8DECC] bg-white p-5">
            <span class="text-xs font-semibold uppercase text-[#85766A]">Pesanan Terbayar</span>
            <p class="mt-1 text-2xl font-bold text-[#3F2616]">{{ $summary['jumlah_pesanan'] }}</p>
        </div>
        <div class="rounded-3xl border border-[#E8DECC] bg-white p-5">
            <span class="text-xs font-semibold uppercase text-[#85766A]">Porsi Terjual</span>
            <p class="mt-1 text-2xl font-bold text-[#6F4528]">{{ $summary['total_item_terjual'] }} porsi</p>
        </div>
        <div class="rounded-3xl border border-[#E8DECC] bg-white p-5">
            <span class="text-xs font-semibold uppercase text-[#85766A]">Log Mutasi Stok</span>
            <p class="mt-1 text-lg font-bold text-[#3F2616]">
                <span class="text-[#2E4A34]">{{ $summary['stok_masuk_count'] }} masuk</span> •
                <span class="text-[#9A3A27]">{{ $summary['stok_keluar_count'] }} keluar</span>
            </p>
        </div>
    </div>

    {{-- Tab Content Table --}}
    <div class="overflow-hidden rounded-3xl border border-[#E8DECC] bg-white shadow-sm">
        <div class="overflow-x-auto">
            @if ($tab === 'riwayat_stok')
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#E8DECC] bg-[#F8F2E7] text-xs font-semibold uppercase text-[#85766A]">
                        <tr>
                            <th class="px-6 py-4">Waktu</th>
                            <th class="px-4 py-4">Bahan</th>
                            <th class="px-4 py-4 text-center">Jenis</th>
                            <th class="px-4 py-4 text-right">Jumlah</th>
                            <th class="px-4 py-4 text-right">Sebelum &rarr; Sesudah</th>
                            <th class="px-4 py-4">Alasan</th>
                            <th class="px-6 py-4">Dicatat oleh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8DECC]">
                        @forelse ($riwayatStoks as $row)
                            <tr class="hover:bg-[#F8F2E7]/40">
                                <td class="px-6 py-3.5 text-xs text-[#85766A]">{{ $row->created_at->format('d M Y H:i') }}</td>
                                <td class="px-4 py-3.5 font-semibold text-[#3F2616]">{{ $row->bahan?->nama ?? '-' }}</td>
                                <td class="px-4 py-3.5 text-center">
                                    @if ($row->jenis === 'masuk')
                                        <span class="rounded-full bg-[#E3EBDA] px-3 py-0.5 text-xs font-bold text-[#2E4A34]">Masuk</span>
                                    @else
                                        <span class="rounded-full bg-[#FBE0D6] px-3 py-0.5 text-xs font-bold text-[#9A3A27]">{{ ucfirst($row->jenis) }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right font-bold">
                                    {{ $row->jenis === 'masuk' ? '+' : '-' }}{{ number_format($row->jumlah, 0, ',', '.') }} {{ $row->bahan?->satuan }}
                                </td>
                                <td class="px-4 py-3.5 text-right tabular-nums text-xs">
                                    {{ number_format($row->stok_sebelum, 0, ',', '.') }} &rarr; <strong>{{ number_format($row->stok_sesudah, 0, ',', '.') }}</strong>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-[#3F2616]">{{ $row->alasan }}</td>
                                <td class="px-6 py-3.5 text-xs text-[#85766A]">{{ $row->user?->name ?? 'Sistem' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-[#85766A]">Belum ada riwayat mutasi stok pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @elseif ($tab === 'pembayaran')
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#E8DECC] bg-[#F8F2E7] text-xs font-semibold uppercase text-[#85766A]">
                        <tr>
                            <th class="px-6 py-4">Kode Pesanan</th>
                            <th class="px-4 py-4">Pelanggan</th>
                            <th class="px-4 py-4">Waktu Bayar</th>
                            <th class="px-4 py-4">Metode</th>
                            <th class="px-4 py-4 text-right">Nominal</th>
                            <th class="px-6 py-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8DECC]">
                        @forelse ($pesanans as $order)
                            <tr class="hover:bg-[#F8F2E7]/40">
                                <td class="px-6 py-3.5 font-bold text-[#3F2616]">{{ $order->kode_pesanan }}</td>
                                <td class="px-4 py-3.5">{{ $order->user?->name ?? '-' }}</td>
                                <td class="px-4 py-3.5 text-xs text-[#85766A]">{{ $order->paid_at?->format('d M Y H:i') ?? '-' }}</td>
                                <td class="px-4 py-3.5 text-xs font-medium">QR Hidji {{ $order->bukti_bayar ? '(+Bukti)' : '' }}</td>
                                <td class="px-4 py-3.5 text-right font-bold text-[#6F4528]">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                <td class="px-6 py-3.5 text-center">
                                    <span class="rounded-full bg-[#E3EBDA] px-3 py-0.5 text-xs font-semibold text-[#2E4A34]">{{ $order->statusLabel() }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-[#85766A]">Belum ada data pembayaran pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#E8DECC] bg-[#F8F2E7] text-xs font-semibold uppercase text-[#85766A]">
                        <tr>
                            <th class="px-6 py-4">Kode Pesanan</th>
                            <th class="px-4 py-4">Tanggal &amp; Slot</th>
                            <th class="px-4 py-4">Pelanggan</th>
                            <th class="px-4 py-4">Rincian Item</th>
                            <th class="px-4 py-4 text-right">Total</th>
                            <th class="px-6 py-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8DECC]">
                        @forelse ($pesanans as $order)
                            <tr class="hover:bg-[#F8F2E7]/40">
                                <td class="px-6 py-3.5 font-bold text-[#3F2616]">{{ $order->kode_pesanan }}</td>
                                <td class="px-4 py-3.5 text-xs">{{ $order->tanggal_ambil->format('d M Y') }} • {{ $order->slot_waktu }}</td>
                                <td class="px-4 py-3.5">{{ $order->user?->name ?? '-' }}</td>
                                <td class="px-4 py-3.5 text-xs text-[#85766A]">
                                    {{ $order->details->map(fn ($d) => "{$d->nama_menu_snapshot} x{$d->jumlah}")->implode(', ') }}
                                </td>
                                <td class="px-4 py-3.5 text-right font-bold text-[#6F4528]">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                <td class="px-6 py-3.5 text-center">
                                    <span class="rounded-full bg-[#F8F2E7] px-3 py-0.5 text-xs font-semibold text-[#3F2616]">{{ $order->statusLabel() }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-[#85766A]">Belum ada data penjualan pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection
