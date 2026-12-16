<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Pengelola — Hidji')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8F2E7] text-[#3F2616]">
    <div class="flex min-h-screen flex-col lg:flex-row">
        {{-- Left Operational Sidebar (260px) — Active Pill #F8F2E7 --}}
        <aside class="flex w-full shrink-0 flex-col justify-between bg-[#3F2616] p-6 text-[#F8F2E7] lg:w-[260px]">
            <div>
                <div class="flex items-center justify-between">
                    <a href="{{ route('admin.dashboard') }}">
                        <img src="{{ asset('images/hidji-logo.jpeg') }}" alt="Hidji Coffee and Matcha" class="h-[64px] w-[128px] rounded-xl object-cover">
                    </a>
                    <span class="rounded-full bg-[#C9A98A] px-2.5 py-0.5 text-[11px] font-semibold text-[#3F2616]">
                        Admin
                    </span>
                </div>

                <nav class="mt-8 space-y-1.5">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 rounded-full px-4 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#F8F2E7] text-[#3F2616] shadow-sm' : 'text-[#E8DECC] hover:bg-white/10' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.menu.index') }}"
                        class="flex items-center gap-3 rounded-full px-4 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.menu.*') ? 'bg-[#F8F2E7] text-[#3F2616] shadow-sm' : 'text-[#E8DECC] hover:bg-white/10' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span>Kelola Menu</span>
                    </a>

                    <a href="{{ route('admin.laporan') }}"
                        class="flex items-center gap-3 rounded-full px-4 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.laporan*') ? 'bg-[#F8F2E7] text-[#3F2616] shadow-sm' : 'text-[#E8DECC] hover:bg-white/10' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Laporan &amp; Stok</span>
                    </a>

                    <a href="{{ route('admin.pengaturan') }}"
                        class="flex items-center gap-3 rounded-full px-4 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.pengaturan*') ? 'bg-[#F8F2E7] text-[#3F2616] shadow-sm' : 'text-[#E8DECC] hover:bg-white/10' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Pengguna &amp; Pengaturan</span>
                    </a>
                </nav>

                <div class="mt-6 border-t border-white/10 pt-4">
                    <a href="{{ route('staf.antrean') }}" class="flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-semibold text-[#E3EBDA] hover:bg-white/20">
                        <span>Buka Mode Staf &rarr;</span>
                    </a>
                </div>
            </div>

            <div class="mt-8 border-t border-white/10 pt-5">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#F8F2E7] text-xs font-bold text-[#3F2616]">
                            {{ auth()->user()->initials() }}
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs text-[#C9A98A] capitalize">{{ auth()->user()->role }}</p>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Keluar" class="rounded-full p-2 text-[#E8DECC] transition hover:bg-white/10 hover:text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="flex-1 p-6 lg:p-10">
            <div class="mx-auto max-w-[1140px]">
                <x-flash-toast />
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
