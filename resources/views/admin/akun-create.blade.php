@extends('layouts.admin')

@section('title', 'Tambah Akun Operasional — Admin Hidji')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('admin.pengaturan') }}" class="text-xs font-semibold text-[#6F4528] hover:underline">&larr; Kembali ke Pengguna &amp; Pengaturan</a>
            <h1 class="mt-2 text-2xl font-bold text-[#3F2616]">Tambah Akun Staf / Admin</h1>
            <p class="mt-1 text-sm text-[#85766A]">Buat akun operasional baru untuk staf kasir atau pengelola gerai.</p>
        </div>

        <form action="{{ route('admin.pengaturan.akun.store') }}" method="POST"
            x-data="{ role: @js(old('role', 'staf')), showPass: false }"
            class="space-y-5 rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm lg:p-8">
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-sm font-semibold text-[#3F2616]">Nama lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                    placeholder="Contoh: Bagas Nugroho"
                    class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/40 px-4 py-3 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-sm font-semibold text-[#3F2616]">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                    placeholder="nama@hidji.id"
                    class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/40 px-4 py-3 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-[#3F2616]">Kata sandi</label>
                    <div class="relative">
                        <input id="password" name="password" :type="showPass ? 'text' : 'password'" required minlength="8"
                            placeholder="Min. 8 karakter"
                            class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/40 px-4 py-3 pr-14 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">
                        <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-3 text-xs font-medium text-[#85766A]" x-text="showPass ? 'Tutup' : 'Lihat'"></button>
                    </div>
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-[#3F2616]">Konfirmasi kata sandi</label>
                    <input id="password_confirmation" name="password_confirmation" :type="showPass ? 'text' : 'password'" required minlength="8"
                        placeholder="Ulangi kata sandi"
                        class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/40 px-4 py-3 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">
                </div>
            </div>

            <div>
                <span class="mb-2 block text-sm font-semibold text-[#3F2616]">Peran Akun</span>
                <div class="grid gap-3 sm:grid-cols-2">
                    <label @click="role = 'staf'"
                        :class="role === 'staf' ? 'border-[#2E4A34] bg-[#E3EBDA]/60' : 'border-[#E8DECC] bg-white'"
                        class="cursor-pointer rounded-2xl border p-4 transition">
                        <input type="radio" name="role" value="staf" x-model="role" class="sr-only">
                        <span class="block text-sm font-bold text-[#3F2616]">Staf Kasir / Barista</span>
                        <span class="mt-0.5 block text-xs text-[#85766A]">Akses antrean pesanan, manajemen stok, dan catat restock.</span>
                    </label>

                    <label @click="role = 'admin'"
                        :class="role === 'admin' ? 'border-[#6F4528] bg-[#FAEDCD]/60' : 'border-[#E8DECC] bg-white'"
                        class="cursor-pointer rounded-2xl border p-4 transition">
                        <input type="radio" name="role" value="admin" x-model="role" class="sr-only">
                        <span class="block text-sm font-bold text-[#3F2616]">Admin Pengelola</span>
                        <span class="mt-0.5 block text-xs text-[#85766A]">Akses penuh dashboard, menu, laporan, dan pengaturan sistem.</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-between border-t border-[#E8DECC] pt-5">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-[#3F2616]">
                    <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded border-[#C9A98A] text-[#2E4A34]">
                    <span>Akun langsung aktif</span>
                </label>

                <div class="flex gap-3">
                    <a href="{{ route('admin.pengaturan') }}" class="rounded-full border border-[#E8DECC] px-6 py-2.5 text-sm font-semibold text-[#3F2616]">
                        Batal
                    </a>
                    <button type="submit" class="rounded-full bg-[#2E4A34] px-7 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#243B29]">
                        Buat Akun
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
