<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Services\OrderService;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    public function checkout(OrderService $orderService): View|RedirectResponse
    {
        $cart = session('hidji_cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $menus = Menu::query()
            ->with('menuBahans.bahan')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = [];
        $totalHarga = 0;
        foreach ($cart as $menuId => $entry) {
            $menu = $menus->get((int) $menuId);
            if (! $menu) {
                continue;
            }
            $jumlah = max(1, (int) ($entry['jumlah'] ?? 1));
            $subtotal = $menu->harga * $jumlah;
            $totalHarga += $subtotal;
            $items[] = [
                'menu' => $menu,
                'jumlah' => $jumlah,
                'catatan' => $entry['catatan'] ?? null,
                'subtotal' => $subtotal,
            ];
        }

        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Menu di keranjang tidak tersedia.');
        }

        $tanggalAmbil = now()->toDateString();
        $slots = $orderService->getAvailableSlots($tanggalAmbil);
        $pengaturan = Pengaturan::current();

        return view('customer.checkout', compact('items', 'totalHarga', 'tanggalAmbil', 'slots', 'pengaturan'));
    }

    public function store(Request $request, OrderService $orderService): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_ambil' => ['required', 'date'],
            'slot_waktu' => ['required', 'string', 'max:10'],
            'catatan_pesanan' => ['nullable', 'string', 'max:500'],
        ], [
            'slot_waktu.required' => 'Pilih slot waktu pengambilan terlebih dahulu.',
        ]);

        $cart = session('hidji_cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        try {
            $pesanan = $orderService->createOrder(
                Auth::user(),
                $cart,
                $data['tanggal_ambil'],
                $data['slot_waktu'],
                $data['catatan_pesanan'] ?? null,
            );
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        session()->forget('hidji_cart');

        return redirect()
            ->route('pembayaran.show', $pesanan->kode_pesanan)
            ->with('success', "Pesanan {$pesanan->kode_pesanan} dibuat. Selesaikan pembayaran QR sebelum waktu habis.");
    }

    public function payment(string $kode, StockService $stockService): View|RedirectResponse
    {
        $stockService->releaseExpiredOrders();

        $pesanan = $this->findAuthorizedOrder($kode);

        if (in_array($pesanan->status, [
            Pesanan::STATUS_DIBAYAR,
            Pesanan::STATUS_DIPROSES,
            Pesanan::STATUS_SIAP_AMBIL,
            Pesanan::STATUS_SELESAI,
        ], true)) {
            return redirect()->route('pembayaran.konfirmasi', $pesanan->kode_pesanan);
        }

        return view('customer.pembayaran', compact('pesanan'));
    }

    public function confirmPayment(string $kode, OrderService $orderService): RedirectResponse
    {
        $pesanan = $this->findAuthorizedOrder($kode);

        try {
            $orderService->confirmPayment($pesanan, null, Auth::id());
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('pembayaran.konfirmasi', $pesanan->kode_pesanan)
            ->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    public function confirmation(string $kode): View
    {
        $pesanan = $this->findAuthorizedOrder($kode);

        return view('customer.konfirmasi', compact('pesanan'));
    }

    public function status(string $kode, StockService $stockService): View
    {
        $stockService->releaseExpiredOrders();

        $pesanan = $this->findAuthorizedOrder($kode);
        $pesanan->loadMissing(['details', 'petugas']);

        return view('customer.pesanan-status', compact('pesanan'));
    }

    public function reorder(string $kode): RedirectResponse
    {
        $pesanan = $this->findAuthorizedOrder($kode);
        $pesanan->load('details.menu.menuBahans.bahan');

        $cart = session('hidji_cart', []);
        $added = 0;

        foreach ($pesanan->details as $detail) {
            $menu = $detail->menu;
            if (! $menu || ! $menu->is_tersedia) {
                continue;
            }
            $existing = (int) ($cart[$menu->id]['jumlah'] ?? 0);
            $qty = min($menu->estimasi_porsi, $existing + $detail->jumlah);
            if ($qty > 0) {
                $cart[$menu->id] = [
                    'jumlah' => $qty,
                    'catatan' => $detail->catatan_item,
                ];
                $added++;
            }
        }

        session(['hidji_cart' => $cart]);

        if ($added === 0) {
            return redirect()->route('menu.index')->with('error', 'Menu pada pesanan sebelumnya sedang habis.');
        }

        return redirect()->route('cart.index')->with('success', 'Menu dari pesanan sebelumnya telah dimasukkan ke keranjang.');
    }

    public function history(Request $request, StockService $stockService): View
    {
        $stockService->releaseExpiredOrders();

        $filter = $request->string('status')->toString() ?: 'semua';
        $tanggal = $request->string('tanggal')->toString();

        $query = Pesanan::query()
            ->where('user_id', Auth::id())
            ->with('details')
            ->orderByDesc('created_at');

        if ($filter === 'selesai') {
            $query->where('status', Pesanan::STATUS_SELESAI);
        } elseif ($filter === 'dibatalkan') {
            $query->where('status', Pesanan::STATUS_DIBATALKAN);
        } elseif ($filter === 'aktif') {
            $query->whereIn('status', Pesanan::ACTIVE_SLOT_STATUSES);
        }

        if ($tanggal !== '') {
            $query->whereDate('tanggal_ambil', $tanggal);
        }

        $pesanans = $query->get();

        return view('customer.riwayat', compact('pesanans', 'filter', 'tanggal'));
    }

    private function findAuthorizedOrder(string $kode): Pesanan
    {
        $pesanan = Pesanan::query()
            ->where('kode_pesanan', $kode)
            ->with(['details.menu', 'user', 'petugas'])
            ->firstOrFail();

        $user = Auth::user();
        if ($pesanan->user_id !== $user->id && ! in_array($user->role, ['staf', 'admin'], true)) {
            abort(403, 'Anda tidak berhak melihat pesanan ini.');
        }

        return $pesanan;
    }
}
