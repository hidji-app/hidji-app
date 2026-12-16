@extends('layouts.admin')

@section('title', 'Ubah Menu — ' . $menu->nama)

@section('content')
    @php
        $existingRows = $menu->menuBahans->map(fn ($mb) => [
            'jenis' => 'existing',
            'bahan_id' => $mb->bahan_id,
            'nama_bahan' => '',
            'kategori_bahan' => '',
            'satuan' => 'gram',
            'stok_fisik' => 0,
            'stok_minimum' => 0,
            'harga_beli' => '',
            'takaran' => $mb->takaran,
        ])->values()->toArray();

        $initialRows = old('bahans', ! empty($existingRows) ? $existingRows : [
            [
                'jenis' => $bahans->isNotEmpty() ? 'existing' : 'baru',
                'bahan_id' => $bahans->first()?->id ?? '',
                'nama_bahan' => '',
                'kategori_bahan' => '',
                'satuan' => '',
                'stok_fisik' => 0,
                'stok_minimum' => 0,
                'harga_beli' => '',
                'takaran' => 18,
            ],
        ]);
        $initialRows = array_map(fn ($row) => array_merge([
            'jenis' => 'existing',
            'bahan_id' => '',
            'nama_bahan' => '',
            'kategori_bahan' => '',
            'satuan' => 'gram',
            'stok_fisik' => 0,
            'stok_minimum' => 0,
            'harga_beli' => '',
            'takaran' => 10,
        ], $row), $initialRows);
    @endphp

    <div class="mx-auto max-w-3xl">
        <div class="mb-6">
            <a href="{{ route('admin.menu.index') }}" class="text-xs font-semibold text-[#6F4528] hover:underline">&larr; Kembali ke Kelola Menu</a>
            <h1 class="mt-2 text-2xl font-bold text-[#3F2616]">Ubah Menu: {{ $menu->nama }}</h1>
            <p class="mt-1 text-sm text-[#85766A]">Perbarui informasi menu, harga, foto, dan komposisi bahan.</p>
        </div>

        <form action="{{ route('admin.menu.update', $menu) }}" method="POST" enctype="multipart/form-data"
            x-data="{
                rows: @js(array_values($initialRows)),
                showBahanModal: false,
                activeBahanIndex: null,
                addRow() { this.rows.push({ jenis: @js($bahans->isNotEmpty() ? 'existing' : 'baru'), bahan_id: @js($bahans->first()?->id), nama_bahan: '', kategori_bahan: '', satuan: '', stok_fisik: '', stok_minimum: '', harga_beli: '', takaran: 10 }); },
                removeRow(idx) { if (this.rows.length > 1) this.rows.splice(idx, 1); },
                openBahanModal(idx) { this.activeBahanIndex = idx; this.showBahanModal = true; },
                saveBahan() {
                    if ([this.$refs.namaBahan, this.$refs.kategoriBahan, this.$refs.satuanBahan].every(field => field.reportValidity())) {
                        this.showBahanModal = false;
                    }
                }
            }"
            class="space-y-6 rounded-3xl border border-[#E8DECC] bg-white p-6 shadow-sm lg:p-8">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-4 rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 p-4">
                <x-ilustrasi-menu :kategori="$menu->kategori" :nama="$menu->nama" :fotoUrl="$menu->foto_url" size="sm" />
                <div>
                    <p class="text-sm font-bold text-[#3F2616]">Pratinjau Tampilan Menu</p>
                    <p class="text-xs text-[#85766A]">Estimasi porsi tersedia saat ini: <strong>{{ $menu->estimasi_porsi }} porsi</strong></p>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="nama" class="mb-1.5 block text-sm font-semibold text-[#3F2616]">Nama Menu</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama', $menu->nama) }}" required
                        class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/40 px-4 py-3 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">
                </div>

                <div>
                    <label for="kategori" class="mb-1.5 block text-sm font-semibold text-[#3F2616]">Kategori</label>
                    <select id="kategori" name="kategori" required
                        class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/40 px-4 py-3 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">
                        @foreach (['Kopi', 'Non-Kopi', 'Makanan'] as $kat)
                            <option value="{{ $kat }}" @selected(old('kategori', $menu->kategori) === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="harga" class="mb-1.5 block text-sm font-semibold text-[#3F2616]">Harga (IDR)</label>
                    <input id="harga" name="harga" type="number" min="1000" step="500" value="{{ old('harga', $menu->harga) }}" required
                        class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/40 px-4 py-3 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label for="deskripsi" class="mb-1.5 block text-sm font-semibold text-[#3F2616]">Deskripsi Singkat</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" required
                        class="w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/40 p-4 text-sm text-[#3F2616] focus:border-[#6F4528] focus:bg-white focus:outline-none">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label for="foto" class="mb-1.5 block text-sm font-semibold text-[#3F2616]">Ganti Foto Menu (Opsional, JPG/PNG)</label>
                    <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png"
                        class="block w-full rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/40 p-2.5 text-xs text-[#3F2616] file:mr-3 file:rounded-full file:border-0 file:bg-[#3F2616] file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                </div>
            </div>

            <div class="border-t border-[#E8DECC] pt-6">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-[#3F2616]">Komposisi Bahan per Porsi</h2>
                        <p class="text-xs text-[#85766A]">Perubahan takaran langsung memengaruhi kalkulasi ketersediaan porsi.</p>
                    </div>
                    <button type="button" @click="addRow()" class="rounded-full bg-[#E3EBDA] px-4 py-1.5 text-xs font-bold text-[#2E4A34] hover:bg-[#B4C9A8]/60">
                        + Tambah Bahan
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(row, index) in rows" :key="index">
                        <div class="flex flex-wrap items-center gap-3 rounded-2xl border border-[#E8DECC] bg-[#F8F2E7]/50 p-3">
                            <div class="w-full">
                                <label class="sr-only" :for="'jenis-' + index">Jenis bahan baku</label>
                                <select :id="'jenis-' + index" :name="'bahans[' + index + '][jenis]'" x-model="row.jenis" @change="if ($event.target.value === 'baru') openBahanModal(index)" required
                                    class="rounded-xl border border-[#E8DECC] bg-white px-3 py-2 text-sm text-[#3F2616]">
                                    <option value="existing">Pilih bahan yang sudah ada</option>
                                    <option value="baru">Buat bahan baku baru</option>
                                </select>
                            </div>
                            <template x-if="row.jenis === 'existing'">
                            <div class="flex-1 min-w-[200px]">
                                <select :name="'bahans[' + index + '][bahan_id]'" x-model="row.bahan_id"
                                    class="w-full rounded-xl border border-[#E8DECC] bg-white px-3 py-2 text-sm text-[#3F2616]">
                                    @foreach ($bahans as $bahan)
                                        <option value="{{ $bahan->id }}">{{ $bahan->nama }} ({{ $bahan->satuan }})</option>
                                    @endforeach
                                </select>
                            </div>
                            </template>
                            <template x-if="row.jenis === 'baru'">
                                <div class="flex w-full items-center justify-between gap-3 rounded-xl border border-[#B4C9A8] bg-[#E3EBDA]/60 px-4 py-3">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-[#3F2616]" x-text="row.nama_bahan || 'Lengkapi detail bahan baku'"></p>
                                        <p class="text-xs text-[#85766A]" x-text="row.kategori_bahan + ' · ' + row.satuan"></p>
                                    </div>
                                    <button type="button" @click="openBahanModal(index)" class="shrink-0 rounded-full border border-[#C9A98A] bg-white px-3 py-1.5 text-xs font-semibold text-[#3F2616]">
                                        Ubah detail
                                    </button>
                                    <input type="hidden" :name="'bahans[' + index + '][nama_bahan]'" x-model="row.nama_bahan">
                                    <input type="hidden" :name="'bahans[' + index + '][kategori_bahan]'" x-model="row.kategori_bahan">
                                    <input type="hidden" :name="'bahans[' + index + '][satuan]'" x-model="row.satuan">
                                    <input type="hidden" :name="'bahans[' + index + '][stok_fisik]'" x-model="row.stok_fisik">
                                    <input type="hidden" :name="'bahans[' + index + '][stok_minimum]'" x-model="row.stok_minimum">
                                    <input type="hidden" :name="'bahans[' + index + '][harga_beli]'" x-model="row.harga_beli">
                                </div>
                            </template>
                            <div class="w-36">
                                <input type="number" min="1" :name="'bahans[' + index + '][takaran]'" x-model.number="row.takaran" required
                                    class="w-full rounded-xl border border-[#E8DECC] bg-white px-3 py-2 text-sm text-[#3F2616]">
                            </div>
                            <button type="button" @click="removeRow(index)" x-show="rows.length > 1"
                                class="rounded-full px-3 py-1.5 text-xs font-semibold text-[#9A3A27] hover:bg-[#FBE0D6]">
                                Hapus
                            </button>
                        </div>
                    </template>
                </div>
                <x-admin.bahan-baku-modal />
            </div>

            <div class="flex items-center justify-between border-t border-[#E8DECC] pt-5">
                <label class="inline-flex items-center gap-2.5 text-sm font-medium text-[#3F2616]">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $menu->is_active)) class="h-4 w-4 rounded border-[#C9A98A] text-[#2E4A34]">
                    <span>Menu aktif di katalog</span>
                </label>

                <div class="flex gap-3">
                    <a href="{{ route('admin.menu.index') }}" class="rounded-full border border-[#E8DECC] px-6 py-2.5 text-sm font-semibold text-[#3F2616]">
                        Batal
                    </a>
                    <button type="submit" class="rounded-full bg-[#6F4528] px-7 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#5A371F]">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
