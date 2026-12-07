@extends('layouts.customer')

@section('title', 'Checkout & Pilih Slot — Hidji')

@section('content')
    @php
        $firstAvailableSlot = collect($slots)->firstWhere('penuh', false)['slot'] ?? '';
    @endphp

    <div class="mx-auto max-w-[1440px] px-6 py-10 lg:px-20">
        <x-order-stepper :active="2" />
        <x-flash-toast />

        <h1 class="mb-6 text-2xl font-bold text-[#3F2616] lg:text-3xl">Checkout &amp; Jadwal Pengambilan</h1>

        <form action="{{ route('checkout.store') }}" method="POST"
            x-data="{ selectedSlot: @js(old('slot_waktu', $firstAvailableSlot)) }"
            class="grid gap-8 lg:grid-cols-12">
            @csrf
            <input type="hidden" name="tanggal_ambil" value="{{ $tanggalAmbil }}">
            <input type="hidden" name="slot_waktu" x-model="selectedSlot">

            <div class="space-y-6 lg:col-span-8">
                {{-- Tanggal & Lokasi Ambil --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-3xl border border-[#E8DECC] bg-white p-5 shadow-sm">
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#85766A]">Tanggal Pengambilan</span>
                        <p class="mt-1 text-base font-bold text-[#3F2616]">Hari ini, {{ \Carbon\Carbon::parse($tanggalAmbil)->translatedFormat('d M Y') }}</p>
                        <p class="mt-0.5 text-xs text-[#2E4A34]">Jam buka gerai: {{ $pengaturan->jam_buka }} – {{ $pengaturan->jam_tutup }} WIB</p>
                    </div>
                    <div class="rounded-3xl border border-[#B4C9A8] bg-[#E3EBDA]/60 p-5 shadow-sm">
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#2E4A34]">Lokasi Pengambilan</span>
                        <p class="mt-1 text-base font-bold text-[#3F2616]">Gerai Hidji — Fakultas Farmasi UGM</p>
                        <p class="mt-0.5 text-xs text-[#2E4A34]">Konter Pre-Order, Sekip Utara, Yogyakarta</p>
                    </div>
                </div>

                {{-- Slot Waktu Grid --}}
                <div class="rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-lg font-bold text-[#3F2616]">Pilih Slot Waktu Pengambilan</h2>
                            <p class="text-xs text-[#85766A]">Interval setiap {{ $pengaturan->durasi_slot }} menit (maksimal {{ $pengaturan->kapasitas_slot }} pesanan per slot).</p>
                        </div>
                        <span class="rounded-full bg-[#F8F2E7] px-3 py-1 text-xs font-semibold text-[#6F4528]" x-show="selectedSlot">
                            Dipilih: <span x-text="selectedSlot"></span> WIB
                        </span>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4 md:grid-cols-5">
                        @foreach ($slots as $slot)
                            @if ($slot['penuh'])
                                <button type="button" disabled
                                    class="cursor-not-allowed rounded-2xl border border-[#E8DECC] bg-[#F8F2E7] px-3 py-3 text-center opacity-60">
                                    <span class="block text-sm font-bold text-[#85766A]">{{ $slot['slot'] }}</span>
                                    <span class="mt-0.5 block text-[11px] font-semibold text-[#9A3A27]">Penuh</span>
                                </button>
                            @else
                                <button type="button" @click="selectedSlot = '{{ $slot['slot'] }}'"
                                    :class="selectedSlot === '{{ $slot['slot'] }}'
                                        ? 'border-[#3F2616] bg-[#3F2616] text-white shadow-sm'
                                        : 'border-[#E8DECC] bg-white text-[#3F2616] hover:border-[#6F4528]'"
                                    class="rounded-2xl border px-3 py-3 text-center transition">
                                    <span class="block text-sm font-bold">{{ $slot['slot'] }}</span>
                                    <span class="mt-0.5 block text-[11px]"
                                        :class="selectedSlot === '{{ $slot['slot'] }}' ? 'text-[#E3EBDA]' : 'text-[#2E4A34]'">
                                        Sisa {{ $slot['sisa'] }}
                                    </span>
                                </button>
                            @endif
                        @endforeach
                    </div>
                    @error('slot_waktu')
                        <p class="mt-2 text-xs text-[#9A3A27]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Catatan Pesanan Keseluruhan --}}
                <div class="rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm">
                    <label for="catatan_pesanan" class="block text-sm font-bold text-[#3F2616]">Catatan Keseluruhan Pesanan (Opsional)</label>
                    <p class="mt-0.5 text-xs text-[#85766A]">Contoh: Minta tisu tambahan atau kantong kertas terpisah.</p>
                    <textarea id="catatan_pesanan" name="catatan_pesanan" rows="3" maxlength="500"
                        placeholder="Tulis catatan tambahan untuk kasir..."
                        class="mt-3 w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/40 p-4 text-sm text-[#3F2616] placeholder-[#85766A] focus:border-[#6F4528] focus:bg-white focus:outline-none">{{ old('catatan_pesanan') }}</textarea>
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-[#3F2616]">Ringkasan Pesanan</h2>
                    <div class="mt-4 space-y-3 border-b border-[#E8DECC] pb-4 text-sm">
                        @foreach ($items as $item)
                            <div>
                                <div class="flex justify-between font-medium text-[#3F2616]">
                                    <span>{{ $item['menu']->nama }} &times;{{ $item['jumlah'] }}</span>
                                    <span>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                </div>
                                @if ($item['catatan'])
                                    <p class="text-xs text-[#85766A]">"{{ $item['catatan'] }}"</p>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-sm font-semibold text-[#3F2616]">Total Pembayaran</span>
                        <span class="text-xl font-bold text-[#6F4528]">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                    </div>

                    <button type="submit" :disabled="!selectedSlot"
                        class="mt-6 w-full rounded-full bg-[#6F4528] py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5A371F] disabled:cursor-not-allowed disabled:opacity-50">
                        Buat Pesanan &amp; Bayar
                    </button>
                    <a href="{{ route('cart.index') }}" class="mt-3 block text-center text-xs font-semibold text-[#85766A] hover:text-[#3F2616]">
                        &larr; Kembali ubah keranjang
                    </a>
                </div>
            </div>
        </form>
    </div>
@endsection
