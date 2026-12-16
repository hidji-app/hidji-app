<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Hidji — Coffee & Matcha')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F8F2E7] text-[#3F2616]">
    @php
        $cartCount = collect(session('hidji_cart', []))->sum('jumlah');
    @endphp

    <header class="sticky top-0 z-40 border-b border-[#E8DECC] bg-[#F8F2E7]/95 backdrop-blur-md">
        <div class="mx-auto flex h-[83px] max-w-[1440px] items-center justify-between px-6 lg:px-20">
            <a href="{{ route('home') }}" class="shrink-0">
                <img src="{{ asset('images/hidji-logo.jpeg') }}" alt="Hidji Coffee and Matcha" class="h-[64px] w-[128px] object-cover mix-blend-multiply">
            </a>

            <nav class="hidden items-center gap-8 md:flex">
                <a href="{{ route('home') }}" class="text-sm font-medium transition {{ request()->routeIs('home') ? 'text-[#6F4528] font-semibold' : 'text-[#3F2616] hover:text-[#6F4528]' }}">
                    Beranda
                </a>
                <a href="{{ route('menu.index') }}" class="text-sm font-medium transition {{ request()->routeIs('menu.*') ? 'text-[#6F4528] font-semibold' : 'text-[#3F2616] hover:text-[#6F4528]' }}">
                    Menu
                </a>
                <a href="{{ route('home') }}#cara-pesan" class="text-sm font-medium text-[#3F2616] transition hover:text-[#6F4528]">
                    Cara Pesan
                </a>
                <a href="{{ route('riwayat.index') }}" class="text-sm font-medium transition {{ request()->routeIs('riwayat.*') || request()->routeIs('pesanan.*') ? 'text-[#6F4528] font-semibold' : 'text-[#3F2616] hover:text-[#6F4528]' }}">
                    Riwayat
                </a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#E8DECC] bg-white px-4 py-2 text-sm font-semibold text-[#3F2616] shadow-sm transition hover:border-[#C9A98A]">
                        <svg class="h-4 w-4 text-[#6F4528]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>{{ $cartCount }} item</span>
                    </a>

                    <div class="relative" x-data="{ open: false }">
                        <button type="button" @click="open = !open" @click.away="open = false"
                            class="inline-flex items-center gap-2 rounded-full bg-[#2E4A34] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#243B29]">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#E3EBDA] text-xs font-bold text-[#2E4A34]">
                                {{ auth()->user()->initials() }}
                            </span>
                            <span class="hidden sm:inline">{{ Str::words(auth()->user()->name, 2, '') }}</span>
                            <svg class="h-4 w-4 opacity-80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="open" x-cloak x-transition
                            class="absolute right-0 mt-2 w-56 rounded-2xl border border-[#E8DECC] bg-white p-2 shadow-lg">
                            <div class="border-b border-[#E8DECC] px-3 py-2">
                                <p class="text-sm font-semibold text-[#3F2616]">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-[#85766A]">{{ auth()->user()->email }}</p>
                            </div>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="mt-1 block rounded-xl px-3 py-2 text-sm font-medium text-[#3F2616] hover:bg-[#F8F2E7]">Dashboard Admin</a>
                            @endif
                            @if (auth()->user()->isStaf() || auth()->user()->isAdmin())
                                <a href="{{ route('staf.antrean') }}" class="mt-1 block rounded-xl px-3 py-2 text-sm font-medium text-[#3F2616] hover:bg-[#F8F2E7]">Antrean Staf</a>
                            @endif
                            <a href="{{ route('riwayat.index') }}" class="mt-1 block rounded-xl px-3 py-2 text-sm font-medium text-[#3F2616] hover:bg-[#F8F2E7]">Riwayat Pesanan</a>
                            <form action="{{ route('logout') }}" method="POST" class="mt-1">
                                @csrf
                                <button type="submit" class="w-full rounded-xl px-3 py-2 text-left text-sm font-medium text-[#9A3A27] hover:bg-[#FBE0D6]/50">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('register') }}" class="inline-flex items-center rounded-full border border-[#E8DECC] bg-white px-5 py-2.5 text-sm font-semibold text-[#3F2616] shadow-sm transition hover:border-[#6F4528]">
                        Daftar
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center rounded-full bg-[#6F4528] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5A371F]">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-16 bg-[#3F2616] text-[#F8F2E7]">
        <div class="mx-auto grid max-w-[1440px] gap-10 px-6 py-12 lg:grid-cols-4 lg:px-20">
            <div class="lg:col-span-2 space-y-4">
                <x-brand-logo :dark="true" />
                <p class="max-w-md text-sm leading-relaxed text-[#E8DECC]/85">
                    Gerai kopi dan matcha hangat maupun dingin untuk sivitas akademika. Pesan online lebih cepat, pilih slot waktu pengambilan, dan ambil tanpa antre.
                </p>
            </div>
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-[#B4C9A8]">Jelajahi</h3>
                <ul class="mt-3 space-y-2 text-sm text-[#E8DECC]">
                    <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('menu.index') }}" class="hover:text-white">Katalog Menu</a></li>
                    <li><a href="{{ route('home') }}#cara-pesan" class="hover:text-white">Cara Memesan</a></li>
                    <li><a href="{{ route('riwayat.index') }}" class="hover:text-white">Riwayat Pesanan</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-[#B4C9A8]">Gerai Hidji</h3>
                <ul class="mt-3 space-y-2 text-sm text-[#E8DECC]">
                    <li>Jam Operasional: 09:00–17:00 WIB</li>
                    <li>Lokasi: Fakultas Farmasi UGM, Yogyakarta</li>
                    <li>Pembayaran: QR Instan &amp; Verifikasi Cepat</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="mx-auto flex max-w-[1440px] flex-wrap items-center justify-between gap-2 px-6 py-4 text-xs text-[#C9A98A] lg:px-20">
                <span>&copy; {{ date('Y') }} Hidji — Coffee &amp; Matcha. Fakultas Farmasi UGM.</span>
                <span>Pre-order &amp; Manajemen Stok Terintegrasi</span>
            </div>
        </div>
    </footer>
</body>
</html>
