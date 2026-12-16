<template x-if="showBahanModal">
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#3F2616]/55 p-4 backdrop-blur-sm" @click.self="showBahanModal = false" @keydown.escape.window="showBahanModal = false">
        <section class="w-full max-w-2xl rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold text-[#3F2616]">Tambah Bahan Baku Baru</h3>
                    <p class="mt-1 text-xs text-[#85766A]">Masukkan informasi bahan baku yang ingin ditambahkan ke persediaan.</p>
                </div>
                <button type="button" @click="showBahanModal = false" aria-label="Tutup" class="text-xl leading-none text-[#85766A]">&times;</button>
            </div>

            <div class="mt-5 space-y-4">
                <div>
                    <label for="nama-bahan-baru" class="mb-1.5 block text-xs font-semibold text-[#3F2616]">Nama Bahan Baku *</label>
                    <input id="nama-bahan-baru" x-ref="namaBahan" type="text" x-model="rows[activeBahanIndex].nama_bahan" maxlength="255" required placeholder="Contoh: Susu Fresh Milk"
                        class="w-full rounded-full border border-[#D8D8D8] bg-white px-4 py-2.5 text-sm text-[#3F2616] focus:border-[#6F4528] focus:outline-none">
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="kategori-bahan-baru" class="mb-1.5 block text-xs font-semibold text-[#3F2616]">Kategori *</label>
                        <select id="kategori-bahan-baru" x-ref="kategoriBahan" x-model="rows[activeBahanIndex].kategori_bahan" required
                            class="w-full rounded-full border border-[#D8D8D8] bg-white px-4 py-2.5 text-sm text-[#85766A] focus:border-[#6F4528] focus:outline-none">
                            <option value="" disabled>Pilih kategori</option>
                            @foreach (['Kopi & Teh', 'Susu & Krimer', 'Sirup & Pemanis', 'Bubuk & Perisa', 'Makanan', 'Lainnya'] as $kategoriBahan)
                                <option value="{{ $kategoriBahan }}">{{ $kategoriBahan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="satuan-bahan-baru" class="mb-1.5 block text-xs font-semibold text-[#3F2616]">Satuan *</label>
                        <select id="satuan-bahan-baru" x-ref="satuanBahan" x-model="rows[activeBahanIndex].satuan" required
                            class="w-full rounded-full border border-[#D8D8D8] bg-white px-4 py-2.5 text-sm text-[#85766A] focus:border-[#6F4528] focus:outline-none">
                            <option value="" disabled>Pilih satuan</option>
                            @foreach (['gram', 'ml', 'pcs', 'kg', 'liter', 'botol', 'sachet', 'pack'] as $satuanBahan)
                                <option value="{{ $satuanBahan }}">{{ $satuanBahan }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label for="stok-awal-baru" class="mb-1.5 block text-xs font-semibold text-[#3F2616]">Stok Awal</label>
                    <input id="stok-awal-baru" type="number" min="0" max="10000000" x-model="rows[activeBahanIndex].stok_fisik" placeholder="Contoh: 5000"
                        class="w-full rounded-full border border-[#D8D8D8] bg-white px-4 py-2.5 text-sm text-[#3F2616] focus:border-[#6F4528] focus:outline-none">
                </div>
                <div>
                    <label for="stok-minimum-baru" class="mb-1.5 block text-xs font-semibold text-[#3F2616]">Stok Minimum</label>
                    <input id="stok-minimum-baru" type="number" min="0" max="10000000" x-model="rows[activeBahanIndex].stok_minimum" placeholder="Contoh: 500"
                        class="w-full rounded-full border border-[#D8D8D8] bg-white px-4 py-2.5 text-sm text-[#3F2616] focus:border-[#6F4528] focus:outline-none">
                </div>
                <div>
                    <label for="harga-beli-baru" class="mb-1.5 block text-xs font-semibold text-[#3F2616]">Harga Beli per Satuan</label>
                    <input id="harga-beli-baru" type="number" min="0" max="1000000000" x-model="rows[activeBahanIndex].harga_beli" placeholder="Contoh: 25000"
                        class="w-full rounded-full border border-[#D8D8D8] bg-white px-4 py-2.5 text-sm text-[#3F2616] focus:border-[#6F4528] focus:outline-none">
                </div>
            </div>

            <div class="mt-5 flex justify-end gap-2 border-t border-[#E8DECC] pt-4">
                <button type="button" @click="showBahanModal = false" class="rounded-full border border-[#D8D8D8] px-5 py-2 text-sm font-semibold text-[#6B6B6B]">Batal</button>
                <button type="button" @click="saveBahan()" class="rounded-full bg-[#151515] px-5 py-2 text-sm font-semibold text-white">+ Simpan Bahan</button>
            </div>
        </section>
    </div>
</template>
