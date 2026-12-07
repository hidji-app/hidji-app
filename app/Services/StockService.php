<?php

namespace App\Services;

use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\RiwayatStok;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StockService
{
    /**
     * Cancel expired unpaid orders and release their held stock.
     */
    public function releaseExpiredOrders(): int
    {
        return DB::transaction(function (): int {
            $expiredOrders = Pesanan::query()
                ->where('status', Pesanan::STATUS_MENUNGGU_BAYAR)
                ->whereNotNull('expired_at')
                ->where('expired_at', '<', now())
                ->lockForUpdate()
                ->with('details.menu.menuBahans')
                ->get();

            $released = 0;

            foreach ($expiredOrders as $pesanan) {
                $this->releaseHeldStockForOrder($pesanan);
                $pesanan->update(['status' => Pesanan::STATUS_DIBATALKAN]);
                $released++;
            }

            return $released;
        });
    }

    /**
     * Reserve ingredient quantities in stok_ditahan for validated cart items.
     *
     * @param  array<int, array{menu: Menu, jumlah: int}>  $items
     */
    public function holdStockForItems(array $items): void
    {
        $required = $this->aggregateRequiredIngredients($items);

        if (empty($required)) {
            return;
        }

        ksort($required);
        $bahans = Bahan::query()
            ->whereIn('id', array_keys($required))
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($required as $bahanId => $neededQty) {
            $bahan = $bahans->get($bahanId);
            if (! $bahan) {
                throw new RuntimeException('Bahan baku tidak ditemukan.');
            }

            if ($bahan->stok_tersedia < $neededQty) {
                throw new RuntimeException(
                    "Stok {$bahan->nama} tidak mencukupi (tersedia {$bahan->stok_tersedia} {$bahan->satuan}, dibutuhkan {$neededQty} {$bahan->satuan})."
                );
            }
        }

        foreach ($required as $bahanId => $neededQty) {
            $bahan = $bahans->get($bahanId);
            $bahan->increment('stok_ditahan', $neededQty);
        }
    }

    /**
     * Release held stock for an order without deducting physical stock.
     */
    public function releaseHeldStockForOrder(Pesanan $pesanan): void
    {
        $required = $this->aggregateOrderIngredients($pesanan);

        if (empty($required)) {
            return;
        }

        ksort($required);
        $bahans = Bahan::query()
            ->whereIn('id', array_keys($required))
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($required as $bahanId => $qty) {
            $bahan = $bahans->get($bahanId);
            if (! $bahan) {
                continue;
            }
            $bahan->stok_ditahan = max(0, $bahan->stok_ditahan - $qty);
            $bahan->save();
        }
    }

    /**
     * Deduct held and physical stock upon payment confirmation, and write riwayat_stoks logs.
     */
    public function deductHeldStockForOrder(Pesanan $pesanan, ?int $userId = null): void
    {
        $required = $this->aggregateOrderIngredients($pesanan);

        if (empty($required)) {
            return;
        }

        ksort($required);
        $bahans = Bahan::query()
            ->whereIn('id', array_keys($required))
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($required as $bahanId => $qty) {
            $bahan = $bahans->get($bahanId);
            if (! $bahan) {
                continue;
            }

            $sebelum = $bahan->stok_fisik;
            $bahan->stok_ditahan = max(0, $bahan->stok_ditahan - $qty);
            $bahan->stok_fisik = max(0, $bahan->stok_fisik - $qty);
            $bahan->save();

            RiwayatStok::query()->create([
                'bahan_id' => $bahan->id,
                'jenis' => 'keluar',
                'jumlah' => $qty,
                'stok_sebelum' => $sebelum,
                'stok_sesudah' => $bahan->stok_fisik,
                'alasan' => "Pesanan {$pesanan->kode_pesanan}",
                'user_id' => $userId ?? $pesanan->user_id,
            ]);
        }
    }

    /**
     * Record incoming stock (restock) and log history.
     */
    public function recordRestock(int $bahanId, int $jumlah, string $alasan, int $userId): RiwayatStok
    {
        if ($jumlah <= 0) {
            throw new RuntimeException('Jumlah stok masuk harus lebih dari 0.');
        }

        return DB::transaction(function () use ($bahanId, $jumlah, $alasan, $userId): RiwayatStok {
            $bahan = Bahan::query()->whereKey($bahanId)->lockForUpdate()->firstOrFail();
            $sebelum = $bahan->stok_fisik;
            $sesudah = $sebelum + $jumlah;

            $bahan->stok_fisik = $sesudah;
            $bahan->save();

            return RiwayatStok::query()->create([
                'bahan_id' => $bahan->id,
                'jenis' => 'masuk',
                'jumlah' => $jumlah,
                'stok_sebelum' => $sebelum,
                'stok_sesudah' => $sesudah,
                'alasan' => $alasan,
                'user_id' => $userId,
            ]);
        });
    }

    /**
     * @param  array<int, array{menu: Menu, jumlah: int}>  $items
     * @return array<int, int>
     */
    private function aggregateRequiredIngredients(array $items): array
    {
        $totals = [];

        foreach ($items as $item) {
            $menu = $item['menu'];
            $jumlah = (int) $item['jumlah'];
            $recipes = $menu->relationLoaded('menuBahans')
                ? $menu->menuBahans
                : $menu->menuBahans()->get();

            foreach ($recipes as $recipe) {
                $bahanId = (int) $recipe->bahan_id;
                $totals[$bahanId] = ($totals[$bahanId] ?? 0) + ($recipe->takaran * $jumlah);
            }
        }

        return $totals;
    }

    /**
     * @return array<int, int>
     */
    private function aggregateOrderIngredients(Pesanan $pesanan): array
    {
        $details = $pesanan->relationLoaded('details')
            ? $pesanan->details
            : $pesanan->details()->with('menu.menuBahans')->get();

        $items = [];
        foreach ($details as $detail) {
            if (! $detail->menu) {
                continue;
            }
            $items[] = [
                'menu' => $detail->menu,
                'jumlah' => $detail->jumlah,
            ];
        }

        return $this->aggregateRequiredIngredients($items);
    }
}
