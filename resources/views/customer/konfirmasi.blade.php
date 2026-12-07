@extends('layouts.customer')

@section('title', 'Pembayaran Berhasil — ' . $pesanan->kode_pesanan)

@section('content')
    <div class="mx-auto max-w-[1440px] px-6 py-10 lg:px-20">
        <x-order-stepper :active="3" />
        <x-flash-toast />

        <div class="mx-auto max-w-[800px] rounded-[28px] border border-[#E8DECC] bg-white p-8 text-center shadow-sm lg:p-12">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#E3EBDA] text-[#2E4A34]">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h1 class="mt-5 text-2xl font-bold text-[#3F2616] lg:text-3xl">Pembayaran berhasil!</h1>
            <p class="mt-2 text-sm text-[#85766A]">
                Pesanan Anda telah diteruskan ke antrean dapur Gerai Hidji dan bahan baku telah dikonfirmasi.
            </p>

            <div class="mt-8 overflow-hidden rounded-2xl border border-[#E8DECC] text-left">
                <table class="w-full text-sm">
                    <tbody class="divide-y divide-[#E8DECC]">
                        <tr class="bg-[#F8F2E7]/40">
                            <td class="px-5 py-3 text-[#85766A]">Kode Pesanan</td>
                            <td class="px-5 py-3 text-right font-bold text-[#3F2616]">{{ $pesanan->kode_pesanan }}</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-[#85766A]">Jadwal Pengambilan</td>
                            <td class="px-5 py-3 text-right font-semibold text-[#3F2616]">
                                {{ $pesanan->tanggal_ambil->translatedFormat('d M Y') }} • {{ $pesanan->slot_waktu }} WIB
                            </td>
                        </tr>
                        <tr class="bg-[#F8F2E7]/40">
                            <td class="px-5 py-3 text-[#85766A]">Waktu Pembayaran</td>
                            <td class="px-5 py-3 text-right font-medium text-[#3F2616]">
                                {{ $pesanan->paid_at?->format('d M Y H:i') ?? now()->format('d M Y H:i') }} WIB
                            </td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-[#85766A]">Total Dibayar</td>
                            <td class="px-5 py-3 text-right text-base font-bold text-[#2E4A34]">
                                Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }} (Lunas)
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('pesanan.status', $pesanan->kode_pesanan) }}"
                    class="rounded-full bg-[#6F4528] px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5A371F]">
                    Lihat status pesanan
                </a>
                <a href="{{ route('home') }}"
                    class="rounded-full border border-[#E8DECC] bg-white px-7 py-3 text-sm font-semibold text-[#3F2616] transition hover:border-[#6F4528]">
                    Kembali ke beranda
                </a>
            </div>
        </div>
    </div>
@endsection
