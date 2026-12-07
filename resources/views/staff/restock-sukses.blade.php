@extends('layouts.staff')

@section('title', 'Restock Berhasil — Staf Hidji')

@section('content')
    @php
        $bahan = $riwayat->bahan;
        $status = $bahan?->status_stok ?? 'aman';
    @endphp

    <div class="mx-auto max-w-2xl rounded-[28px] border border-[#E8DECC] bg-white p-8 shadow-sm">
        <div class="flex flex-col items-center text-center">
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#E3EBDA] text-[#2E4A34]">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="mt-4 text-2xl font-bold text-[#3F2616]">Restock Berhasil Dicatat</h1>
            <p class="mt-1 text-sm text-[#85766A]">Stok bahan <strong>{{ $bahan?->nama }}</strong> telah diperbarui oleh {{ $riwayat->user?->name ?? 'Staf' }}.</p>
        </div>

        <div class="mt-6 overflow-hidden rounded-2xl border border-[#E8DECC]">
            <table class="w-full text-sm">
                <tbody class="divide-y divide-[#E8DECC]">
                    <tr class="bg-[#F8F2E7]/40">
                        <td class="px-5 py-3 text-[#85766A]">Bahan Baku</td>
                        <td class="px-5 py-3 text-right font-bold text-[#3F2616]">{{ $bahan?->nama }}</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-[#85766A]">Stok Sebelum</td>
                        <td class="px-5 py-3 text-right font-medium">{{ number_format($riwayat->stok_sebelum, 0, ',', '.') }} {{ $bahan?->satuan }}</td>
                    </tr>
                    <tr class="bg-[#F8F2E7]/40">
                        <td class="px-5 py-3 text-[#85766A]">Penambahan</td>
                        <td class="px-5 py-3 text-right font-bold text-[#2E4A34]">+{{ number_format($riwayat->jumlah, 0, ',', '.') }} {{ $bahan?->satuan }}</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-[#85766A]">Stok Sesudah</td>
                        <td class="px-5 py-3 text-right text-base font-bold text-[#3F2616]">{{ number_format($riwayat->stok_sesudah, 0, ',', '.') }} {{ $bahan?->satuan }}</td>
                    </tr>
                    <tr class="bg-[#F8F2E7]/40">
                        <td class="px-5 py-3 text-[#85766A]">Status Stok Saat Ini</td>
                        <td class="px-5 py-3 text-right">
                            @if ($status === 'aman')
                                <span class="rounded-full bg-[#E3EBDA] px-3 py-1 text-xs font-bold text-[#2E4A34]">Aman</span>
                            @elseif ($status === 'menipis')
                                <span class="rounded-full bg-[#FAEDCD] px-3 py-1 text-xs font-bold text-[#916000]">Menipis</span>
                            @else
                                <span class="rounded-full bg-[#FBE0D6] px-3 py-1 text-xs font-bold text-[#9A3A27]">Habis</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if ($status === 'aman')
            <div class="mt-5 rounded-2xl border border-[#B4C9A8] bg-[#E3EBDA] p-4 text-xs font-medium text-[#2E4A34]">
                Peringatan stok untuk <strong>{{ $bahan?->nama }}</strong> telah terselesaikan dan menu terkait otomatis aktif kembali di katalog.
            </div>
        @endif

        @if ($remainingAlerts->isNotEmpty())
            <div class="mt-3 rounded-2xl border border-[#FAEDCD] bg-[#FAEDCD]/70 p-4 text-xs text-[#916000]">
                Masih ada <strong>{{ $remainingAlerts->count() }} bahan lain</strong> berstatus menipis/habis: {{ $remainingAlerts->pluck('nama')->implode(', ') }}.
            </div>
        @endif

        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('staf.stok') }}" class="rounded-full bg-[#3F2616] px-6 py-2.5 text-sm font-semibold text-white">
                Kembali ke manajemen stok
            </a>
            <a href="{{ route('staf.stok.restock') }}" class="rounded-full border border-[#E8DECC] bg-white px-6 py-2.5 text-sm font-semibold text-[#3F2616]">
                Catat restock lainnya
            </a>
        </div>
    </div>
@endsection
