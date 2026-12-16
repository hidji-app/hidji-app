<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bahan;
use App\Models\Menu;
use App\Models\MenuBahan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $kategori = $request->string('kategori')->toString() ?: 'Semua';
        $search = trim($request->string('q')->toString());

        $query = Menu::query()->with('menuBahans.bahan')->orderBy('id');

        if ($kategori !== 'Semua' && in_array($kategori, ['Kopi', 'Non-Kopi', 'Makanan'], true)) {
            $query->where('kategori', $kategori);
        }

        if ($search !== '') {
            $query->where('nama', 'like', "%{$search}%");
        }

        $menus = $query->get();

        return view('admin.menu.index', [
            'menus' => $menus,
            'activeKategori' => $kategori,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $bahans = Bahan::query()->orderBy('nama')->get();

        return view('admin.menu.create', compact('bahans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateMenu($request);

        DB::transaction(function () use ($request, $data): void {
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('menu', 'public');
            }

            $menu = Menu::query()->create([
                'nama' => $data['nama'],
                'kategori' => $data['kategori'],
                'harga' => (int) $data['harga'],
                'deskripsi' => $data['deskripsi'],
                'foto' => $fotoPath,
                'is_active' => $request->boolean('is_active', true),
            ]);

            $this->syncRecipes($menu, $data['bahans'] ?? []);
        });

        return redirect()->route('admin.menu.index')->with('success', 'Menu baru berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        $menu->load('menuBahans.bahan');
        $bahans = Bahan::query()->orderBy('nama')->get();

        return view('admin.menu.edit', compact('menu', 'bahans'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $data = $this->validateMenu($request);

        DB::transaction(function () use ($request, $menu, $data): void {
            $fotoPath = $menu->foto;
            if ($request->hasFile('foto')) {
                if ($menu->foto && Storage::disk('public')->exists($menu->foto)) {
                    Storage::disk('public')->delete($menu->foto);
                }
                $fotoPath = $request->file('foto')->store('menu', 'public');
            }

            $menu->update([
                'nama' => $data['nama'],
                'kategori' => $data['kategori'],
                'harga' => (int) $data['harga'],
                'deskripsi' => $data['deskripsi'],
                'foto' => $fotoPath,
                'is_active' => $request->boolean('is_active'),
            ]);

            $this->syncRecipes($menu, $data['bahans'] ?? []);
        });

        return redirect()->route('admin.menu.index')->with('success', "Menu {$menu->nama} berhasil diperbarui.");
    }

    public function toggle(Menu $menu): RedirectResponse
    {
        $menu->update(['is_active' => ! $menu->is_active]);

        return back()->with('success', "Status menu {$menu->nama} diperbarui.");
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $nama = $menu->nama;
        if ($menu->foto && Storage::disk('public')->exists($menu->foto)) {
            Storage::disk('public')->delete($menu->foto);
        }
        $menu->delete();

        return redirect()->route('admin.menu.index')->with('success', "Menu {$nama} berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateMenu(Request $request): array
    {
        $bahans = $request->input('bahans');
        if (is_array($bahans)) {
            foreach ($bahans as $index => $row) {
                if (is_array($row) && ! isset($row['jenis']) && ! empty($row['bahan_id'])) {
                    $bahans[$index]['jenis'] = 'existing';
                }
            }
            $request->merge(['bahans' => $bahans]);
        }

        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:Kopi,Non-Kopi,Makanan'],
            'harga' => ['required', 'integer', 'min:1000', 'max:1000000'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:4096'],
            'bahans' => ['nullable', 'array'],
            'bahans.*.jenis' => ['required', 'in:existing,baru'],
            'bahans.*.bahan_id' => ['nullable', 'required_if:bahans.*.jenis,existing', 'integer', 'exists:bahans,id', 'distinct'],
            'bahans.*.nama_bahan' => ['nullable', 'required_if:bahans.*.jenis,baru', 'string', 'max:255', 'distinct:ignore_case'],
            'bahans.*.kategori_bahan' => ['nullable', 'required_if:bahans.*.jenis,baru', 'in:Kopi & Teh,Susu & Krimer,Sirup & Pemanis,Bubuk & Perisa,Makanan,Lainnya'],
            'bahans.*.satuan' => ['nullable', 'required_if:bahans.*.jenis,baru', 'string', 'max:20'],
            'bahans.*.stok_fisik' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'bahans.*.stok_minimum' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'bahans.*.harga_beli' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'bahans.*.takaran' => ['required_with:bahans', 'integer', 'min:1', 'max:100000'],
        ], [
            'nama.required' => 'Nama menu wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'harga.required' => 'Harga menu wajib diisi.',
            'deskripsi.required' => 'Deskripsi menu wajib diisi.',
            'bahans.*.bahan_id.required_if' => 'Pilih bahan baku yang sudah tersedia.',
            'bahans.*.nama_bahan.required_if' => 'Nama bahan baku baru wajib diisi.',
            'bahans.*.kategori_bahan.required_if' => 'Kategori bahan baku baru wajib dipilih.',
            'bahans.*.satuan.required_if' => 'Satuan bahan baku baru wajib diisi.',
        ]);
    }

    /**
     * @param  array<int, array{bahan_id: int|string, takaran: int|string}>  $recipes
     */
    private function syncRecipes(Menu $menu, array $recipes): void
    {
        $menu->menuBahans()->delete();

        $deduped = [];
        foreach ($recipes as $row) {
            $takaran = (int) ($row['takaran'] ?? 0);
            if (($row['jenis'] ?? null) === 'baru' && $takaran > 0) {
                $bahan = Bahan::query()->create([
                    'nama' => trim($row['nama_bahan']),
                    'kategori' => $row['kategori_bahan'],
                    'satuan' => trim($row['satuan']),
                    'stok_fisik' => (int) ($row['stok_fisik'] ?? 0),
                    'stok_minimum' => (int) ($row['stok_minimum'] ?? 0),
                    'harga_beli' => isset($row['harga_beli']) ? (int) $row['harga_beli'] : null,
                ]);
                $bahanId = $bahan->id;
            } else {
                $bahanId = (int) ($row['bahan_id'] ?? 0);
            }

            if ($bahanId > 0 && $takaran > 0) {
                $deduped[$bahanId] = $takaran;
            }
        }

        foreach ($deduped as $bahanId => $takaran) {
            MenuBahan::query()->create([
                'menu_id' => $menu->id,
                'bahan_id' => $bahanId,
                'takaran' => $takaran,
            ]);
        }
    }
}
