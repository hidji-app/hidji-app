@extends('layouts.customer')

@section('title', 'Katalog Menu — Hidji Coffee & Matcha')

@section('content')
    <div class="mx-auto max-w-[1440px] px-6 py-10 lg:px-20">
        <x-flash-toast />

        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-[#2E4A34]">Gerai Fakultas Farmasi UGM</span>
                <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#3F2616]">Katalog Menu Hidji</h1>
                <p class="mt-1 text-sm text-[#85766A]">Ketersediaan menu terhubung otomatis dengan stok bahan baku secara real-time.</p>
            </div>

            <form action="{{ route('menu.index') }}" method="GET" class="flex w-full max-w-sm items-center gap-2">
                <input type="hidden" name="kategori" value="{{ $activeKategori }}">
                <div class="relative flex-1">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari menu..."
                        class="w-full rounded-full border border-[#E8DECC] bg-white py-2.5 pl-4 pr-10 text-sm text-[#3F2616] placeholder-[#85766A] focus:border-[#6F4528] focus:outline-none">
                    <button type="submit" class="absolute inset-y-0 right-3 flex items-center text-[#85766A] hover:text-[#3F2616]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        {{-- Category Filter Pills --}}
        <div class="mt-6 flex flex-wrap items-center gap-2.5">
            @foreach (['Semua', 'Kopi', 'Non-Kopi', 'Makanan'] as $cat)
                <a href="{{ route('menu.index', ['kategori' => $cat, 'q' => $search]) }}"
                    class="rounded-full px-5 py-2 text-sm font-semibold transition {{ $activeKategori === $cat ? 'bg-[#3F2616] text-white shadow-sm' : 'border border-[#E8DECC] bg-white text-[#3F2616] hover:border-[#C9A98A]' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        {{-- Menu Grid (3 Columns) --}}
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($menus as $menu)
                <div class="flex flex-col justify-between rounded-3xl border border-[#E8DECC] bg-white p-5 shadow-sm transition hover:border-[#C9A98A]">
                    <div>
                        <div class="relative">
                            <x-ilustrasi-menu :kategori="$menu->kategori" :nama="$menu->nama" :fotoUrl="$menu->foto_url" />
                            <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold text-[#3F2616] backdrop-blur">
                                {{ $menu->kategori }}
                            </span>
                            @if (! $menu->is_tersedia)
                                <span class="absolute right-3 top-3 rounded-full bg-[#FBE0D6] px-3 py-1 text-xs font-bold text-[#9A3A27]">
                                    Habis
                                </span>
                            @elseif ($menu->estimasi_porsi <= 5)
                                <span class="absolute right-3 top-3 rounded-full bg-[#FAEDCD] px-3 py-1 text-xs font-semibold text-[#916000]">
                                    Tersisa {{ $menu->estimasi_porsi }} porsi
                                </span>
                            @endif
                        </div>

                        <div class="mt-4">
                            <h2 class="text-lg font-bold text-[#3F2616]">{{ $menu->nama }}</h2>
                            <p class="mt-1 text-sm leading-relaxed text-[#85766A]">{{ $menu->deskripsi }}</p>
                        </div>
                    </div>

                    <div class="mt-5 flex items-center justify-between border-t border-[#E8DECC] pt-4">
                        <div>
                            <span class="text-xs text-[#85766A]">Harga</span>
                            <p class="text-lg font-bold text-[#6F4528]">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                        </div>

                        @if ($menu->is_tersedia)
                            @auth
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full bg-[#6F4528] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5A371F]">
                                        <span>Tambah</span>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#6F4528] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5A371F]">
                                    <span>Tambah</span>
                                </a>
                            @endauth
                        @else
                            <button type="button" disabled class="cursor-not-allowed rounded-full bg-[#FBE0D6] px-5 py-2.5 text-sm font-semibold text-[#9A3A27]">
                                Habis
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-3xl border border-[#E8DECC] bg-white p-12 text-center">
                    <p class="text-base font-semibold text-[#3F2616]">Menu tidak ditemukan</p>
                    <p class="mt-1 text-sm text-[#85766A]">Coba kata kunci atau kategori lain.</p>
                    <a href="{{ route('menu.index') }}" class="mt-4 inline-block rounded-full bg-[#6F4528] px-5 py-2 text-sm font-semibold text-white">
                        Reset Filter
                    </a>
                </div>
            @endforelse
        </div>
    </div>
@endsection
