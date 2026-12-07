<?php

namespace App\Services;

use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderService
{
    public function __construct(
        private readonly StockService $stockService,
    ) {}

    public function generateOrderCode(?Carbon $date = null): string
    {
        $targetDate = $date ?? now();
        $prefix = 'HJD-'.$targetDate->format('Ymd').'-';

        $latest = Pesanan::query()
            ->where('kode_pesanan', 'like', $prefix.'%')
            ->orderByDesc('kode_pesanan')
            ->value('kode_pesanan');

        $nextNumber = 1;
        if ($latest && preg_match('/-(\d+)$/', $latest, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        do {
            $code = $prefix.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            $exists = Pesanan::query()->where('kode_pesanan', $code)->exists();
            $nextNumber++;
        } while ($exists);

        return $code;
    }

    /**
     * Build dynamic pickup slots with remaining capacity.
     *
     * @return array<int, array{slot: string, terpakai: int, sisa: int, penuh: bool}>
     */
    public function getAvailableSlots(string $tanggal): array
    {
        $this->stockService->releaseExpiredOrders();
        $pengaturan = Pengaturan::current();

        $slotNames = $this->generateSlotTimes($pengaturan);

        $counts = Pesanan::query()
            ->whereDate('tanggal_ambil', $tanggal)
            ->whereIn('status', Pesanan::ACTIVE_SLOT_STATUSES)
            ->selectRaw('slot_waktu, COUNT(*) as total')
            ->groupBy('slot_waktu')
            ->pluck('total', 'slot_waktu');

        $slots = [];
        foreach ($slotNames as $slot) {
            $terpakai = (int) ($counts[$slot] ?? 0);
            $sisa = max(0, $pengaturan->kapasitas_slot - $terpakai);
            $slots[] = [
                'slot' => $slot,
                'terpakai' => $terpakai,
                'sisa' => $sisa,
                'penuh' => $sisa === 0,
            ];
        }

        return $slots;
    }

    /**
     * Create a new order, validate slot capacity, and hold raw materials.
     *
     * @param  array<int|string, array{jumlah: int, catatan?: ?string}>  $cart
     */
    public function createOrder(
        User $user,
        array $cart,
        string $tanggalAmbil,
        string $slotWaktu,
        ?string $catatanPesanan = null,
    ): Pesanan {
        if (empty($cart)) {
            throw new RuntimeException('Keranjang belanja masih kosong.');
        }

        return DB::transaction(function () use ($user, $cart, $tanggalAmbil, $slotWaktu, $catatanPesanan): Pesanan {
            $this->stockService->releaseExpiredOrders();
            $pengaturan = Pengaturan::current();

            $validSlots = $this->generateSlotTimes($pengaturan);
            if (! in_array($slotWaktu, $validSlots, true)) {
                throw new RuntimeException('Slot waktu pengambilan tidak valid.');
            }

            $slotOrdersCount = Pesanan::query()
                ->whereDate('tanggal_ambil', $tanggalAmbil)
                ->where('slot_waktu', $slotWaktu)
                ->whereIn('status', Pesanan::ACTIVE_SLOT_STATUSES)
                ->lockForUpdate()
                ->count();

            if ($slotOrdersCount >= $pengaturan->kapasitas_slot) {
                throw new RuntimeException("Slot waktu {$slotWaktu} sudah penuh. Silakan pilih slot lainnya.");
            }

            $menuIds = array_map('intval', array_keys($cart));
            $menus = Menu::query()
                ->whereIn('id', $menuIds)
                ->with('menuBahans')
                ->get()
                ->keyBy('id');

            $itemsForHold = [];
            $detailPayloads = [];
            $totalHarga = 0;

            foreach ($cart as $menuId => $entry) {
                $menu = $menus->get((int) $menuId);
                $jumlah = max(1, (int) ($entry['jumlah'] ?? 1));

                if (! $menu || ! $menu->is_active) {
                    throw new RuntimeException('Salah satu menu di keranjang sudah tidak tersedia.');
                }

                $subtotal = $menu->harga * $jumlah;
                $totalHarga += $subtotal;

                $itemsForHold[] = [
                    'menu' => $menu,
                    'jumlah' => $jumlah,
                ];

                $detailPayloads[] = [
                    'menu_id' => $menu->id,
                    'nama_menu_snapshot' => $menu->nama,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $menu->harga,
                    'subtotal' => $subtotal,
                    'catatan_item' => isset($entry['catatan']) ? mb_substr(trim((string) $entry['catatan']), 0, 200) : null,
                ];
            }

            $this->stockService->holdStockForItems($itemsForHold);

            $pesanan = Pesanan::query()->create([
                'kode_pesanan' => $this->generateOrderCode(),
                'user_id' => $user->id,
                'tanggal_ambil' => $tanggalAmbil,
                'slot_waktu' => $slotWaktu,
                'catatan_pesanan' => $catatanPesanan ? trim($catatanPesanan) : null,
                'total_harga' => $totalHarga,
                'status' => Pesanan::STATUS_MENUNGGU_BAYAR,
                'expired_at' => now()->addMinutes($pengaturan->batas_bayar_menit),
            ]);

            foreach ($detailPayloads as $payload) {
                DetailPesanan::query()->create([
                    'pesanan_id' => $pesanan->id,
                    ...$payload,
                ]);
            }

            return $pesanan->load('details');
        });
    }

    /**
     * Confirm QR payment and deduct physical/held stock.
     */
    public function confirmPayment(Pesanan $pesanan, ?string $buktiBayarPath = null, ?int $actorId = null): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $buktiBayarPath, $actorId): Pesanan {
            $locked = Pesanan::query()
                ->whereKey($pesanan->id)
                ->lockForUpdate()
                ->with('details.menu.menuBahans')
                ->firstOrFail();

            if ($locked->status !== Pesanan::STATUS_MENUNGGU_BAYAR) {
                if (in_array($locked->status, [
                    Pesanan::STATUS_DIBAYAR,
                    Pesanan::STATUS_DIPROSES,
                    Pesanan::STATUS_SIAP_AMBIL,
                    Pesanan::STATUS_SELESAI,
                ], true)) {
                    return $locked;
                }

                throw new RuntimeException('Pesanan ini sudah dibatalkan dan tidak dapat dibayar.');
            }

            if ($locked->expired_at && $locked->expired_at->isPast()) {
                $this->stockService->releaseHeldStockForOrder($locked);
                $locked->update(['status' => Pesanan::STATUS_DIBATALKAN]);
                throw new RuntimeException('Batas waktu pembayaran telah habis. Pesanan otomatis dibatalkan.');
            }

            $locked->update([
                'status' => Pesanan::STATUS_DIBAYAR,
                'paid_at' => now(),
                'bukti_bayar' => $buktiBayarPath ?? $locked->bukti_bayar,
            ]);

            $this->stockService->deductHeldStockForOrder($locked, $actorId);

            return $locked->fresh(['details']);
        });
    }

    /**
     * Transition an order through staff queue statuses.
     */
    public function transitionStatus(Pesanan $pesanan, string $targetStatus, User $staff): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $targetStatus, $staff): Pesanan {
            $locked = Pesanan::query()->whereKey($pesanan->id)->lockForUpdate()->firstOrFail();

            $allowed = match ($locked->status) {
                Pesanan::STATUS_DIBAYAR => Pesanan::STATUS_DIPROSES,
                Pesanan::STATUS_DIPROSES => Pesanan::STATUS_SIAP_AMBIL,
                Pesanan::STATUS_SIAP_AMBIL => Pesanan::STATUS_SELESAI,
                default => null,
            };

            if ($allowed !== $targetStatus) {
                throw new RuntimeException("Perpindahan status dari {$locked->status} ke {$targetStatus} tidak valid.");
            }

            $updates = [
                'status' => $targetStatus,
                'petugas_id' => $locked->petugas_id ?? $staff->id,
            ];

            if ($targetStatus === Pesanan::STATUS_DIPROSES) {
                $updates['diproses_at'] = now();
                $updates['petugas_id'] = $staff->id;
            } elseif ($targetStatus === Pesanan::STATUS_SIAP_AMBIL) {
                $updates['siap_at'] = now();
            } elseif ($targetStatus === Pesanan::STATUS_SELESAI) {
                $updates['selesai_at'] = now();
            }

            $locked->update($updates);

            return $locked->fresh(['details', 'user', 'petugas']);
        });
    }

    /**
     * @return array<int, string>
     */
    private function generateSlotTimes(Pengaturan $pengaturan): array
    {
        $start = Carbon::createFromFormat('H:i', $pengaturan->jam_buka);
        $end = Carbon::createFromFormat('H:i', $pengaturan->jam_tutup);
        $step = max(5, $pengaturan->durasi_slot);

        $slots = [];
        $cursor = $start->copy();

        while ($cursor->lt($end)) {
            $slots[] = $cursor->format('H:i');
            $cursor->addMinutes($step);
        }

        return $slots;
    }
}
