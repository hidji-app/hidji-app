@extends('layouts.staff')

@section('title', 'Catat Stok Masuk — Staf Hidji')

@section('content')
    @php
        $unitMap = $bahans->mapWithKeys(fn ($b) => [$b->id => $b->satuan]);
        $initialBahanId = old('bahan_id', $selectedBahanId ?: ($bahans->first()?->id ?? ''));
    @endphp

    <div class="mx-auto max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('staf.stok') }}" class="text-xs font-semibold text-[#6F4528] hover:underline">&larr; Kembali ke Manajemen Stok</a>
            <h1 class="mt-2 text-2xl font-bold text-[#3F2616]">Catat Stok Masuk (Restock)</h1>
            <p class="mt-1 text-sm text-[#85766A]">Penambahan stok akan langsung memperbarui stok tersedia di katalog pelanggan.</p>
        </div>

        <form action="{{ route('staf.stok.restock.store') }}" method="POST"
            x-data="{
                units: @js($unitMap),
                bahanId: '{{ $initialBahanId }}',
                get currentUnit() { return this.units[this.bahanId] || 'unit'; }
            }"
            class="space-y-5 rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm lg:p-8">
            @csrf

            <div>
                <label for="bahan_id" class="mb-1.5 block text-sm font-semibold text-[#3F2616]">Pilih Bahan Baku</label>
                <select id="bahan_id" name="bahan_id" x-model="bahanId" required
                    class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 px-4 py-3 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">
                    @foreach ($bahans as $bahan)
                        <option value="{{ $bahan->id }}">
                            {{ $bahan->nama }} (Tersedia: {{ $bahan->stok_tersedia }} {{ $bahan->satuan }} — {{ ucfirst($bahan->status_stok) }})
                        </option>
                    @endforeach
                </select>
                @error('bahan_id')
                    <p class="mt-1 text-xs text-[#9A3A27]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jumlah" class="mb-1.5 block text-sm font-semibold text-[#3F2616]">
                    Jumlah Stok Masuk (<span x-text="currentUnit"></span>)
                </label>
                <div class="relative">
                    <input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah') }}" required
                        placeholder="Masukkan jumlah penambahan"
                        class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 px-4 py-3 pr-20 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">
                    <span class="absolute inset-y-0 right-4 flex items-center text-xs font-bold text-[#6F4528]" x-text="currentUnit"></span>
                </div>
                @error('jumlah')
                    <p class="mt-1 text-xs text-[#9A3A27]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="alasan" class="mb-1.5 block text-sm font-semibold text-[#3F2616]">Alasan / Keterangan</label>
                <input id="alasan" name="alasan" type="text" value="{{ old('alasan', 'Restock rutin supplier') }}" required
                    placeholder="Contoh: Pengiriman supplier pagi / Pembelian darurat"
                    class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 px-4 py-3 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">
                @error('alasan')
                    <p class="mt-1 text-xs text-[#9A3A27]">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-[#E8DECC] pt-5">
                <a href="{{ route('staf.stok') }}" class="rounded-full border border-[#E8DECC] bg-white px-6 py-2.5 text-sm font-semibold text-[#3F2616]">
                    Batal
                </a>
                <button type="submit" class="rounded-full bg-[#2E4A34] px-7 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#243B29]">
                    Simpan Stok Masuk
                </button>
            </div>
        </form>
    </div>
@endsection
