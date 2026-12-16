<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Operasional Staf — Hidji')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8F2E7] text-[#3F2616]">
    @php
        $alertCount = \App\Models\Bahan::query()->get()->filter(fn ($b) => in_array($b->status_stok, ['menipis', 'habis'], true))->count();
    @endphp

    <div class="flex min-h-screen flex-col lg:flex-row">
        {{-- Left Operational Sidebar (260px) --}}
        <aside class="flex w-full shrink-0 flex-col justify-between bg-[#3F2616] p-6 text-[#F8F2E7] lg:w-[260px]">
            <div>
                <div class="flex items-center justify-between">
                    <a href="{{ route('staf.antrean') }}">
                        <img src="{{ asset('images/hidji-logo.jpeg') }}" alt="Hidji Coffee and Matcha" class="h-[64px] w-[128px] rounded-xl object-cover">
                    </a>
                    <span class="rounded-full bg-[#2E4A34] px-2.5 py-0.5 text-[11px] font-semibold text-[#E3EBDA]">
                        Staf
                    </span>
                </div>

                <nav class="mt-8 space-y-1.5">
                    <a href="{{ route('staf.antrean') }}"
                        class="flex items-center gap-3 rounded-full px-4 py-2.5 text-sm font-medium transition {{ request()->routeIs('staf.antrean*') ? 'bg-[#2E4A34] text-white shadow-sm' : 'text-[#E8DECC] hover:bg-white/10' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Antrean Pesanan</span>
                    </a>

                    <a href="{{ route('staf.stok') }}"
                        class="flex items-center gap-3 rounded-full px-4 py-2.5 text-sm font-medium transition {{ request()->routeIs('staf.stok') ? 'bg-[#2E4A34] text-white shadow-sm' : 'text-[#E8DECC] hover:bg-white/10' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span>Manajemen Stok</span>
                    </a>

                    <a href="{{ route('staf.komposisi') }}"
                        class="flex items-center gap-3 rounded-full px-4 py-2.5 text-sm font-medium transition {{ request()->routeIs('staf.komposisi') ? 'bg-[#2E4A34] text-white shadow-sm' : 'text-[#E8DECC] hover:bg-white/10' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span>Komposisi Menu</span>
                    </a>

                    <a href="{{ route('staf.notifikasi') }}"
                        class="flex items-center justify-between rounded-full px-4 py-2.5 text-sm font-medium transition {{ request()->routeIs('staf.notifikasi') ? 'bg-[#2E4A34] text-white shadow-sm' : 'text-[#E8DECC] hover:bg-white/10' }}">
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span>Notifikasi Stok</span>
                        </span>
                        @if ($alertCount > 0)
                            <span class="rounded-full bg-[#FBE0D6] px-2 py-0.5 text-xs font-bold text-[#9A3A27]">{{ $alertCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('staf.stok.restock') }}"
                        class="flex items-center gap-3 rounded-full px-4 py-2.5 text-sm font-medium transition {{ request()->routeIs('staf.stok.restock*') ? 'bg-[#2E4A34] text-white shadow-sm' : 'text-[#E8DECC] hover:bg-white/10' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Catat Stok Masuk</span>
                    </a>
                </nav>

                @if (auth()->user()->isAdmin())
                    <div class="mt-6 border-t border-white/10 pt-4">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-semibold text-[#E3EBDA] hover:bg-white/20">
                            <span>&larr; Kembali ke Panel Admin</span>
                        </a>
                    </div>
                @endif
            </div>

            <div class="mt-8 border-t border-white/10 pt-5">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#2E4A34] text-xs font-bold text-[#E3EBDA]">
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
