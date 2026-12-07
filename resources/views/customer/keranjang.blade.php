@extends('layouts.customer')

@section('title', 'Keranjang Saya — Hidji')

@section('content')
    <div class="mx-auto max-w-[1440px] px-6 py-10 lg:px-20">
        <x-order-stepper :active="1" />
        <x-flash-toast />

        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#3F2616] lg:text-3xl">Keranjang Saya</h1>
                <p class="mt-1 text-sm text-[#85766A]">Atur jumlah pesanan dan tambahkan catatan khusus per menu sebelum checkout.</p>
            </div>
            <a href="{{ route('menu.index') }}" class="rounded-full border border-[#E8DECC] bg-white px-5 py-2.5 text-sm font-semibold text-[#3F2616] hover:border-[#6F4528]">
                &larr; Kembali ke Katalog
            </a>
        </div>

        @if (empty($items))
            <div class="rounded-3xl border border-[#E8DECC] bg-white p-12 text-center shadow-sm">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#F8F2E7] text-[#6F4528]">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h2 class="mt-4 text-lg font-bold text-[#3F2616]">Keranjang Anda masih kosong</h2>
                <p class="mt-1 text-sm text-[#85766A]">Pilih kopi, matcha, atau camilan favorit Anda dari katalog menu.</p>
                <a href="{{ route('menu.index') }}" class="mt-6 inline-flex rounded-full bg-[#6F4528] px-7 py-3 text-sm font-semibold text-white hover:bg-[#5A371F]">
                    Jelajahi Menu
                </a>
            </div>
        @else
            <div class="grid gap-8 lg:grid-cols-12">
                <div class="space-y-4 lg:col-span-8">
                    @foreach ($items as $item)
                        @php $menu = $item['menu']; @endphp
                        <div class="flex flex-col justify-between gap-4 rounded-3xl border border-[#E8DECC] bg-white p-5 shadow-sm sm:flex-row sm:items-center">
                            <div class="flex items-center gap-4">
                                <x-ilustrasi-menu :kategori="$menu->kategori" :nama="$menu->nama" :fotoUrl="$menu->foto_url" size="sm" />
                                <div>
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#6F9168]">{{ $menu->kategori }}</span>
                                    <h3 class="text-base font-bold text-[#3F2616]">{{ $menu->nama }}</h3>
                                    <p class="text-sm font-semibold text-[#6F4528]">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                                    @if ($item['catatan'])
                                        <p class="mt-1 rounded-xl bg-[#F8F2E7] px-2.5 py-1 text-xs text-[#3F2616]">
                                            Catatan: "{{ $item['catatan'] }}"
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 sm:justify-end">
                                <div class="inline-flex items-center rounded-full border border-[#E8DECC] bg-[#F8F2E7] p-1">
                                    <form action="{{ route('cart.updateQty', $menu->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="delta" value="-1">
                                        <button type="submit" class="flex h-7 w-7 items-center justify-center rounded-full bg-white text-sm font-bold text-[#3F2616] hover:bg-[#E8DECC]">&minus;</button>
                                    </form>
                                    <span class="w-9 text-center text-sm font-bold text-[#3F2616]">{{ $item['jumlah'] }}</span>
                                    <form action="{{ route('cart.updateQty', $menu->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="delta" value="1">
                                        <button type="submit" class="flex h-7 w-7 items-center justify-center rounded-full bg-white text-sm font-bold text-[#3F2616] hover:bg-[#E8DECC]">+</button>
                                    </form>
                                </div>

                                <div class="text-right min-w-[95px]">
                                    <p class="text-xs text-[#85766A]">Subtotal</p>
                                    <p class="text-sm font-bold text-[#3F2616]">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                                </div>

                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('cart.edit', $menu->id) }}" class="rounded-full border border-[#E8DECC] px-3.5 py-1.5 text-xs font-semibold text-[#3F2616] hover:border-[#6F4528]">
                                        Edit
                                    </a>
                                    <form action="{{ route('cart.remove', $menu->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full px-3 py-1.5 text-xs font-semibold text-[#9A3A27] hover:bg-[#FBE0D6]">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="lg:col-span-4">
                    <div class="rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-bold text-[#3F2616]">Ringkasan Keranjang</h2>
                        <div class="mt-4 space-y-2 border-b border-[#E8DECC] pb-4 text-sm">
                            @foreach ($items as $item)
                                <div class="flex justify-between text-[#85766A]">
                                    <span>{{ $item['menu']->nama }} &times;{{ $item['jumlah'] }}</span>
                                    <span class="font-medium text-[#3F2616]">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-sm font-semibold text-[#3F2616]">Total Pembayaran</span>
                            <span class="text-xl font-bold text-[#6F4528]">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                        </div>

                        <div class="mt-5 rounded-2xl border border-[#FAEDCD] bg-[#FAEDCD]/60 p-3.5 text-xs leading-relaxed text-[#916000]">
                            <strong>Info Penahanan Stok:</strong> Setelah checkout, bahan baku pesanan Anda akan ditahan selama <strong>{{ $pengaturan->batas_bayar_menit }} menit</strong> menunggu konfirmasi pembayaran QR.
                        </div>

                        <a href="{{ route('checkout.index') }}" class="mt-5 block w-full rounded-full bg-[#6F4528] py-3.5 text-center text-sm font-semibold text-white shadow-sm transition hover:bg-[#5A371F]">
                            Lanjut ke Checkout &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
