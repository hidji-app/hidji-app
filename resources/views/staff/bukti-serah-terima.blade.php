@extends('layouts.staff')

@section('title', 'Bukti Serah Terima — ' . $pesanan->kode_pesanan)

@section('content')
    <div class="mx-auto max-w-[840px] rounded-[28px] border border-[#E8DECC] bg-white p-8 shadow-sm lg:p-10">
        <div class="flex flex-col items-center text-center">
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#E3EBDA] text-[#2E4A34]">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="mt-4 text-2xl font-bold text-[#3F2616]">Bukti Serah Terima Selesai</h1>
            <p class="mt-1 text-sm text-[#85766A]">Pesanan {{ $pesanan->kode_pesanan }} telah diterima oleh pelanggan.</p>
        </div>

        <div class="mt-8 grid gap-4 rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/60 p-5 sm:grid-cols-2">
            <div>
                <span class="text-xs text-[#85766A]">Pelanggan</span>
                <p class="font-bold text-[#3F2616]">{{ $pesanan->user?->name ?? '-' }}</p>
            </div>
            <div>
                <span class="text-xs text-[#85766A]">Petugas Penyerah</span>
                <p class="font-bold text-[#2E4A34]">{{ $pesanan->petugas?->name ?? auth()->user()->name }}</p>
            </div>
            <div>
                <span class="text-xs text-[#85766A]">Mulai diproses</span>
                <p class="font-semibold text-[#3F2616]">{{ $pesanan->diproses_at?->format('d M Y, H:i') ?? '-' }} WIB</p>
            </div>
            <div>
                <span class="text-xs text-[#85766A]">Siap &amp; notifikasi terkirim</span>
                <p class="font-semibold text-[#3F2616]">{{ $pesanan->siap_at?->format('d M Y, H:i') ?? '-' }} WIB</p>
            </div>
            <div>
                <span class="text-xs text-[#85766A]">Serah terima selesai</span>
                <p class="font-bold text-[#2E4A34]">{{ $pesanan->selesai_at?->format('d M Y, H:i') ?? now()->format('d M Y, H:i') }} WIB</p>
            </div>
            <div>
                <span class="text-xs text-[#85766A]">Total Nilai Pesanan</span>
                <p class="font-bold text-[#6F4528]">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="mt-6">
            <h2 class="text-sm font-bold text-[#3F2616]">Item yang Diserahterimakan</h2>
            <ul class="mt-2 divide-y divide-[#E8DECC] rounded-2xl border border-[#E8DECC]">
                @foreach ($pesanan->details as $detail)
                    <li class="flex items-center justify-between px-4 py-3 text-sm">
                        <span class="font-medium text-[#3F2616]">{{ $detail->nama_menu_snapshot }} &times;{{ $detail->jumlah }}</span>
                        <span class="font-semibold text-[#6F4528]">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="mt-8 flex justify-center">
            <a href="{{ route('staf.antrean') }}" class="rounded-full bg-[#3F2616] px-7 py-3 text-sm font-semibold text-white hover:bg-[#6F4528]">
                &larr; Kembali ke Antrean Pesanan
            </a>
        </div>
    </div>
@endsection
