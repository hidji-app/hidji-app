<?php

namespace Database\Seeders;

use App\Models\Bahan;
use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\MenuBahan;
use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Models\RiwayatStok;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        // 1. Users
        $rina = User::query()->create([
            'name' => 'Rina Pratiwi',
            'email' => 'rina@mail.com',
            'password' => $password,
            'role' => 'pelanggan',
            'is_active' => true,
        ]);

        $dimas = User::query()->create([
            'name' => 'Dimas Saputra',
            'email' => 'dimas@mail.com',
            'password' => $password,
            'role' => 'pelanggan',
            'is_active' => true,
        ]);

        $nadia = User::query()->create([
            'name' => 'Nadia Putri',
            'email' => 'nadia@mail.com',
            'password' => $password,
            'role' => 'pelanggan',
            'is_active' => true,
        ]);

        $sari = User::query()->create([
            'name' => 'Sari Wulandari',
            'email' => 'sari@hidji.id',
            'password' => $password,
            'role' => 'staf',
            'is_active' => true,
        ]);

        $bagas = User::query()->create([
            'name' => 'Bagas Nugroho',
            'email' => 'bagas@hidji.id',
            'password' => $password,
            'role' => 'staf',
            'is_active' => true,
        ]);

        $hendra = User::query()->create([
            'name' => 'Hendra Wijaya',
            'email' => 'hendra@hidji.id',
            'password' => $password,
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 2. System Settings
        Pengaturan::query()->create([
            'kapasitas_slot' => 10,
            'durasi_slot' => 15,
            'batas_bayar_menit' => 15,
            'jam_buka' => '09:00',
            'jam_tutup' => '17:00',
            'updated_by' => $hendra->id,
        ]);

        // 3. Raw Materials (bahans)
        $arabika = Bahan::query()->create([
            'nama' => 'Biji kopi arabika',
            'satuan' => 'gram',
            'stok_fisik' => 5028,
            'stok_ditahan' => 18,
            'stok_minimum' => 1000,
        ]);

        $susu = Bahan::query()->create([
            'nama' => 'Susu cair',
            'satuan' => 'ml',
            'stok_fisik' => 8000,
            'stok_ditahan' => 0,
            'stok_minimum' => 2000,
        ]);

        $karamel = Bahan::query()->create([
            'nama' => 'Sirup karamel',
            'satuan' => 'ml',
            'stok_fisik' => 1200,
            'stok_ditahan' => 0,
            'stok_minimum' => 300,
        ]);

        $cokelat = Bahan::query()->create([
            'nama' => 'Cokelat bubuk',
            'satuan' => 'gram',
            'stok_fisik' => 300,
            'stok_ditahan' => 0,
            'stok_minimum' => 500,
        ]);

        $matcha = Bahan::query()->create([
            'nama' => 'Bubuk matcha',
            'satuan' => 'gram',
            'stok_fisik' => 0,
            'stok_ditahan' => 0,
            'stok_minimum' => 200,
        ]);

        $adonan = Bahan::query()->create([
            'nama' => 'Adonan cookies',
            'satuan' => 'gram',
            'stok_fisik' => 1600,
            'stok_ditahan' => 0,
            'stok_minimum' => 300,
        ]);

        // 4. Menus & Recipes
        $kopiSusu = Menu::query()->create([
            'nama' => 'Kopi Susu Hidji',
            'kategori' => 'Kopi',
            'harga' => 18000,
            'deskripsi' => 'Espresso dengan susu dan gula aren',
            'is_active' => true,
        ]);
        MenuBahan::query()->create(['menu_id' => $kopiSusu->id, 'bahan_id' => $arabika->id, 'takaran' => 18]);
        MenuBahan::query()->create(['menu_id' => $kopiSusu->id, 'bahan_id' => $susu->id, 'takaran' => 120]);

        $americano = Menu::query()->create([
            'nama' => 'Americano',
            'kategori' => 'Kopi',
            'harga' => 15000,
            'deskripsi' => 'Espresso dengan air panas',
            'is_active' => true,
        ]);
        MenuBahan::query()->create(['menu_id' => $americano->id, 'bahan_id' => $arabika->id, 'takaran' => 18]);

        $caramelLatte = Menu::query()->create([
            'nama' => 'Caramel Latte',
            'kategori' => 'Kopi',
            'harga' => 24000,
            'deskripsi' => 'Espresso, susu, dan sirup karamel',
            'is_active' => true,
        ]);
        MenuBahan::query()->create(['menu_id' => $caramelLatte->id, 'bahan_id' => $arabika->id, 'takaran' => 18]);
        MenuBahan::query()->create(['menu_id' => $caramelLatte->id, 'bahan_id' => $susu->id, 'takaran' => 120]);
        MenuBahan::query()->create(['menu_id' => $caramelLatte->id, 'bahan_id' => $karamel->id, 'takaran' => 20]);

        $esCokelat = Menu::query()->create([
            'nama' => 'Es Cokelat',
            'kategori' => 'Non-Kopi',
            'harga' => 20000,
            'deskripsi' => 'Cokelat dingin dengan susu',
            'is_active' => true,
        ]);
        MenuBahan::query()->create(['menu_id' => $esCokelat->id, 'bahan_id' => $cokelat->id, 'takaran' => 30]);
        MenuBahan::query()->create(['menu_id' => $esCokelat->id, 'bahan_id' => $susu->id, 'takaran' => 150]);

        $matchaLatte = Menu::query()->create([
            'nama' => 'Matcha Latte',
            'kategori' => 'Non-Kopi',
            'harga' => 22000,
            'deskripsi' => 'Matcha dengan susu segar',
            'is_active' => true,
        ]);
        MenuBahan::query()->create(['menu_id' => $matchaLatte->id, 'bahan_id' => $matcha->id, 'takaran' => 15]);
        MenuBahan::query()->create(['menu_id' => $matchaLatte->id, 'bahan_id' => $susu->id, 'takaran' => 150]);

        $cookies = Menu::query()->create([
            'nama' => 'Cookies Cokelat',
            'kategori' => 'Makanan',
            'harga' => 15000,
            'deskripsi' => 'Cookies dengan selai cokelat dan almond',
            'is_active' => true,
        ]);
        MenuBahan::query()->create(['menu_id' => $cookies->id, 'bahan_id' => $adonan->id, 'takaran' => 80]);
        MenuBahan::query()->create(['menu_id' => $cookies->id, 'bahan_id' => $cokelat->id, 'takaran' => 15]);

        // 5. Historical Completed Orders Across Last 7 Days (for Dashboard Charts & Top 5)
        $historicalSpec = [
            ['days_ago' => 6, 'user' => $rina, 'slot' => '10:00', 'items' => [[$kopiSusu, 2], [$cookies, 1]]],
            ['days_ago' => 5, 'user' => $dimas, 'slot' => '11:15', 'items' => [[$caramelLatte, 2], [$americano, 1]]],
            ['days_ago' => 4, 'user' => $nadia, 'slot' => '13:30', 'items' => [[$esCokelat, 2], [$kopiSusu, 2]]],
            ['days_ago' => 3, 'user' => $rina, 'slot' => '09:45', 'items' => [[$kopiSusu, 3], [$cookies, 2]]],
            ['days_ago' => 2, 'user' => $dimas, 'slot' => '14:00', 'items' => [[$americano, 2], [$caramelLatte, 1], [$esCokelat, 1]]],
            ['days_ago' => 1, 'user' => $nadia, 'slot' => '15:15', 'items' => [[$kopiSusu, 3], [$caramelLatte, 2], [$cookies, 2]]],
        ];

        foreach ($historicalSpec as $idx => $spec) {
            $day = now()->subDays($spec['days_ago'])->setTime(10, 0);
            $total = 0;
            foreach ($spec['items'] as [$m, $qty]) {
                $total += $m->harga * $qty;
            }

            $pesanan = Pesanan::query()->create([
                'kode_pesanan' => 'HJD-'.$day->format('Ymd').'-00'.($idx + 1),
                'user_id' => $spec['user']->id,
                'tanggal_ambil' => $day->toDateString(),
                'slot_waktu' => $spec['slot'],
                'total_harga' => $total,
                'status' => Pesanan::STATUS_SELESAI,
                'paid_at' => $day->copy()->addMinutes(2),
                'diproses_at' => $day->copy()->addMinutes(5),
                'siap_at' => $day->copy()->addMinutes(12),
                'selesai_at' => $day->copy()->addMinutes(18),
                'petugas_id' => $sari->id,
                'created_at' => $day,
                'updated_at' => $day,
            ]);

            foreach ($spec['items'] as [$m, $qty]) {
                DetailPesanan::query()->create([
                    'pesanan_id' => $pesanan->id,
                    'menu_id' => $m->id,
                    'nama_menu_snapshot' => $m->nama,
                    'jumlah' => $qty,
                    'harga_satuan' => $m->harga,
                    'subtotal' => $m->harga * $qty,
                    'created_at' => $day,
                    'updated_at' => $day,
                ]);
            }
        }

        // 6. Active Orders for Today (Staff Queue + Pending Verification)
        $todayStr = now()->toDateString();
        $todayCodePrefix = 'HJD-'.now()->format('Ymd');

        // Active 1: dibayar
        $ord1 = Pesanan::query()->create([
            'kode_pesanan' => "{$todayCodePrefix}-001",
            'user_id' => $rina->id,
            'tanggal_ambil' => $todayStr,
            'slot_waktu' => '10:30',
            'catatan_pesanan' => 'Tolong disiapkan tepat waktu ya kak.',
            'total_harga' => $kopiSusu->harga * 2 + $cookies->harga,
            'status' => Pesanan::STATUS_DIBAYAR,
            'paid_at' => now()->subMinutes(10),
        ]);
        DetailPesanan::query()->create([
            'pesanan_id' => $ord1->id,
            'menu_id' => $kopiSusu->id,
            'nama_menu_snapshot' => $kopiSusu->nama,
            'jumlah' => 2,
            'harga_satuan' => $kopiSusu->harga,
            'subtotal' => $kopiSusu->harga * 2,
            'catatan_item' => 'Less sugar, es sedang',
        ]);
        DetailPesanan::query()->create([
            'pesanan_id' => $ord1->id,
            'menu_id' => $cookies->id,
            'nama_menu_snapshot' => $cookies->nama,
            'jumlah' => 1,
            'harga_satuan' => $cookies->harga,
            'subtotal' => $cookies->harga,
        ]);

        // Active 2: diproses
        $ord2 = Pesanan::query()->create([
            'kode_pesanan' => "{$todayCodePrefix}-002",
            'user_id' => $dimas->id,
            'tanggal_ambil' => $todayStr,
            'slot_waktu' => '10:45',
            'total_harga' => $caramelLatte->harga,
            'status' => Pesanan::STATUS_DIPROSES,
            'paid_at' => now()->subMinutes(18),
            'diproses_at' => now()->subMinutes(5),
            'petugas_id' => $sari->id,
        ]);
        DetailPesanan::query()->create([
            'pesanan_id' => $ord2->id,
            'menu_id' => $caramelLatte->id,
            'nama_menu_snapshot' => $caramelLatte->nama,
            'jumlah' => 1,
            'harga_satuan' => $caramelLatte->harga,
            'subtotal' => $caramelLatte->harga,
            'catatan_item' => 'Tanpa es',
        ]);

        // Active 3: siap_ambil
        $ord3 = Pesanan::query()->create([
            'kode_pesanan' => "{$todayCodePrefix}-003",
            'user_id' => $nadia->id,
            'tanggal_ambil' => $todayStr,
            'slot_waktu' => '10:15',
            'total_harga' => $esCokelat->harga,
            'status' => Pesanan::STATUS_SIAP_AMBIL,
            'paid_at' => now()->subMinutes(25),
            'diproses_at' => now()->subMinutes(15),
            'siap_at' => now()->subMinutes(3),
            'petugas_id' => $bagas->id,
        ]);
        DetailPesanan::query()->create([
            'pesanan_id' => $ord3->id,
            'menu_id' => $esCokelat->id,
            'nama_menu_snapshot' => $esCokelat->nama,
            'jumlah' => 1,
            'harga_satuan' => $esCokelat->harga,
            'subtotal' => $esCokelat->harga,
        ]);

        // Active 4: menunggu_bayar (holds 18g Biji kopi arabika)
        $ord4 = Pesanan::query()->create([
            'kode_pesanan' => "{$todayCodePrefix}-004",
            'user_id' => $rina->id,
            'tanggal_ambil' => $todayStr,
            'slot_waktu' => '11:00',
            'total_harga' => $americano->harga,
            'status' => Pesanan::STATUS_MENUNGGU_BAYAR,
            'expired_at' => now()->addMinutes(14),
        ]);
        DetailPesanan::query()->create([
            'pesanan_id' => $ord4->id,
            'menu_id' => $americano->id,
            'nama_menu_snapshot' => $americano->nama,
            'jumlah' => 1,
            'harga_satuan' => $americano->harga,
            'subtotal' => $americano->harga,
        ]);

        // Cancelled sample for history filter
        $ord5 = Pesanan::query()->create([
            'kode_pesanan' => "{$todayCodePrefix}-005",
            'user_id' => $rina->id,
            'tanggal_ambil' => $todayStr,
            'slot_waktu' => '09:30',
            'total_harga' => $kopiSusu->harga,
            'status' => Pesanan::STATUS_DIBATALKAN,
            'expired_at' => now()->subHours(2),
        ]);
        DetailPesanan::query()->create([
            'pesanan_id' => $ord5->id,
            'menu_id' => $kopiSusu->id,
            'nama_menu_snapshot' => $kopiSusu->nama,
            'jumlah' => 1,
            'harga_satuan' => $kopiSusu->harga,
            'subtotal' => $kopiSusu->harga,
        ]);

        // 7. Five Stock History Records (riwayat_stoks)
        RiwayatStok::query()->create([
            'bahan_id' => $arabika->id,
            'jenis' => 'masuk',
            'jumlah' => 3000,
            'stok_sebelum' => 2100,
            'stok_sesudah' => 5100,
            'alasan' => 'Pengiriman rutin roastery pagi',
            'user_id' => $sari->id,
            'created_at' => now()->subDays(2),
        ]);

        RiwayatStok::query()->create([
            'bahan_id' => $susu->id,
            'jenis' => 'masuk',
            'jumlah' => 5000,
            'stok_sebelum' => 3500,
            'stok_sesudah' => 8500,
            'alasan' => 'Restock susu UHT mingguan',
            'user_id' => $bagas->id,
            'created_at' => now()->subDays(1),
        ]);

        RiwayatStok::query()->create([
            'bahan_id' => $arabika->id,
            'jenis' => 'keluar',
            'jumlah' => 36,
            'stok_sebelum' => 5064,
            'stok_sesudah' => 5028,
            'alasan' => "Pesanan {$ord1->kode_pesanan}",
            'user_id' => $rina->id,
            'created_at' => now()->subMinutes(10),
        ]);

        RiwayatStok::query()->create([
            'bahan_id' => $karamel->id,
            'jenis' => 'keluar',
            'jumlah' => 20,
            'stok_sebelum' => 1220,
            'stok_sesudah' => 1200,
            'alasan' => "Pesanan {$ord2->kode_pesanan}",
            'user_id' => $dimas->id,
            'created_at' => now()->subMinutes(18),
        ]);

        RiwayatStok::query()->create([
            'bahan_id' => $cokelat->id,
            'jenis' => 'keluar',
            'jumlah' => 30,
            'stok_sebelum' => 330,
            'stok_sesudah' => 300,
            'alasan' => "Pesanan {$ord3->kode_pesanan}",
            'user_id' => $nadia->id,
            'created_at' => now()->subMinutes(25),
        ]);
    }
}
