@extends('layouts.staff')

@section('title', 'Komposisi Bahan per Menu — Staf Hidji')

@section('content')
    <div x-data="{ showModal: false }">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#3F2616]">Komposisi Bahan per Menu</h1>
                <p class="mt-1 text-sm text-[#85766A]">Lihat resep takaran per porsi dan kapasitas produksi otomatis berdasarkan stok tersedia.</p>
            </div>
            @if ($selectedMenu)
                <button type="button" @click="showModal = true"
                    class="rounded-full border border-[#C9A98A] bg-white px-5 py-2.5 text-sm font-semibold text-[#3F2616] hover:border-[#6F4528]">
                    Buka Modal Detail Komposisi
                </button>
            @endif
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Left Menu Selector --}}
            <div class="space-y-2.5 lg:col-span-4">
                @foreach ($menus as $menu)
                    @php $isSelected = $selectedMenu && $selectedMenu->id === $menu->id; @endphp
                    <a href="{{ route('staf.komposisi', ['menu_id' => $menu->id]) }}"
                        class="flex items-center justify-between rounded-2xl border px-4 py-3.5 transition {{ $isSelected ? 'border-[#2E4A34] bg-[#E3EBDA] shadow-sm' : 'border-[#E8DECC] bg-white hover:border-[#C9A98A]' }}">
                        <div>
                            <p class="text-sm font-bold text-[#3F2616]">{{ $menu->nama }}</p>
                            <p class="text-xs text-[#85766A]">{{ $menu->kategori }}</p>
                        </div>
                        @if ($menu->is_tersedia)
                            <span class="rounded-full bg-[#2E4A34] px-2.5 py-0.5 text-xs font-semibold text-white">
                                {{ $menu->estimasi_porsi }} porsi
                            </span>
                        @else
                            <span class="rounded-full bg-[#FBE0D6] px-2.5 py-0.5 text-xs font-semibold text-[#9A3A27]">
                                Habis
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>

            {{-- Right Ingredient Detail Panel --}}
            <div class="lg:col-span-8">
                @if ($selectedMenu)
                    <div class="rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#E8DECC] pb-5">
                            <div>
                                <span class="text-xs font-semibold uppercase tracking-wider text-[#6F9168]">{{ $selectedMenu->kategori }}</span>
                                <h2 class="text-2xl font-bold text-[#3F2616]">{{ $selectedMenu->nama }}</h2>
                            </div>
                            <div class="rounded-2xl px-4 py-2 text-right {{ $selectedMenu->estimasi_porsi > 0 ? 'bg-[#E3EBDA] text-[#2E4A34]' : 'bg-[#FBE0D6] text-[#9A3A27]' }}">
                                <span class="block text-[11px] font-semibold">Estimasi Kapasitas</span>
                                <span class="text-lg font-bold">~{{ $selectedMenu->estimasi_porsi }} Porsi Tersisa</span>
                            </div>
                        </div>

                        <div class="mt-5 overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="border-b border-[#E8DECC] text-xs font-semibold uppercase text-[#85766A]">
                                    <tr>
                                        <th class="py-3">Bahan Baku</th>
                                        <th class="py-3 text-right">Takaran / porsi</th>
                                        <th class="py-3 text-right">Stok tersedia</th>
                                        <th class="py-3 text-right">Cukup untuk</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E8DECC]">
                                    @forelse ($selectedMenu->menuBahans as $mb)
                                        @php
                                            $tersedia = $mb->bahan?->stok_tersedia ?? 0;
                                            $cukup = $mb->takaran > 0 ? (int) floor($tersedia / $mb->takaran) : 0;
                                            $isBottleneck = $cukup === $selectedMenu->estimasi_porsi;
                                        @endphp
                                        <tr class="{{ $isBottleneck ? 'bg-[#FAEDCD]/40' : '' }}">
                                            <td class="py-3.5 font-semibold text-[#3F2616]">
                                                {{ $mb->bahan?->nama ?? '-' }}
                                                @if ($isBottleneck)
                                                    <span class="ml-1.5 rounded-full bg-[#FAEDCD] px-2 py-0.5 text-[10px] font-bold text-[#916000]">Pembatas</span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 text-right">{{ $mb->takaran }} {{ $mb->bahan?->satuan }}</td>
                                            <td class="py-3.5 text-right font-medium">{{ number_format($tersedia, 0, ',', '.') }} {{ $mb->bahan?->satuan }}</td>
                                            <td class="py-3.5 text-right font-bold {{ $cukup === 0 ? 'text-[#9A3A27]' : 'text-[#2E4A34]' }}">
                                                {{ $cukup }} porsi
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="py-6 text-center text-[#85766A]">Belum ada komposisi bahan terdaftar.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6 rounded-2xl border border-[#E8DECC] bg-[#F8F2E7] p-4 text-xs text-[#85766A]">
                            <strong>Akses Staf (Lihat Saja):</strong> Perubahan takaran resep hanya dapat dilakukan oleh Admin melalui menu <em>Kelola Menu</em>.
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Screen 16: Modal Detail Komposisi Menu (1040px) --}}
        @if ($selectedMenu)
            <div x-show="showModal" x-cloak x-transition.opacity
                class="fixed inset-0 z-50 flex items-center justify-center bg-[#3F2616]/55 p-4 backdrop-blur-sm">
                <div @click.away="showModal = false"
                    class="w-full max-w-[1040px] rounded-[28px] border border-[#E8DECC] bg-white p-6 shadow-xl lg:p-8">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#E8DECC] pb-4">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-[#6F9168]">Detail Komposisi Menu</span>
                            <h3 class="text-xl font-bold text-[#3F2616]">{{ $selectedMenu->nama }} — Estimasi ~{{ $selectedMenu->estimasi_porsi }} Porsi Tersisa</h3>
                        </div>
                        <button type="button" @click="showModal = false" class="rounded-full bg-[#F8F2E7] px-3 py-1 text-sm font-bold text-[#3F2616]">&times;</button>
                    </div>

                    <div class="mt-5 overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-[#E8DECC] bg-[#F8F2E7] text-xs font-semibold uppercase text-[#85766A]">
                                <tr>
                                    <th class="px-4 py-3">Bahan Baku</th>
                                    <th class="px-4 py-3 text-right">Takaran / Porsi</th>
                                    <th class="px-4 py-3 text-right">Stok Tersedia</th>
                                    <th class="px-4 py-3 text-right">Kapasitas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E8DECC]">
                                @foreach ($selectedMenu->menuBahans as $mb)
                                    @php
                                        $tersedia = $mb->bahan?->stok_tersedia ?? 0;
                                        $cukup = $mb->takaran > 0 ? (int) floor($tersedia / $mb->takaran) : 0;
                                    @endphp
                                    <tr>
                                        <td class="px-4 py-3 font-semibold text-[#3F2616]">{{ $mb->bahan?->nama }}</td>
                                        <td class="px-4 py-3 text-right">{{ $mb->takaran }} {{ $mb->bahan?->satuan }}</td>
                                        <td class="px-4 py-3 text-right">{{ number_format($tersedia, 0, ',', '.') }} {{ $mb->bahan?->satuan }}</td>
                                        <td class="px-4 py-3 text-right font-bold {{ $cukup === $selectedMenu->estimasi_porsi ? 'text-[#916000]' : 'text-[#2E4A34]' }}">
                                            Cukup untuk {{ $cukup }} porsi
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center justify-end gap-3 border-t border-[#E8DECC] pt-4">
                        <button type="button" disabled
                            class="cursor-not-allowed rounded-full border border-[#E8DECC] bg-[#F8F2E7] px-5 py-2.5 text-xs font-semibold text-[#85766A]">
                            Edit Resep di Admin (Khusus Admin)
                        </button>
                        <button type="button" @click="showModal = false"
                            class="rounded-full bg-[#3F2616] px-6 py-2.5 text-sm font-semibold text-white">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
