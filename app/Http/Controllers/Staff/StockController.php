<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Bahan;
use App\Models\Menu;
use App\Models\RiwayatStok;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class StockController extends Controller
{
    public function index(Request $request, StockService $stockService): View
    {
        $stockService->releaseExpiredOrders();

        $filter = $request->string('status')->toString() ?: 'semua';
        $allBahans = Bahan::query()->orderBy('nama')->get();

        $counts = [
            'aman' => $allBahans->filter(fn (Bahan $b) => $b->status_stok === 'aman')->count(),
            'menipis' => $allBahans->filter(fn (Bahan $b) => $b->status_stok === 'menipis')->count(),
            'habis' => $allBahans->filter(fn (Bahan $b) => $b->status_stok === 'habis')->count(),
        ];

        $bahans = match ($filter) {
            'aman', 'menipis', 'habis' => $allBahans->filter(fn (Bahan $b) => $b->status_stok === $filter)->values(),
            default => $allBahans,
        };

        return view('staff.stok', compact('bahans', 'counts', 'filter'));
    }

    public function composition(Request $request, StockService $stockService): View
    {
        $stockService->releaseExpiredOrders();

        $menus = Menu::query()->with('menuBahans.bahan')->orderBy('id')->get();
        $selectedId = $request->integer('menu_id') ?: ($menus->first()?->id ?? 0);
        $selectedMenu = $menus->firstWhere('id', $selectedId) ?? $menus->first();

        return view('staff.komposisi', compact('menus', 'selectedMenu'));
    }

    public function notifications(Request $request, StockService $stockService): View
    {
        $stockService->releaseExpiredOrders();

        $tab = $request->string('tab')->toString() ?: 'semua';
        $allAlerts = Bahan::query()
            ->with('menus')
            ->orderBy('nama')
            ->get()
            ->filter(fn (Bahan $b) => in_array($b->status_stok, ['menipis', 'habis'], true))
            ->values();

        $counts = [
            'semua' => $allAlerts->count(),
            'menipis' => $allAlerts->where('status_stok', 'menipis')->count(),
            'habis' => $allAlerts->where('status_stok', 'habis')->count(),
        ];

        $alerts = match ($tab) {
            'menipis', 'habis' => $allAlerts->where('status_stok', $tab)->values(),
            default => $allAlerts,
        };

        return view('staff.notifikasi', compact('alerts', 'counts', 'tab'));
    }

    public function restockForm(Request $request): View
    {
        $bahans = Bahan::query()->orderBy('nama')->get();
        $selectedBahanId = $request->integer('bahan_id');

        return view('staff.restock', compact('bahans', 'selectedBahanId'));
    }

    public function storeRestock(Request $request, StockService $stockService): RedirectResponse
    {
        $data = $request->validate([
            'bahan_id' => ['required', 'integer', 'exists:bahans,id'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'alasan' => ['required', 'string', 'max:255'],
        ], [
            'bahan_id.required' => 'Pilih bahan terlebih dahulu.',
            'jumlah.required' => 'Jumlah stok masuk wajib diisi.',
            'jumlah.min' => 'Jumlah stok masuk minimal 1.',
            'alasan.required' => 'Alasan atau keterangan restock wajib diisi.',
        ]);

        try {
            $riwayat = $stockService->recordRestock(
                (int) $data['bahan_id'],
                (int) $data['jumlah'],
                trim($data['alasan']),
                Auth::id(),
            );
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('staf.stok.restock.sukses', $riwayat->id)
            ->with('success', 'Stok masuk berhasil dicatat.');
    }

    public function restockSuccess(int $id): View
    {
        $riwayat = RiwayatStok::query()->with(['bahan', 'user'])->findOrFail($id);

        $remainingAlerts = Bahan::query()
            ->get()
            ->filter(fn (Bahan $b) => in_array($b->status_stok, ['menipis', 'habis'], true))
            ->values();

        return view('staff.restock-sukses', compact('riwayat', 'remainingAlerts'));
    }
}
