@extends('layouts.admin')

@section('title', 'Kelola Menu — Admin Hidji')

@section('content')
    <div x-data="{ deleteId: null, deleteName: '', deleteUrl: '' }">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#3F2616]">Kelola Menu &amp; Resep</h1>
                <p class="mt-1 text-sm text-[#85766A]">Atur daftar menu, harga, foto, dan takaran bahan baku per porsi.</p>
            </div>
            <a href="{{ route('admin.menu.create') }}" class="rounded-full bg-[#2E4A34] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#243B29]">
                + Tambah Menu
            </a>
        </div>

        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap gap-2">
                @foreach (['Semua', 'Kopi', 'Non-Kopi', 'Makanan'] as $cat)
                    <a href="{{ route('admin.menu.index', ['kategori' => $cat, 'q' => $search]) }}"
                        class="rounded-full px-5 py-2 text-sm font-semibold {{ $activeKategori === $cat ? 'bg-[#3F2616] text-white' : 'border border-[#E8DECC] bg-white text-[#3F2616]' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('admin.menu.index') }}" method="GET" class="flex items-center gap-2">
                <input type="hidden" name="kategori" value="{{ $activeKategori }}">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama menu..."
                    class="rounded-full border border-[#E8DECC] bg-white px-4 py-2 text-sm text-[#3F2616] focus:border-[#6F4528] focus:outline-none">
                <button type="submit" class="rounded-full bg-[#6F4528] px-4 py-2 text-xs font-semibold text-white">Cari</button>
            </form>
        </div>

        <div class="overflow-hidden rounded-3xl border border-[#E8DECC] bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#E8DECC] bg-[#F8F2E7] text-xs font-semibold uppercase text-[#85766A]">
                        <tr>
                            <th class="px-6 py-4">Menu</th>
                            <th class="px-4 py-4">Kategori</th>
                            <th class="px-4 py-4 text-right">Harga</th>
                            <th class="px-4 py-4 text-center">Estimasi Stok</th>
                            <th class="px-4 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8DECC]">
                        @forelse ($menus as $menu)
                            <tr class="hover:bg-[#F8F2E7]/40">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <x-ilustrasi-menu :kategori="$menu->kategori" :nama="$menu->nama" :fotoUrl="$menu->foto_url" size="sm" />
                                        <div>
                                            <p class="font-bold text-[#3F2616]">{{ $menu->nama }}</p>
                                            <p class="text-xs text-[#85766A]">{{ $menu->menuBahans->count() }} bahan baku</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="rounded-full bg-[#F8F2E7] px-3 py-1 text-xs font-semibold text-[#3F2616]">{{ $menu->kategori }}</span>
                                </td>
                                <td class="px-4 py-4 text-right font-bold text-[#6F4528]">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                                <td class="px-4 py-4 text-center">
                                    @if ($menu->estimasi_porsi > 0)
                                        <span class="text-xs font-semibold text-[#2E4A34]">{{ $menu->estimasi_porsi }} porsi</span>
                                    @else
                                        <span class="rounded-full bg-[#FBE0D6] px-2.5 py-0.5 text-xs font-bold text-[#9A3A27]">Bahan Habis</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <form action="{{ route('admin.menu.toggle', $menu) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="rounded-full px-3 py-1 text-xs font-bold transition {{ $menu->is_active ? 'bg-[#E3EBDA] text-[#2E4A34]' : 'bg-[#FBE0D6] text-[#9A3A27]' }}">
                                            {{ $menu->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.menu.edit', $menu) }}"
                                            class="rounded-full border border-[#E8DECC] px-3.5 py-1.5 text-xs font-semibold text-[#3F2616] hover:border-[#6F4528]">
                                            Ubah
                                        </a>
                                        <button type="button"
                                            @click="deleteId = {{ $menu->id }}; deleteName = @js($menu->nama); deleteUrl = @js(route('admin.menu.destroy', $menu))"
                                            class="rounded-full px-3.5 py-1.5 text-xs font-semibold text-[#9A3A27] hover:bg-[#FBE0D6]">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-[#85766A]">Belum ada menu ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Delete Confirmation Modal --}}
        <div x-show="deleteId !== null" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#3F2616]/55 p-4 backdrop-blur-sm">
            <div @click.away="deleteId = null" class="w-full max-w-md rounded-3xl border border-[#E8DECC] bg-white p-7 shadow-xl">
                <h2 class="text-lg font-bold text-[#3F2616]">Hapus Menu?</h2>
                <p class="mt-2 text-sm text-[#85766A]">
                    Apakah Anda yakin ingin menghapus <strong class="text-[#3F2616]" x-text="deleteName"></strong>? Riwayat pesanan lama tetap aman tersimpan.
                </p>
                <div class="mt-6 flex justify-end gap-2.5">
                    <button type="button" @click="deleteId = null" class="rounded-full border border-[#E8DECC] px-5 py-2 text-sm font-semibold text-[#3F2616]">
                        Batal
                    </button>
                    <form :action="deleteUrl" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-full bg-[#9A3A27] px-5 py-2 text-sm font-semibold text-white">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
