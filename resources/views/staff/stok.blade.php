@extends('layouts.staff')

@section('title', 'Manajemen Stok Bahan — Staf Hidji')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#3F2616]">Manajemen Stok Bahan</h1>
            <p class="mt-1 text-sm text-[#85766A]">Pantau stok fisik, stok yang sedang ditahan pesanan belum dibayar, dan stok tersedia.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('staf.notifikasi') }}" class="rounded-full border border-[#E8DECC] bg-white px-5 py-2.5 text-sm font-semibold text-[#3F2616] hover:border-[#6F4528]">
                Lihat notifikasi
            </a>
            <a href="{{ route('staf.stok.restock') }}" class="rounded-full bg-[#2E4A34] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#243B29]">
                + Catat restock
            </a>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-3xl border border-[#B4C9A8] bg-[#E3EBDA] p-5">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#2E4A34]">Stok Aman</span>
            <p class="mt-1 text-3xl font-bold text-[#2E4A34]">{{ $counts['aman'] }}</p>
        </div>
        <div class="rounded-3xl border border-[#FAEDCD] bg-[#FAEDCD] p-5">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#916000]">Stok Menipis</span>
            <p class="mt-1 text-3xl font-bold text-[#916000]">{{ $counts['menipis'] }}</p>
        </div>
        <div class="rounded-3xl border border-[#FBE0D6] bg-[#FBE0D6] p-5">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#9A3A27]">Stok Habis</span>
            <p class="mt-1 text-3xl font-bold text-[#9A3A27]">{{ $counts['habis'] }}</p>
        </div>
    </div>

    @if ($counts['menipis'] + $counts['habis'] > 0)
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#FAEDCD] bg-[#FAEDCD]/80 px-5 py-3.5 text-sm text-[#916000]">
            <span>Terdapat <strong>{{ $counts['menipis'] + $counts['habis'] }} bahan</strong> yang perlu segera diisi ulang agar menu tetap tersedia.</span>
            <a href="{{ route('staf.notifikasi') }}" class="font-bold underline">Cek Notifikasi &rarr;</a>
        </div>
    @endif

    {{-- Filter Pills --}}
    <div class="mb-5 flex flex-wrap gap-2">
        @foreach (['semua' => 'Semua', 'aman' => 'Aman', 'menipis' => 'Menipis', 'habis' => 'Habis'] as $key => $label)
            <a href="{{ route('staf.stok', ['status' => $key]) }}"
                class="rounded-full px-5 py-2 text-sm font-semibold transition {{ $filter === $key ? 'bg-[#3F2616] text-white' : 'border border-[#E8DECC] bg-white text-[#3F2616]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Stock Table --}}
    <div class="overflow-hidden rounded-3xl border border-[#E8DECC] bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#E8DECC] bg-[#F8F2E7] text-xs font-semibold uppercase tracking-wider text-[#85766A]">
                    <tr>
                        <th class="px-6 py-4">Nama bahan</th>
                        <th class="px-4 py-4 text-right">Stok fisik</th>
                        <th class="px-4 py-4 text-right">Ditahan</th>
                        <th class="px-4 py-4 text-right">Tersedia</th>
                        <th class="px-4 py-4 text-right">Batas min.</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8DECC]">
                    @forelse ($bahans as $bahan)
                        <tr class="hover:bg-[#F8F2E7]/40">
                            <td class="px-6 py-4 font-semibold text-[#3F2616]">{{ $bahan->nama }}</td>
                            <td class="px-4 py-4 text-right tabular-nums">{{ number_format($bahan->stok_fisik, 0, ',', '.') }} {{ $bahan->satuan }}</td>
                            <td class="px-4 py-4 text-right tabular-nums text-[#85766A]">{{ number_format($bahan->stok_ditahan, 0, ',', '.') }} {{ $bahan->satuan }}</td>
                            <td class="px-4 py-4 text-right font-bold tabular-nums text-[#3F2616]">{{ number_format($bahan->stok_tersedia, 0, ',', '.') }} {{ $bahan->satuan }}</td>
                            <td class="px-4 py-4 text-right tabular-nums text-[#85766A]">{{ number_format($bahan->stok_minimum, 0, ',', '.') }} {{ $bahan->satuan }}</td>
                            <td class="px-6 py-4 text-center">
                                @if ($bahan->status_stok === 'aman')
                                    <span class="rounded-full bg-[#E3EBDA] px-3 py-1 text-xs font-bold text-[#2E4A34]">Aman</span>
                                @elseif ($bahan->status_stok === 'menipis')
                                    <span class="rounded-full bg-[#FAEDCD] px-3 py-1 text-xs font-bold text-[#916000]">Menipis</span>
                                @else
                                    <span class="rounded-full bg-[#FBE0D6] px-3 py-1 text-xs font-bold text-[#9A3A27]">Habis</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-[#85766A]">Tidak ada data bahan baku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
