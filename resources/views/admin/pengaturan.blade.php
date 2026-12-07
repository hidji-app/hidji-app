@extends('layouts.admin')

@section('title', 'Pengguna & Pengaturan — Admin Hidji')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#3F2616]">Pengguna &amp; Pengaturan Sistem</h1>
        <p class="mt-1 text-sm text-[#85766A]">Kelola akun operasional staf/admin dan parameter slot waktu Gerai Hidji.</p>
    </div>

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Left: Akun Pengguna --}}
        <div class="lg:col-span-7">
            <div class="rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-[#3F2616]">Akun Pengguna</h2>
                        <p class="text-xs text-[#85766A]">Daftar pengelola, staf kasir, dan pelanggan terdaftar.</p>
                    </div>
                    <a href="{{ route('admin.pengaturan.akun.create') }}" class="rounded-full bg-[#2E4A34] px-5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#243B29]">
                        + Tambah Akun
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-[#E8DECC] bg-[#F8F2E7] text-xs font-semibold uppercase text-[#85766A]">
                            <tr>
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Role</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E8DECC]">
                            @foreach ($users as $u)
                                <tr>
                                    <td class="px-4 py-3">
                                        <p class="font-semibold text-[#3F2616]">{{ $u->name }}</p>
                                        <p class="text-xs text-[#85766A]">{{ $u->email }}</p>
                                    </td>
                                    <td class="px-4 py-3">
                                        @php
                                            $roleBadge = match ($u->role) {
                                                'admin' => 'bg-[#FAEDCD] text-[#916000]',
                                                'staf' => 'bg-[#E3EBDA] text-[#2E4A34]',
                                                default => 'bg-[#F8F2E7] text-[#3F2616]',
                                            };
                                        @endphp
                                        <span class="rounded-full px-3 py-0.5 text-xs font-bold capitalize {{ $roleBadge }}">{{ $u->role }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $u->is_active ? 'bg-[#E3EBDA] text-[#2E4A34]' : 'bg-[#FBE0D6] text-[#9A3A27]' }}">
                                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        @if ($u->id !== auth()->id())
                                            <form action="{{ route('admin.pengaturan.akun.toggle', $u) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-full border border-[#E8DECC] px-3 py-1 text-xs font-semibold text-[#3F2616] hover:border-[#6F4528]">
                                                    {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-[#85766A]">Anda</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right: Pengaturan Sistem --}}
        <div class="lg:col-span-5">
            <form action="{{ route('admin.pengaturan.update') }}" method="POST"
                class="space-y-4 rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm">
                @csrf
                @method('PUT')

                <div>
                    <h2 class="text-lg font-bold text-[#3F2616]">Pengaturan Sistem</h2>
                    <p class="text-xs text-[#85766A]">Parameter operasional slot dan batas pembayaran.</p>
                </div>

                <div>
                    <label for="kapasitas_slot" class="mb-1 block text-sm font-semibold text-[#3F2616]">Kapasitas per slot (pesanan)</label>
                    <input id="kapasitas_slot" name="kapasitas_slot" type="number" min="1" max="100"
                        value="{{ old('kapasitas_slot', $pengaturan->kapasitas_slot) }}" required
                        class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 px-4 py-2.5 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">
                </div>

                <div>
                    <label for="durasi_slot" class="mb-1 block text-sm font-semibold text-[#3F2616]">Durasi slot (menit)</label>
                    <input id="durasi_slot" name="durasi_slot" type="number" min="5" max="120"
                        value="{{ old('durasi_slot', $pengaturan->durasi_slot) }}" required
                        class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 px-4 py-2.5 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">
                </div>

                <div>
                    <label for="batas_bayar_menit" class="mb-1 block text-sm font-semibold text-[#3F2616]">Batas waktu pembayaran (menit)</label>
                    <input id="batas_bayar_menit" name="batas_bayar_menit" type="number" min="5" max="120"
                        value="{{ old('batas_bayar_menit', $pengaturan->batas_bayar_menit) }}" required
                        class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 px-4 py-2.5 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="jam_buka" class="mb-1 block text-sm font-semibold text-[#3F2616]">Jam buka</label>
                        <input id="jam_buka" name="jam_buka" type="time"
                            value="{{ old('jam_buka', $pengaturan->jam_buka) }}" required
                            class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 px-4 py-2.5 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label for="jam_tutup" class="mb-1 block text-sm font-semibold text-[#3F2616]">Jam tutup</label>
                        <input id="jam_tutup" name="jam_tutup" type="time"
                            value="{{ old('jam_tutup', $pengaturan->jam_tutup) }}" required
                            class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 px-4 py-2.5 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">
                    </div>
                </div>

                <button type="submit" class="w-full rounded-full bg-[#6F4528] py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#5A371F]">
                    Simpan Pengaturan
                </button>

                @if ($pengaturan->updated_at)
                    <p class="pt-1 text-center text-xs text-[#85766A]">
                        Terakhir diubah oleh <strong>{{ $pengaturan->updatedBy?->name ?? 'Sistem' }}</strong>
                        pada {{ $pengaturan->updated_at->format('d M Y, H:i') }} WIB
                    </p>
                @endif
            </form>
        </div>
    </div>
@endsection
