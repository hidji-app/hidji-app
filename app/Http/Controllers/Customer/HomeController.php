<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Pengaturan;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(StockService $stockService): View
    {
        $stockService->releaseExpiredOrders();

        $favoriteMenus = Menu::query()
            ->with('menuBahans.bahan')
            ->where('is_active', true)
            ->orderBy('id')
            ->take(4)
            ->get();

        $pengaturan = Pengaturan::current();

        return view('customer.landing', compact('favoriteMenus', 'pengaturan'));
    }

    public function menu(Request $request, StockService $stockService): View
    {
        $stockService->releaseExpiredOrders();

        $kategori = $request->string('kategori')->toString() ?: 'Semua';
        $search = trim($request->string('q')->toString());

        $query = Menu::query()
            ->with('menuBahans.bahan')
            ->where('is_active', true)
            ->orderBy('id');

        if ($kategori !== 'Semua' && in_array($kategori, ['Kopi', 'Non-Kopi', 'Makanan'], true)) {
            $query->where('kategori', $kategori);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $menus = $query->get();

        return view('customer.menu', [
            'menus' => $menus,
            'activeKategori' => $kategori,
            'search' => $search,
        ]);
    }
}
