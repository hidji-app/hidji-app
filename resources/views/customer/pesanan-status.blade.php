@extends('layouts.customer')

@section('title', 'Status Pesanan — ' . $pesanan->kode_pesanan)

@section('content')
    @php
        $stepIndex = match ($pesanan->status) {
            'menunggu_bayar' => 3,
            'dibayar', 'diproses', 'siap_ambil' => 4,
            'selesai' => 5,
            default => 4,
        };

        $bannerStyle = match ($pesanan->status) {
            'siap_ambil', 'selesai' => 'border-[#B4C9A8] bg-[#E3EBDA] text-[#2E4A34]',
            'dibatalkan' => 'border-[#FBE0D6] bg-[#FBE0D6] text-[#9A3A27]',
            'diproses' => 'border-[#FAEDCD] bg-[#FAEDCD] text-[#916000]',
            default => 'border-[#E8DECC] bg-white text-[#3F2616]',
        };
    @endphp

    <div class="mx-auto max-w-[1440px] px-6 py-10 lg:px-20"
        x-data="{
            showCompletedModal: {{ $pesanan->status === 'selesai' ? 'true' : 'false' }},
            init() {
                @if (in_array($pesanan->status, ['dibayar', 'diproses', 'siap_ambil']))
                setInterval(() => window.location.reload(), 12000);
                @endif
            }
        }">
        <x-order-stepper :active="$stepIndex" />
        <x-flash-toast />

        {{-- Status Banner --}}
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4 rounded-3xl border px-6 py-5 shadow-sm {{ $bannerStyle }}">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider opacity-80">Kode Pesanan {{ $pesanan->kode_pesanan }}</span>
                <h1 class="mt-1 text-2xl font-bold">{{ $pesanan->statusLabel() }}</h1>
                <p class="mt-1 text-sm opacity-90">
                    @switch($pesanan->status)
                        @case('dibayar')
                            Pembayaran lunas diterima. Pesanan Anda segera disiapkan oleh staf Hidji.
                            @break
                        @case('diproses')
                            Barista sedang meracik pesanan Anda dengan bahan segar.
                            @break
                        @case('siap_ambil')
                            Pesanan sudah siap! Silakan ambil di konter Gerai Hidji Fakultas Farmasi UGM.
                            @break
                        @case('selesai')
                            Pesanan telah diserahterimakan. Terima kasih telah memesan di Hidji!
                            @break
                        @case('dibatalkan')
                            Pesanan ini telah dibatalkan.
                            @break
                        @default
                            Menunggu penyelesaian pembayaran QR.
                    @endswitch
                </p>
            </div>

            <div class="flex items-center gap-2">
                @if ($pesanan->status === 'menunggu_bayar')
                    <a href="{{ route('pembayaran.show', $pesanan->kode_pesanan) }}" class="rounded-full bg-[#6F4528] px-5 py-2.5 text-sm font-semibold text-white">
                        Selesaikan Pembayaran
                    </a>
                @elseif (in_array($pesanan->status, ['dibayar', 'diproses', 'siap_ambil']))
                    <span class="rounded-full bg-white/80 px-4 py-2 text-xs font-semibold text-[#3F2616]">
                        Auto-refresh aktif
                    </span>
                @endif
            </div>
        </div>

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Itemized Menu List --}}
            <div class="space-y-4 lg:col-span-8">
                <div class="rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-[#3F2616]">Rincian Menu Pesanan</h2>
                    <div class="mt-4 divide-y divide-[#E8DECC]">
                        @foreach ($pesanan->details as $detail)
                            <div class="flex items-start justify-between gap-4 py-4 first:pt-0 last:pb-0">
                                <div>
                                    <p class="font-bold text-[#3F2616]">{{ $detail->nama_menu_snapshot }} <span class="text-sm font-medium text-[#85766A]">&times;{{ $detail->jumlah }}</span></p>
                                    <p class="text-xs text-[#85766A]">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }} / porsi</p>
                                    @if ($detail->catatan_item)
                                        <p class="mt-1 rounded-xl bg-[#F8F2E7] px-3 py-1 text-xs text-[#3F2616]">
                                            Catatan: "{{ $detail->catatan_item }}"
                                        </p>
                                    @endif
                                </div>
                                <span class="font-bold text-[#6F4528]">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    @if ($pesanan->catatan_pesanan)
                        <div class="mt-4 rounded-2xl border border-[#E8DECC] bg-[#F8F2E7] p-3.5 text-xs text-[#3F2616]">
                            <strong>Catatan Keseluruhan:</strong> {{ $pesanan->catatan_pesanan }}
                        </div>
                    @endif
                </div>
            </div>

            {{-- Pickup Slot & Payment Card --}}
            <div class="space-y-4 lg:col-span-4">
                <div class="rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm">
                    <h3 class="text-base font-bold text-[#3F2616]">Info Pengambilan</h3>
                    <dl class="mt-3 space-y-2.5 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-[#85766A]">Tanggal</dt>
                            <dd class="font-semibold text-[#3F2616]">{{ $pesanan->tanggal_ambil->translatedFormat('d M Y') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[#85766A]">Slot Waktu</dt>
                            <dd class="font-bold text-[#6F4528]">{{ $pesanan->slot_waktu }} WIB</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[#85766A]">Lokasi</dt>
                            <dd class="font-medium text-[#3F2616]">Fakultas Farmasi UGM</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-[#3F2616]">Pembayaran</h3>
                        @if (in_array($pesanan->status, ['dibayar', 'diproses', 'siap_ambil', 'selesai']))
                            <span class="rounded-full bg-[#E3EBDA] px-3 py-1 text-xs font-bold text-[#2E4A34]">Lunas</span>
                        @else
                            <span class="rounded-full bg-[#FAEDCD] px-3 py-1 text-xs font-bold text-[#916000]">{{ $pesanan->statusLabel() }}</span>
                        @endif
                    </div>
                    <div class="mt-3 flex items-center justify-between border-t border-[#E8DECC] pt-3">
                        <span class="text-sm text-[#85766A]">Total</span>
                        <span class="text-xl font-bold text-[#3F2616]">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Screen 10: Pesanan Selesai Modal Overlay ("Selamat menikmati!") --}}
        @if ($pesanan->status === 'selesai')
            <div x-show="showCompletedModal" x-transition.opacity
                class="fixed inset-0 z-50 flex items-center justify-center bg-[#3F2616]/55 p-4 backdrop-blur-sm">
                <div @click.away="showCompletedModal = false"
                    class="w-full max-w-md rounded-[32px] border border-[#E8DECC] bg-white p-8 text-center shadow-xl">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#E3EBDA] text-[#2E4A34]">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h2 class="mt-4 text-2xl font-bold text-[#3F2616]">Selamat menikmati!</h2>
                    <p class="mt-1.5 text-sm text-[#85766A]">
                        Pesanan <strong>{{ $pesanan->kode_pesanan }}</strong> telah diserahterimakan. Terima kasih sudah memesan di Gerai Hidji.
                    </p>

                    <div class="mt-5 rounded-2xl bg-[#F8F2E7] p-4 text-left text-xs text-[#3F2616]">
                        <div class="flex justify-between font-semibold">
                            <span>Total Item</span>
                            <span>{{ $pesanan->details->sum('jumlah') }} item</span>
                        </div>
                        <div class="mt-1 flex justify-between font-bold text-[#6F4528]">
                            <span>Total Pembayaran</span>
                            <span>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-col gap-2.5">
                        <form action="{{ route('pesanan.reorder', $pesanan->kode_pesanan) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full rounded-full bg-[#6F4528] py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#5A371F]">
                                Pesan lagi
                            </button>
                        </form>
                        <a href="{{ route('riwayat.index') }}" class="w-full rounded-full border border-[#E8DECC] bg-white py-3 text-sm font-semibold text-[#3F2616] hover:border-[#6F4528]">
                            Lihat riwayat pesanan
                        </a>
                        <button type="button" @click="showCompletedModal = false" class="mt-1 text-xs font-medium text-[#85766A] hover:text-[#3F2616]">
                            Tutup ringkasan
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
