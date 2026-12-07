@extends('layouts.customer')

@section('title', 'Riwayat Pesanan — Hidji')

@section('content')
    <div class="mx-auto max-w-[1440px] px-6 py-10 lg:px-20">
        <x-flash-toast />

        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div>
                <h1 class="text-2xl font-bold text-[#3F2616] lg:text-3xl">Riwayat Pesanan</h1>
                <p class="mt-1 text-sm text-[#85766A]">Pantau pesanan aktif atau pesan ulang menu favorit Anda.</p>
            </div>

            <form action="{{ route('riwayat.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="status" value="{{ $filter }}">
                <input type="date" name="tanggal" value="{{ $tanggal }}"
                    class="rounded-full border border-[#E8DECC] bg-white px-4 py-2 text-sm text-[#3F2616] focus:border-[#6F4528] focus:outline-none">
                <button type="submit" class="rounded-full bg-[#3F2616] px-4 py-2 text-xs font-semibold text-white">Filter</button>
                @if ($tanggal)
                    <a href="{{ route('riwayat.index', ['status' => $filter]) }}" class="rounded-full border border-[#E8DECC] bg-white px-3 py-2 text-xs font-semibold text-[#85766A]">Reset</a>
                @endif
            </form>
        </div>

        <div class="mt-6 flex flex-wrap gap-2.5">
            @foreach (['semua' => 'Semua', 'aktif' => 'Aktif', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $key => $label)
                <a href="{{ route('riwayat.index', ['status' => $key, 'tanggal' => $tanggal]) }}"
                    class="rounded-full px-5 py-2 text-sm font-semibold transition {{ $filter === $key ? 'bg-[#3F2616] text-white' : 'border border-[#E8DECC] bg-white text-[#3F2616] hover:border-[#6F4528]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="mt-8 space-y-4">
            @forelse ($pesanans as $order)
                @php
                    $badge = match ($order->status) {
                        'selesai', 'siap_ambil' => 'bg-[#E3EBDA] text-[#2E4A34]',
                        'dibatalkan' => 'bg-[#FBE0D6] text-[#9A3A27]',
                        'menunggu_bayar', 'diproses' => 'bg-[#FAEDCD] text-[#916000]',
                        default => 'bg-[#F8F2E7] text-[#3F2616]',
                    };
                @endphp
                <div class="flex flex-col justify-between gap-4 rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm md:flex-row md:items-center">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="text-base font-bold text-[#3F2616]">{{ $order->kode_pesanan }}</span>
                            <span class="rounded-full px-3 py-0.5 text-xs font-semibold {{ $badge }}">{{ $order->statusLabel() }}</span>
                            <span class="text-xs text-[#85766A]">Ambil {{ $order->tanggal_ambil->translatedFormat('d M Y') }} • {{ $order->slot_waktu }} WIB</span>
                        </div>
                        <p class="text-sm text-[#85766A]">
                            {{ $order->details->map(fn ($d) => "{$d->nama_menu_snapshot} x{$d->jumlah}")->implode(', ') }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <div class="text-right mr-2">
                            <span class="block text-xs text-[#85766A]">Total</span>
                            <span class="text-base font-bold text-[#6F4528]">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                        </div>

                        @if ($order->status === 'menunggu_bayar')
                            <a href="{{ route('pembayaran.show', $order->kode_pesanan) }}" class="rounded-full bg-[#6F4528] px-4 py-2 text-xs font-semibold text-white">
                                Bayar QR
                            </a>
                        @else
                            <a href="{{ route('pesanan.status', $order->kode_pesanan) }}" class="rounded-full border border-[#E8DECC] px-4 py-2 text-xs font-semibold text-[#3F2616] hover:border-[#6F4528]">
                                Detail Status
                            </a>
                        @endif

                        <form action="{{ route('pesanan.reorder', $order->kode_pesanan) }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-full bg-[#2E4A34] px-4 py-2 text-xs font-semibold text-white hover:bg-[#243B29]">
                                Pesan lagi
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="rounded-3xl border border-[#E8DECC] bg-white p-12 text-center">
                    <p class="text-base font-semibold text-[#3F2616]">Belum ada pesanan pada kategori ini</p>
                    <p class="mt-1 text-sm text-[#85766A]">Mulai pesan minuman atau makanan favorit Anda sekarang.</p>
                    <a href="{{ route('menu.index') }}" class="mt-4 inline-block rounded-full bg-[#6F4528] px-6 py-2.5 text-sm font-semibold text-white">
                        Lihat Katalog Menu
                    </a>
                </div>
            @endforelse
        </div>
    </div>
@endsection
