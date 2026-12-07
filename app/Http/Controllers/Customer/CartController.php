<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Pengaturan;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    private const SESSION_KEY = 'hidji_cart';

    public function index(StockService $stockService): View
    {
        $stockService->releaseExpiredOrders();

        $cart = session(self::SESSION_KEY, []);
        $items = $this->hydrateCartItems($cart);
        $totalHarga = collect($items)->sum('subtotal');
        $pengaturan = Pengaturan::current();

        return view('customer.keranjang', compact('items', 'totalHarga', 'pengaturan'));
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'menu_id' => ['required', 'integer', 'exists:menus,id'],
            'jumlah' => ['nullable', 'integer', 'min:1', 'max:50'],
            'catatan' => ['nullable', 'string', 'max:200'],
        ]);

        $menu = Menu::query()->with('menuBahans.bahan')->findOrFail($data['menu_id']);

        if (! $menu->is_tersedia) {
            return back()->with('error', "{$menu->nama} sedang habis dan tidak dapat ditambahkan.");
        }

        $cart = session(self::SESSION_KEY, []);
        $currentQty = (int) ($cart[$menu->id]['jumlah'] ?? 0);
        $addQty = (int) ($data['jumlah'] ?? 1);
        $newQty = min($menu->estimasi_porsi, $currentQty + $addQty);

        if ($newQty <= $currentQty) {
            return back()->with('error', "Jumlah maksimal yang tersedia untuk {$menu->nama} adalah {$menu->estimasi_porsi} porsi.");
        }

        $cart[$menu->id] = [
            'jumlah' => $newQty,
            'catatan' => $data['catatan'] ?? ($cart[$menu->id]['catatan'] ?? null),
        ];

        session([self::SESSION_KEY => $cart]);

        return back()->with('success', "{$menu->nama} ditambahkan ke keranjang.");
    }

    public function updateQty(Request $request, int $menuId): RedirectResponse
    {
        $cart = session(self::SESSION_KEY, []);

        if (! isset($cart[$menuId])) {
            return redirect()->route('cart.index');
        }

        $menu = Menu::query()->with('menuBahans.bahan')->find($menuId);
        if (! $menu || ! $menu->is_tersedia) {
            unset($cart[$menuId]);
            session([self::SESSION_KEY => $cart]);

            return redirect()->route('cart.index')->with('error', 'Menu tidak lagi tersedia dan dihapus dari keranjang.');
        }

        $currentQty = (int) $cart[$menuId]['jumlah'];
        $delta = $request->input('delta');
        $newQty = $delta !== null
            ? $currentQty + (int) $delta
            : (int) $request->input('jumlah', $currentQty);

        if ($newQty <= 0) {
            unset($cart[$menuId]);
            session([self::SESSION_KEY => $cart]);

            return redirect()->route('cart.index')->with('success', "{$menu->nama} dihapus dari keranjang.");
        }

        if ($newQty > $menu->estimasi_porsi) {
            $newQty = $menu->estimasi_porsi;
            $cart[$menuId]['jumlah'] = $newQty;
            session([self::SESSION_KEY => $cart]);

            return redirect()->route('cart.index')->with('error', "Stok tersedia untuk {$menu->nama} hanya cukup untuk {$menu->estimasi_porsi} porsi.");
        }

        $cart[$menuId]['jumlah'] = $newQty;
        session([self::SESSION_KEY => $cart]);

        return redirect()->route('cart.index');
    }

    public function remove(int $menuId): RedirectResponse
    {
        $cart = session(self::SESSION_KEY, []);
        unset($cart[$menuId]);
        session([self::SESSION_KEY => $cart]);

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }

    public function editItem(int $menuId): View|RedirectResponse
    {
        $cart = session(self::SESSION_KEY, []);
        if (! isset($cart[$menuId])) {
            return redirect()->route('cart.index')->with('error', 'Item tidak ditemukan di keranjang.');
        }

        $menu = Menu::query()->with('menuBahans.bahan')->findOrFail($menuId);
        $entry = $cart[$menuId];
        $allItems = $this->hydrateCartItems($cart);
        $totalHarga = collect($allItems)->sum('subtotal');

        return view('customer.keranjang-edit', [
            'menu' => $menu,
            'jumlah' => (int) $entry['jumlah'],
            'catatan' => (string) ($entry['catatan'] ?? ''),
            'allItems' => $allItems,
            'totalHarga' => $totalHarga,
        ]);
    }

    public function updateItem(Request $request, int $menuId): RedirectResponse
    {
        $cart = session(self::SESSION_KEY, []);
        if (! isset($cart[$menuId])) {
            return redirect()->route('cart.index')->with('error', 'Item tidak ditemukan di keranjang.');
        }

        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:99'],
            'catatan' => ['nullable', 'string', 'max:200'],
        ], [
            'catatan.max' => 'Catatan maksimal 200 karakter.',
        ]);

        $menu = Menu::query()->with('menuBahans.bahan')->findOrFail($menuId);
        $qty = min((int) $data['jumlah'], max(1, $menu->estimasi_porsi));

        $cart[$menuId] = [
            'jumlah' => $qty,
            'catatan' => isset($data['catatan']) && trim($data['catatan']) !== '' ? trim($data['catatan']) : null,
        ];

        session([self::SESSION_KEY => $cart]);

        return redirect()->route('cart.index')->with('success', "Pesanan {$menu->nama} berhasil diperbarui.");
    }

    /**
     * @param  array<int|string, array{jumlah: int, catatan?: ?string}>  $cart
     * @return array<int, array{menu: Menu, jumlah: int, catatan: ?string, subtotal: int}>
     */
    private function hydrateCartItems(array $cart): array
    {
        if (empty($cart)) {
            return [];
        }

        $menus = Menu::query()
            ->with('menuBahans.bahan')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = [];
        foreach ($cart as $menuId => $entry) {
            $menu = $menus->get((int) $menuId);
            if (! $menu) {
                continue;
            }
            $jumlah = max(1, (int) ($entry['jumlah'] ?? 1));
            $items[] = [
                'menu' => $menu,
                'jumlah' => $jumlah,
                'catatan' => $entry['catatan'] ?? null,
                'subtotal' => $menu->harga * $jumlah,
            ];
        }

        return $items;
    }
}
