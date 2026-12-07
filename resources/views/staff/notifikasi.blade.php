@extends('layouts.staff')

@section('title', 'Notifikasi Stok — Staf Hidji')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#3F2616]">Notifikasi Stok</h1>
            <p class="mt-1 text-sm text-[#85766A]">Bahan baku yang mencapai batas minimum atau habis dan menu terdampak.</p>
        </div>
        <a href="{{ route('staf.stok.restock') }}" class="rounded-full bg-[#2E4A34] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#243B29]">
            + Catat Stok Masuk
        </a>
    </div>

    <div class="mb-6 flex flex-wrap gap-2">
        <a href="{{ route('staf.notifikasi', ['tab' => 'semua']) }}"
            class="rounded-full px-5 py-2 text-sm font-semibold {{ $tab === 'semua' ? 'bg-[#3F2616] text-white' : 'border border-[#E8DECC] bg-white text-[#3F2616]' }}">
            Perlu tindakan ({{ $counts['semua'] }})
        </a>
        <a href="{{ route('staf.notifikasi', ['tab' => 'menipis']) }}"
            class="rounded-full px-5 py-2 text-sm font-semibold {{ $tab === 'menipis' ? 'bg-[#916000] text-white' : 'border border-[#E8DECC] bg-white text-[#3F2616]' }}">
            Menipis ({{ $counts['menipis'] }})
        </a>
        <a href="{{ route('staf.notifikasi', ['tab' => 'habis']) }}"
            class="rounded-full px-5 py-2 text-sm font-semibold {{ $tab === 'habis' ? 'bg-[#9A3A27] text-white' : 'border border-[#E8DECC] bg-white text-[#3F2616]' }}">
            Habis ({{ $counts['habis'] }})
        </a>
    </div>

    <div class="space-y-4">
        @forelse ($alerts as $bahan)
            @php $isHabis = $bahan->status_stok === 'habis'; @endphp
            <div class="flex flex-col justify-between gap-4 rounded-3xl border p-6 shadow-sm sm:flex-row sm:items-center {{ $isHabis ? 'border-[#FBE0D6] bg-white' : 'border-[#FAEDCD] bg-white' }}">
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="rounded-full px-3 py-0.5 text-xs font-bold {{ $isHabis ? 'bg-[#FBE0D6] text-[#9A3A27]' : 'bg-[#FAEDCD] text-[#916000]' }}">
                            {{ $isHabis ? 'Stok Habis' : 'Stok Menipis' }}
                        </span>
                        <h2 class="text-lg font-bold text-[#3F2616]">{{ $bahan->nama }}</h2>
                    </div>

                    <p class="text-sm text-[#85766A]">
                        Stok tersedia saat ini: <strong class="text-[#3F2616]">{{ $bahan->stok_tersedia }} {{ $bahan->satuan }}</strong>
                        (batas minimum: {{ $bahan->stok_minimum }} {{ $bahan->satuan }}).
                    </p>

                    @if ($bahan->menus->isNotEmpty())
                        <p class="text-xs text-[#85766A]">
                            Menu terdampak:
                            <span class="font-semibold text-[#3F2616]">{{ $bahan->menus->pluck('nama')->implode(', ') }}</span>
                        </p>
                    @endif
                </div>

                <a href="{{ route('staf.stok.restock', ['bahan_id' => $bahan->id]) }}"
                    class="shrink-0 rounded-full bg-[#6F4528] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#5A371F]">
                    Catat Restock
                </a>
            </div>
        @empty
            <div class="rounded-3xl border border-[#B4C9A8] bg-[#E3EBDA] p-10 text-center text-[#2E4A34]">
                <p class="text-base font-bold">Semua stok bahan baku dalam kondisi aman</p>
                <p class="mt-1 text-sm">Tidak ada bahan yang berada di bawah batas minimum saat ini.</p>
            </div>
        @endforelse
    </div>
@endsection
