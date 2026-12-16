<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk — Hidji Coffee & Matcha')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8F2E7] text-[#3F2616]">
    <div class="mx-auto flex min-h-screen max-w-[1440px] flex-col lg:flex-row">
        {{-- Left Brand Panel (~640px) --}}
        <aside class="flex flex-col justify-between bg-[#2E4A34] p-8 text-[#F8F2E7] lg:w-[640px] lg:shrink-0 lg:p-14">
            <div>
                <a href="{{ route('home') }}" class="inline-block">
                    <img src="{{ asset('images/hidji-logo.jpeg') }}" alt="Hidji Coffee and Matcha" class="h-[64px] w-[128px] rounded-xl object-cover">
                </a>
                <div class="mt-12 space-y-4">
                    <span class="inline-flex items-center rounded-full bg-[#E3EBDA]/15 px-3.5 py-1 text-xs font-semibold tracking-wide text-[#E3EBDA]">
                        Gerai Hidji • Fakultas Farmasi UGM
                    </span>
                    <h1 class="text-3xl font-bold leading-tight tracking-tight text-white lg:text-4xl">
                        Pesan lebih cepat, ambil tanpa antre.
                    </h1>
                    <p class="max-w-md text-sm leading-relaxed text-[#E3EBDA]/85">
                        Nikmati kopi susu gula aren, matcha latte, dan camilan favorit di sela kuliah atau kerja tanpa harus menunggu lama di kasir.
                    </p>
                </div>
            </div>

            <div class="my-10 flex items-center justify-center">
                <img src="{{ asset('images/hidji-auth-product.png') }}" alt="Produk kopi dan roti Hidji" class="h-[320px] w-[282px] rounded-[32px] object-cover shadow-xl lg:h-[370px] lg:w-[325px]">
            </div>

            <div class="flex items-center justify-between border-t border-white/15 pt-6 text-xs text-[#B4C9A8]">
                <span>Jam Buka: 09:00 – 17:00 WIB</span>
                <span>Fakultas Farmasi UGM, Yogyakarta</span>
            </div>
        </aside>

        {{-- Right Form Panel (~800px) --}}
        <main class="flex flex-1 items-center justify-center bg-[#F8F2E7] p-6 lg:p-14">
            <div class="w-full max-w-md">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
