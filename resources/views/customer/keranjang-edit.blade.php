@extends('layouts.customer')

@section('title', 'Edit Pesanan Menu — Hidji')

@section('content')
    <div class="mx-auto max-w-[1440px] px-6 py-10 lg:px-20">
        <x-order-stepper :active="1" />
        <x-flash-toast />

        <div class="grid gap-8 lg:grid-cols-12" x-data="{ qty: {{ $jumlah }}, note: @js($catatan), harga: {{ $menu->harga }}, maxQty: {{ max(1, $menu->estimasi_porsi) }} }">
            <div class="lg:col-span-8">
                <form action="{{ route('cart.updateItem', $menu->id) }}" method="POST" class="rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm lg:p-8">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-wrap items-center gap-4 border-b border-[#E8DECC] pb-6">
                        <x-ilustrasi-menu :kategori="$menu->kategori" :nama="$menu->nama" :fotoUrl="$menu->foto_url" size="sm" />
                        <div>
                            <span class="rounded-full bg-[#E3EBDA] px-3 py-0.5 text-xs font-semibold text-[#2E4A34]">{{ $menu->kategori }}</span>
                            <h1 class="mt-1 text-2xl font-bold text-[#3F2616]">{{ $menu->nama }}</h1>
                            <p class="text-sm font-semibold text-[#6F4528]">Rp {{ number_format($menu->harga, 0, ',', '.') }} / porsi</p>
                        </div>
                    </div>

                    <div class="mt-6 space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-[#3F2616]">Jumlah Porsi</label>
                            <div class="mt-2 inline-flex items-center gap-3 rounded-full border border-[#E8DECC] bg-[#F8F2E7] p-1.5">
                                <button type="button" @click="if(qty > 1) qty--"
                                    class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-base font-bold text-[#3F2616] shadow-sm hover:bg-[#E8DECC]">&minus;</button>
                                <input type="number" name="jumlah" x-model.number="qty" min="1" :max="maxQty"
                                    class="w-14 bg-transparent text-center text-base font-bold text-[#3F2616] focus:outline-none">
                                <button type="button" @click="if(qty < maxQty) qty++"
                                    class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-base font-bold text-[#3F2616] shadow-sm hover:bg-[#E8DECC]">+</button>
                            </div>
                            <p class="mt-1.5 text-xs text-[#85766A]">Maksimal tersedia saat ini: {{ $menu->estimasi_porsi }} porsi.</p>
                        </div>

                        <div>
                            <div class="flex items-center justify-between">
                                <label for="catatan" class="block text-sm font-semibold text-[#3F2616]">Catatan untuk menu ini (opsional)</label>
                                <span class="text-xs font-medium text-[#85766A]" x-text="note.length + '/200 karakter'"></span>
                            </div>
                            <textarea id="catatan" name="catatan" rows="3" maxlength="200" x-model="note"
                                placeholder="Contoh: Kurangi gula, sedikit es, atau ekstra panas..."
                                class="mt-2 w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/40 p-4 text-sm text-[#3F2616] placeholder-[#85766A] focus:border-[#6F4528] focus:bg-white focus:outline-none"></textarea>
                            @error('catatan')
                                <p class="mt-1 text-xs text-[#9A3A27]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="rounded-2xl border border-[#B4C9A8] bg-[#E3EBDA]/60 p-4 text-xs text-[#2E4A34]">
                            <strong>Catatan Terisolasi:</strong> Hanya menu <strong>{{ $menu->nama }}</strong> yang diperbarui. Item lain di keranjang Anda tetap tersimpan seperti semula.
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-[#E8DECC] pt-6">
                        <a href="{{ route('cart.index') }}" class="rounded-full border border-[#E8DECC] bg-white px-6 py-2.5 text-sm font-semibold text-[#3F2616] hover:border-[#6F4528]">
                            Batal
                        </a>
                        <button type="submit" class="rounded-full bg-[#6F4528] px-7 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#5A371F]">
                            Simpan perubahan
                        </button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-4">
                <div class="rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-[#3F2616]">Pratinjau Item</h2>
                    <div class="mt-4 space-y-3 border-b border-[#E8DECC] pb-4 text-sm">
                        <div class="flex justify-between">
                            <span class="text-[#85766A]">Menu</span>
                            <span class="font-semibold text-[#3F2616]">{{ $menu->nama }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#85766A]">Jumlah</span>
                            <span class="font-semibold text-[#3F2616]" x-text="qty + ' porsi'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#85766A]">Subtotal item</span>
                            <span class="font-bold text-[#6F4528]" x-text="'Rp ' + (qty * harga).toLocaleString('id-ID')"></span>
                        </div>
                    </div>
                    <p class="mt-4 text-xs text-[#85766A]">Total keranjang saat ini (sebelum perubahan): Rp {{ number_format($totalHarga, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
