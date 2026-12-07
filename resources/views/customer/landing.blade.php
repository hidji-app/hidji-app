@extends('layouts.customer')

@section('title', 'Hidji — Coffee & Matcha | Fakultas Farmasi UGM')

@section('content')
    <div class="mx-auto max-w-[1440px] px-6 pt-6 lg:px-20">
        <x-flash-toast />
    </div>

    {{-- Hero Section --}}
    <section class="mx-auto grid max-w-[1440px] items-center gap-12 px-6 py-10 lg:grid-cols-12 lg:px-20 lg:py-14">
        <div class="space-y-6 lg:col-span-7">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#B4C9A8] bg-[#E3EBDA] px-4 py-1.5 text-xs font-semibold text-[#2E4A34]">
                <span class="h-2 w-2 rounded-full bg-[#2E4A34]"></span>
                Hidji | Fakultas Farmasi UGM
            </span>

            <h1 class="text-4xl font-bold leading-[1.12] tracking-tight text-[#3F2616] sm:text-5xl lg:text-[54px]">
                Pesan dulu, ambil tanpa antre.
            </h1>

            <p class="max-w-xl text-base leading-relaxed text-[#85766A] lg:text-lg">
                Pesan kopi susu gula aren, matcha latte, dan camilan favorit secara online, pilih slot pengambilan setiap {{ $pengaturan->durasi_slot }} menit, bayar via QR, dan ambil pesanan tepat waktu di gerai.
            </p>

            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a href="{{ route('menu.index') }}" class="inline-flex items-center gap-2 rounded-full bg-[#6F4528] px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5A371F]">
                    <span>Pesan Sekarang</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
                <a href="{{ route('menu.index') }}" class="inline-flex items-center rounded-full border border-[#C9A98A] bg-white px-7 py-3.5 text-sm font-semibold text-[#3F2616] transition hover:border-[#6F4528]">
                    Lihat Menu
                </a>
            </div>

            <div class="grid grid-cols-1 gap-3 pt-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-[#E8DECC] bg-white px-4 py-3 shadow-sm">
                    <p class="text-sm font-bold text-[#3F2616]">{{ $pengaturan->durasi_slot }} menit</p>
                    <p class="text-xs text-[#85766A]">Slot waktu ambil</p>
                </div>
                <div class="rounded-2xl border border-[#E8DECC] bg-white px-4 py-3 shadow-sm">
                    <p class="text-sm font-bold text-[#3F2616]">Bayar QR</p>
                    <p class="text-xs text-[#85766A]">Verifikasi cepat</p>
                </div>
                <div class="rounded-2xl border border-[#E8DECC] bg-white px-4 py-3 shadow-sm">
                    <p class="text-sm font-bold text-[#3F2616]">Real-time</p>
                    <p class="text-xs text-[#85766A]">Status pesanan</p>
                </div>
            </div>
        </div>

        {{-- Hero Visual Card with Floating Cards --}}
        <div class="relative lg:col-span-5">
            <div class="relative mx-auto flex h-[380px] max-w-md items-center justify-center rounded-[32px] border border-[#B4C9A8] bg-[#E3EBDA] p-8 shadow-sm">
                <svg class="h-64 w-64" viewBox="0 0 220 220" fill="none">
                    <circle cx="110" cy="115" r="88" fill="#B4C9A8" fill-opacity="0.45" />
                    <path d="M68 74 L78 168 C79 173 83 177 88 177 L132 177 C137 177 141 173 142 168 L152 74 Z" fill="#FFFFFF" stroke="#3F2616" stroke-width="3.5" />
                    <path d="M74 102 L81 165 C81.5 168 84 170 87 170 L133 170 C136 170 138.5 168 139 165 L146 102 Z" fill="#C9A98A" />
                    <path d="M78 134 L81 165 C81.5 168 84 170 87 170 L133 170 C136 170 138.5 168 139 165 L142 134 Z" fill="#6F4528" />
                    <rect x="61" y="60" width="98" height="14" rx="7" fill="#2E4A34" />
                    <path d="M128 32 L117 65" stroke="#3F2616" stroke-width="5.5" stroke-linecap="round" />
                    <circle cx="110" cy="126" r="14" fill="#FFFFFF" fill-opacity="0.9" />
                    <path d="M107 132 C107 125 113 122 115 119 C117 123 116 131 107 132 Z" fill="#2E4A34" />
                </svg>

                {{-- Floating Card 1 --}}
                <div class="absolute -left-4 top-6 rounded-2xl border border-[#E8DECC] bg-white px-4 py-3 shadow-md sm:-left-8">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#E3EBDA] text-[#2E4A34]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold text-[#3F2616]">Slot ambil 10:30</p>
                            <p class="text-[11px] font-medium text-[#2E4A34]">Tersedia</p>
                        </div>
                    </div>
                </div>

                {{-- Floating Card 2 --}}
                <div class="absolute -right-4 bottom-6 rounded-2xl border border-[#E8DECC] bg-white px-4 py-3 shadow-md sm:-right-6">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#2E4A34] text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold text-[#3F2616]">Pesanan siap</p>
                            <p class="text-[11px] text-[#85766A]">Silakan diambil</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4 Feature Cards --}}
    <section class="mx-auto max-w-[1440px] px-6 py-10 lg:px-20">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $features = [
                    ['title' => 'Pesan Online', 'desc' => 'Pilih kopi, matcha, dan camilan langsung dari ponsel Anda sebelum berangkat.', 'bg' => 'bg-[#E3EBDA] text-[#2E4A34]'],
                    ['title' => 'Pilih Slot Waktu', 'desc' => 'Atur jam pengambilan sesuai jadwal istirahat dengan kuota per slot terukur.', 'bg' => 'bg-[#FAEDCD] text-[#916000]'],
                    ['title' => 'Bayar via QR', 'desc' => 'Transaksi praktis dengan kode QR dan batas waktu pembayaran yang jelas.', 'bg' => 'bg-[#F8F2E7] text-[#6F4528]'],
                    ['title' => 'Pantau Status', 'desc' => 'Lihat progres pesanan secara real-time dari diproses hingga siap diambil.', 'bg' => 'bg-[#E3EBDA] text-[#2E4A34]'],
                ];
            @endphp
            @foreach ($features as $idx => $feat)
                <div class="rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm">
                    <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-2xl {{ $feat['bg'] }} text-sm font-bold">
                        0{{ $idx + 1 }}
                    </div>
                    <h3 class="text-base font-bold text-[#3F2616]">{{ $feat['title'] }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#85766A]">{{ $feat['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Menu Favorit Section (#E3EBDA Mint Surface) --}}
    <section class="mt-6 bg-[#E3EBDA] py-14">
        <div class="mx-auto max-w-[1440px] px-6 lg:px-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#2E4A34]">Pilihan Terpopuler</span>
                    <h2 class="mt-1 text-2xl font-bold text-[#3F2616] lg:text-3xl">Menu Favorit Hidji</h2>
                </div>
                <a href="{{ route('menu.index') }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#2E4A34] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#243B29]">
                    Lihat semua menu &rarr;
                </a>
            </div>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($favoriteMenus as $menu)
                    <div class="flex flex-col justify-between rounded-3xl border border-[#B4C9A8]/60 bg-white p-4 shadow-sm">
                        <div>
                            <div class="relative">
                                <x-ilustrasi-menu :kategori="$menu->kategori" :nama="$menu->nama" :fotoUrl="$menu->foto_url" />
                                @if (! $menu->is_tersedia)
                                    <span class="absolute right-3 top-3 rounded-full bg-[#FBE0D6] px-3 py-1 text-xs font-bold text-[#9A3A27]">Habis</span>
                                @endif
                            </div>
                            <div class="mt-4">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#6F9168]">{{ $menu->kategori }}</span>
                                <h3 class="mt-0.5 text-base font-bold text-[#3F2616]">{{ $menu->nama }}</h3>
                                <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-[#85766A]">{{ $menu->deskripsi }}</p>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-[#E8DECC] pt-3">
                            <span class="text-base font-bold text-[#6F4528]">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                            @if ($menu->is_tersedia)
                                @auth
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                        <button type="submit" class="rounded-full bg-[#6F4528] px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-[#5A371F]">
                                            + Tambah
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="rounded-full bg-[#6F4528] px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-[#5A371F]">
                                        + Tambah
                                    </a>
                                @endauth
                            @else
                                <span class="rounded-full bg-[#FBE0D6] px-3 py-1.5 text-xs font-semibold text-[#9A3A27]">Stok Habis</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cara Memesan (4 Steps) --}}
    <section id="cara-pesan" class="mx-auto max-w-[1440px] px-6 py-16 lg:px-20">
        <div class="text-center">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#6F4528]">Mudah &amp; Terstruktur</span>
            <h2 class="mt-1 text-2xl font-bold text-[#3F2616] lg:text-3xl">Cara Memesan di Hidji</h2>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $steps = [
                    ['num' => '1', 'title' => 'Pilih Menu', 'desc' => 'Jelajahi katalog kopi, non-kopi, dan makanan. Tambahkan catatan khusus per item jika perlu.'],
                    ['num' => '2', 'title' => 'Tentukan Slot Ambil', 'desc' => 'Pilih jam pengambilan yang tersedia agar pesanan disiapkan segar tepat sebelum Anda tiba.'],
                    ['num' => '3', 'title' => 'Bayar via QR', 'desc' => 'Scan QR dan konfirmasi pembayaran dalam 15 menit untuk mengunci bahan baku pesanan Anda.'],
                    ['num' => '4', 'title' => 'Ambil Tanpa Antre', 'desc' => 'Pantau status hingga Siap Diambil, lalu tunjukkan kode pesanan di konter Gerai Hidji.'],
                ];
            @endphp
            @foreach ($steps as $s)
                <div class="rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#3F2616] text-sm font-bold text-white">
                        {{ $s['num'] }}
                    </div>
                    <h3 class="mt-4 text-base font-bold text-[#3F2616]">{{ $s['title'] }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#85766A]">{{ $s['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Closing Banner --}}
    <section class="mx-auto max-w-[1440px] px-6 lg:px-20">
        <div class="flex flex-col items-start justify-between gap-6 rounded-[32px] bg-[#2E4A34] px-8 py-10 text-white lg:flex-row lg:items-center lg:px-14">
            <div class="max-w-xl">
                <h2 class="text-2xl font-bold tracking-tight lg:text-3xl">Waktu istirahat singkat?</h2>
                <p class="mt-2 text-sm leading-relaxed text-[#E3EBDA]">
                    Jangan habiskan waktu istirahat Anda untuk mengantre. Pesan dari kelas atau ruang kerja, dan ambil pesanan saat sudah siap.
                </p>
            </div>
            <a href="{{ route('menu.index') }}" class="shrink-0 rounded-full bg-[#F8F2E7] px-7 py-3.5 text-sm font-bold text-[#3F2616] shadow-sm transition hover:bg-white">
                Mulai Pesan Sekarang &rarr;
            </a>
        </div>
    </section>
@endsection
