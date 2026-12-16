@extends('layouts.auth')

@section('title', 'Daftar — Hidji Coffee & Matcha')

@section('content')
    <div class="rounded-[28px] border border-[#E8DECC] bg-white p-8 shadow-sm">
        <a href="{{ route('home') }}" aria-label="Kembali ke beranda" class="mb-5 inline-flex items-center gap-2 rounded-full border border-[#E8DECC] px-3.5 py-2 text-sm font-semibold text-[#6F4528] transition hover:border-[#6F4528] hover:bg-[#F8F2E7]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Beranda</span>
        </a>

        <div class="mb-6 grid grid-cols-2 rounded-full border border-[#E8DECC] bg-[#F8F2E7] p-1">
            <a href="{{ route('login') }}" class="rounded-full py-2.5 text-center text-sm font-semibold text-[#85766A] transition hover:text-[#3F2616]">
                Masuk
            </a>
            <a href="{{ route('register') }}" class="rounded-full bg-[#6F4528] py-2.5 text-center text-sm font-semibold text-white shadow-sm">
                Daftar
            </a>
        </div>

        <h2 class="text-2xl font-bold tracking-tight text-[#3F2616]">Buat akun baru</h2>
        <p class="mt-1 text-sm text-[#85766A]">Daftar dalam hitungan detik untuk mulai pre-order di Gerai Hidji.</p>

        <x-flash-toast />

        <form action="{{ route('register.submit') }}" method="POST" class="mt-6 space-y-4" x-data="{ show: false }">
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-[#3F2616]">Nama lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                    placeholder="Contoh: Rina Pratiwi"
                    class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 px-4 py-3 text-sm text-[#3F2616] placeholder-[#85766A]/60 focus:border-[#6F4528] focus:bg-white focus:outline-none">
                @error('name')
                    <p class="mt-1 text-xs text-[#9A3A27]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-[#3F2616]">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                    placeholder="nama@email.com"
                    class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 px-4 py-3 text-sm text-[#3F2616] placeholder-[#85766A]/60 focus:border-[#6F4528] focus:bg-white focus:outline-none">
                @error('email')
                    <p class="mt-1 text-xs text-[#9A3A27]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-[#3F2616]">Kata sandi</label>
                <div class="relative">
                    <input id="password" name="password" :type="show ? 'text' : 'password'" required minlength="8"
                        placeholder="Minimal 8 karakter"
                        class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 px-4 py-3 pr-16 text-sm text-[#3F2616] placeholder-[#85766A]/60 focus:border-[#6F4528] focus:bg-white focus:outline-none">
                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-3 flex items-center text-xs font-medium text-[#85766A] hover:text-[#3F2616]">
                        <span x-text="show ? 'Sembunyi' : 'Lihat'"></span>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-xs text-[#9A3A27]">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full rounded-full bg-[#6F4528] py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5A371F]">
                Daftar &amp; Mulai Pesan
            </button>
        </form>
    </div>
@endsection
