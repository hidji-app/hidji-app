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
                    <x-brand-logo :dark="true" />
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
                <div class="relative flex h-60 w-60 items-center justify-center rounded-[32px] bg-[#E3EBDA]/10 border border-white/10">
                    <svg class="h-44 w-44" viewBox="0 0 180 180" fill="none">
                        <circle cx="90" cy="90" r="76" fill="#E3EBDA" fill-opacity="0.12" />
                        <path d="M56 62 L65 138 C66 142 69 145 74 145 L106 145 C111 145 114 142 115 138 L124 62 Z" fill="#F8F2E7" />
                        <path d="M61 84 L67 136 C67.5 139 70 140 73 140 L107 140 C110 140 112.5 139 113 136 L119 84 Z" fill="#6F9168" />
                        <path d="M61 84 Q90 76 119 84 L119 94 Q90 87 61 94 Z" fill="#E3EBDA" />
                        <rect x="50" y="50" width="80" height="13" rx="6.5" fill="#C9A98A" />
                        <path d="M105 26 L96 55" stroke="#3F2616" stroke-width="5" stroke-linecap="round" />
                        <circle cx="132" cy="46" r="18" fill="#FAEDCD" />
                        <path d="M126 46 L130 50 L138 42" stroke="#2E4A34" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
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
