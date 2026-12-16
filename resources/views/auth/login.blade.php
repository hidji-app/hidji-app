@extends('layouts.auth')

@section('title', 'Masuk — Hidji Coffee & Matcha')

@section('content')
    <div class="rounded-[28px] border border-[#E8DECC] bg-white p-8 shadow-sm">
        <a href="{{ route('home') }}" aria-label="Kembali ke beranda" class="mb-5 inline-flex items-center gap-2 rounded-full border border-[#E8DECC] px-3.5 py-2 text-sm font-semibold text-[#6F4528] transition hover:border-[#6F4528] hover:bg-[#F8F2E7]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Beranda</span>
        </a>

        <div class="mb-6 grid grid-cols-2 rounded-full border border-[#E8DECC] bg-[#F8F2E7] p-1">
            <a href="{{ route('login') }}" class="rounded-full bg-[#6F4528] py-2.5 text-center text-sm font-semibold text-white shadow-sm">
                Masuk
            </a>
            <a href="{{ route('register') }}" class="rounded-full py-2.5 text-center text-sm font-semibold text-[#85766A] transition hover:text-[#3F2616]">
                Daftar
            </a>
        </div>

        <h2 class="text-2xl font-bold tracking-tight text-[#3F2616]">Selamat datang kembali</h2>
        <p class="mt-1 text-sm text-[#85766A]">Masuk untuk memesan kopi, matcha, dan memantau antrean Anda.</p>

        <x-flash-toast />

        <form action="{{ route('login.submit') }}" method="POST" class="mt-6 space-y-4" x-data="{ email: @js(old('email', '')), password: '', show: false }">
            @csrf

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-[#3F2616]">Email</label>
                <input id="email" name="email" type="email" x-model="email" required autofocus
                    placeholder="nama@email.com"
                    class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 px-4 py-3 text-sm text-[#3F2616] placeholder-[#85766A]/60 focus:border-[#6F4528] focus:bg-white focus:outline-none">
                @error('email')
                    <p class="mt-1 text-xs text-[#9A3A27]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-[#3F2616]">Kata sandi</label>
                <div class="relative">
                    <input id="password" name="password" :type="show ? 'text' : 'password'" x-model="password" required
                        placeholder="Masukkan kata sandi"
                        class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 px-4 py-3 pr-11 text-sm text-[#3F2616] placeholder-[#85766A]/60 focus:border-[#6F4528] focus:bg-white focus:outline-none">
                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-3 flex items-center text-xs font-medium text-[#85766A] hover:text-[#3F2616]">
                        <span x-text="show ? 'Sembunyi' : 'Lihat'"></span>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-xs text-[#9A3A27]">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-[#85766A]">
                    <input type="checkbox" name="remember" class="rounded border-[#C9A98A] text-[#6F4528] focus:ring-[#6F4528]">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="w-full rounded-full bg-[#6F4528] py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5A371F]">
                Masuk ke Akun
            </button>

            <div class="border-t border-[#E8DECC] pt-4">
                <p class="mb-2.5 text-center text-xs font-medium text-[#85766A]">Isi cepat akun demo (kata sandi: <code class="rounded bg-[#F8F2E7] px-1.5 py-0.5 text-[#3F2616]">password123</code>):</p>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" @click="email = 'rina@mail.com'; password = 'password123'"
                        class="rounded-full border border-[#E8DECC] bg-[#F8F2E7] px-3 py-1.5 text-xs font-semibold text-[#3F2616] transition hover:border-[#6F4528]">
                        Pelanggan
                    </button>
                    <button type="button" @click="email = 'sari@hidji.id'; password = 'password123'"
                        class="rounded-full border border-[#B4C9A8] bg-[#E3EBDA] px-3 py-1.5 text-xs font-semibold text-[#2E4A34] transition hover:bg-[#B4C9A8]/50">
                        Staf
                    </button>
                    <button type="button" @click="email = 'hendra@hidji.id'; password = 'password123'"
                        class="rounded-full border border-[#C9A98A] bg-[#FAEDCD] px-3 py-1.5 text-xs font-semibold text-[#916000] transition hover:bg-[#FAEDCD]/80">
                        Admin
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
