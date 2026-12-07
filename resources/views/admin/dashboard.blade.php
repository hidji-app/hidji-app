@extends('layouts.admin')

@section('title', 'Dashboard Admin — Hidji')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#3F2616]">Dashboard Pengelola</h1>
            <p class="mt-1 text-sm text-[#85766A]">Ringkasan penjualan, antrean pembayaran, dan kesehatan stok Gerai Hidji hari ini.</p>
        </div>
        <a href="{{ route('admin.laporan') }}" class="rounded-full bg-[#3F2616] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#6F4528]">
            Ekspor Laporan
        </a>
    </div>

    {{-- 4 KPI Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-3xl border border-[#E8DECC] bg-white p-5 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#85766A]">Pesanan hari ini</span>
            <p class="mt-2 text-3xl font-bold text-[#3F2616]">{{ $pesananHariIni }}</p>
            <p class="mt-1 text-xs text-[#2E4A34]">Pesanan terbayar</p>
        </div>
        <div class="rounded-3xl border border-[#B4C9A8] bg-[#E3EBDA] p-5 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#2E4A34]">Penjualan hari ini</span>
            <p class="mt-2 text-2xl font-bold text-[#3F2616]">Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-[#2E4A34]">Omzet kotor</p>
        </div>
        <div class="rounded-3xl border border-[#FAEDCD] bg-[#FAEDCD]/70 p-5 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#916000]">Menunggu verifikasi</span>
            <p class="mt-2 text-3xl font-bold text-[#916000]">{{ $menungguVerifikasi }}</p>
            <p class="mt-1 text-xs text-[#916000]">Belum konfirmasi QR</p>
        </div>
        <div class="rounded-3xl border border-[#FBE0D6] bg-[#FBE0D6]/70 p-5 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#9A3A27]">Stok menipis / habis</span>
            <p class="mt-2 text-3xl font-bold text-[#9A3A27]">{{ $stokMenipis }}</p>
            <p class="mt-1 text-xs text-[#9A3A27]">Bahan perlu restock</p>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-12">
        {{-- 7-Day Sales Bar Chart (Crisp CSS/SVG Bars + Exact Rp Labels) --}}
        <div class="rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm lg:col-span-7">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-[#3F2616]">Penjualan 7 Hari Terakhir</h2>
                    <p class="text-xs text-[#85766A]">Total pendapatan pesanan terbayar per hari</p>
                </div>
                <span class="rounded-full bg-[#E3EBDA] px-3 py-1 text-xs font-semibold text-[#2E4A34]">
                    Total: Rp {{ number_format(collect($dailySales)->sum('total'), 0, ',', '.') }}
                </span>
            </div>

            <div class="mt-8 flex h-56 items-end justify-between gap-2 sm:gap-4 border-b border-[#E8DECC] pb-3">
                @foreach ($dailySales as $day)
                    @php
                        $pct = $maxDailySales > 0 ? max(6, round(($day['total'] / $maxDailySales) * 100)) : 6;
                        if ($day['total'] === 0) $pct = 4;
                    @endphp
                    <div class="flex flex-1 flex-col items-center justify-end h-full">
                        <span class="mb-2 text-[10px] font-bold text-[#6F4528] text-center leading-tight">
                            {{ $day['total'] > 0 ? 'Rp ' . number_format($day['total'] / 1000, 0) . 'rb' : 'Rp 0' }}
                        </span>
                        <div class="w-full max-w-[44px] rounded-t-xl transition-all {{ $day['total'] > 0 ? 'bg-[#2E4A34] hover:bg-[#6F4528]' : 'bg-[#E8DECC]' }}"
                            style="height: {{ $pct }}%;"
                            title="{{ $day['label'] }}: Rp {{ number_format($day['total'], 0, ',', '.') }}">
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex justify-between gap-2 sm:gap-4 text-center text-[11px] font-medium text-[#85766A]">
                @foreach ($dailySales as $day)
                    <span class="flex-1">{{ $day['short'] }}</span>
                @endforeach
            </div>
        </div>

        {{-- Top 5 Best-Selling Menus --}}
        <div class="rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm lg:col-span-5">
            <h2 class="text-lg font-bold text-[#3F2616]">Top 5 Menu Terlaris</h2>
            <p class="text-xs text-[#85766A]">Akumulasi porsi terjual</p>

            <div class="mt-6 space-y-4">
                @forelse ($topMenus as $item)
                    @php $barPct = $maxMenuSold > 0 ? round(($item->total_terjual / $maxMenuSold) * 100) : 0; @endphp
                    <div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-semibold text-[#3F2616]">{{ $item->nama_menu_snapshot }}</span>
                            <span class="font-bold text-[#6F4528]">{{ $item->total_terjual }} porsi</span>
                        </div>
                        <div class="mt-1.5 h-2.5 w-full overflow-hidden rounded-full bg-[#F8F2E7]">
                            <div class="h-full rounded-full bg-[#6F4528]" style="width: {{ $barPct }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-[#85766A]">Belum ada data penjualan.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent Orders Table --}}
    <div class="mt-8 overflow-hidden rounded-3xl border border-[#E8DECC] bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-[#E8DECC] px-6 py-4">
            <h2 class="text-lg font-bold text-[#3F2616]">Pesanan Terbaru</h2>
            <a href="{{ route('admin.laporan') }}" class="text-xs font-semibold text-[#6F4528] hover:underline">Lihat semua laporan &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#E8DECC] bg-[#F8F2E7] text-xs font-semibold uppercase text-[#85766A]">
                    <tr>
                        <th class="px-6 py-3.5">Kode</th>
                        <th class="px-4 py-3.5">Pelanggan</th>
                        <th class="px-4 py-3.5">Slot</th>
                        <th class="px-4 py-3.5">Menu</th>
                        <th class="px-4 py-3.5 text-right">Total</th>
                        <th class="px-6 py-3.5 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8DECC]">
                    @forelse ($recentOrders as $order)
                        <tr class="hover:bg-[#F8F2E7]/40">
                            <td class="px-6 py-3.5 font-bold text-[#3F2616]">{{ $order->kode_pesanan }}</td>
                            <td class="px-4 py-3.5">{{ $order->user?->name ?? '-' }}</td>
                            <td class="px-4 py-3.5 text-xs">{{ $order->tanggal_ambil->format('d/m') }} • {{ $order->slot_waktu }}</td>
                            <td class="px-4 py-3.5 text-xs text-[#85766A]">
                                {{ $order->details->map(fn ($d) => "{$d->nama_menu_snapshot} x{$d->jumlah}")->implode(', ') }}
                            </td>
                            <td class="px-4 py-3.5 text-right font-semibold text-[#6F4528]">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-3.5 text-center">
                                <span class="rounded-full bg-[#F8F2E7] px-3 py-1 text-xs font-semibold text-[#3F2616]">{{ $order->statusLabel() }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-[#85766A]">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
