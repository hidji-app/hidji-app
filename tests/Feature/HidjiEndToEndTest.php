<?php

namespace Tests\Feature;

use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Models\RiwayatStok;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HidjiEndToEndTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_return_200(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Pesan dulu, ambil tanpa antre.');
        $this->get('/menu')->assertStatus(200)->assertSee('Kopi Susu Hidji')->assertSee('Matcha Latte');
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
    }

    public function test_guest_cannot_add_to_cart_and_is_redirected_to_login(): void
    {
        $kopiSusu = Menu::query()->where('nama', 'Kopi Susu Hidji')->firstOrFail();

        $this->get('/')->assertDontSee(route('cart.add'));
        $this->get('/menu')->assertDontSee(route('cart.add'));

        $this->get('/keranjang')->assertRedirect('/login');
        $this->post('/keranjang/tambah', ['menu_id' => $kopiSusu->id])->assertRedirect('/login');
        $this->assertEmpty(session('hidji_cart', []));
    }

    public function test_role_isolation_enforced_strictly(): void
    {
        $pelanggan = User::query()->where('email', 'rina@mail.com')->firstOrFail();
        $staf = User::query()->where('email', 'sari@hidji.id')->firstOrFail();
        $admin = User::query()->where('email', 'hendra@hidji.id')->firstOrFail();

        // Guest redirected
        $this->get('/staf/antrean')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');

        // Pelanggan blocked from staf and admin
        $this->actingAs($pelanggan)->get('/staf/antrean')->assertStatus(403);
        $this->actingAs($pelanggan)->get('/admin/dashboard')->assertStatus(403);

        // Staf allowed in staf, blocked from admin
        $this->actingAs($staf)->get('/staf/antrean')->assertStatus(200);
        $this->actingAs($staf)->get('/admin/dashboard')->assertStatus(403);

        // Admin allowed in both admin and staf
        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/staf/antrean')->assertStatus(200);
    }

    public function test_full_order_lifecycle_and_stock_concurrency(): void
    {
        $pelanggan = User::query()->where('email', 'rina@mail.com')->firstOrFail();
        $staf = User::query()->where('email', 'sari@hidji.id')->firstOrFail();
        $kopiSusu = Menu::query()->where('nama', 'Kopi Susu Hidji')->firstOrFail();

        $arabikaBefore = Bahan::query()->where('nama', 'Biji kopi arabika')->firstOrFail();
        $initialFisik = $arabikaBefore->stok_fisik;
        $initialDitahan = $arabikaBefore->stok_ditahan;

        // 1. Add item to cart & update note
        $this->actingAs($pelanggan)
            ->post('/keranjang/tambah', ['menu_id' => $kopiSusu->id, 'jumlah' => 1])
            ->assertRedirect();

        $this->actingAs($pelanggan)
            ->put("/keranjang/edit/{$kopiSusu->id}", ['jumlah' => 2, 'catatan' => 'Less sugar'])
            ->assertRedirect('/keranjang');

        // 2. Checkout reserves stok_ditahan (2 * 18g = 36g)
        $response = $this->actingAs($pelanggan)
            ->post('/checkout', [
                'tanggal_ambil' => now()->toDateString(),
                'slot_waktu' => '15:30',
                'catatan_pesanan' => 'Tolong cepat ya',
            ]);

        $pesanan = Pesanan::query()->latest('id')->firstOrFail();
        $response->assertRedirect("/pembayaran/{$pesanan->kode_pesanan}");
        $this->assertEquals(Pesanan::STATUS_MENUNGGU_BAYAR, $pesanan->status);

        $arabikaAfterHold = Bahan::query()->where('nama', 'Biji kopi arabika')->firstOrFail();
        $this->assertEquals($initialFisik, $arabikaAfterHold->stok_fisik);
        $this->assertEquals($initialDitahan + 36, $arabikaAfterHold->stok_ditahan);

        // 3. QR Payment page renders without proof upload and confirmation deducts stok_fisik
        $this->actingAs($pelanggan)
            ->get("/pembayaran/{$pesanan->kode_pesanan}")
            ->assertStatus(200)
            ->assertDontSee('Unggah Bukti Pembayaran')
            ->assertDontSee('name="bukti_bayar"', false);

        $this->actingAs($pelanggan)
            ->post("/pembayaran/{$pesanan->kode_pesanan}/konfirmasi")
            ->assertRedirect("/pembayaran/{$pesanan->kode_pesanan}/konfirmasi");

        $pesanan->refresh();
        $this->assertEquals(Pesanan::STATUS_DIBAYAR, $pesanan->status);
        $this->assertNotNull($pesanan->paid_at);

        $arabikaAfterPay = Bahan::query()->where('nama', 'Biji kopi arabika')->firstOrFail();
        $this->assertEquals($initialFisik - 36, $arabikaAfterPay->stok_fisik);
        $this->assertEquals($initialDitahan, $arabikaAfterPay->stok_ditahan);
        $this->assertDatabaseHas('riwayat_stoks', [
            'bahan_id' => $arabikaAfterPay->id,
            'jenis' => 'keluar',
            'jumlah' => 36,
            'alasan' => "Pesanan {$pesanan->kode_pesanan}",
        ]);

        // 4. Staff queue transitions: dibayar -> diproses -> siap_ambil -> selesai
        $this->actingAs($staf)
            ->patch("/staf/antrean/{$pesanan->kode_pesanan}/status", ['target_status' => 'diproses'])
            ->assertRedirect('/staf/antrean?tab=diproses');

        $this->actingAs($staf)
            ->patch("/staf/antrean/{$pesanan->kode_pesanan}/status", ['target_status' => 'siap_ambil'])
            ->assertRedirect('/staf/antrean?tab=siap_ambil');

        $this->actingAs($staf)
            ->patch("/staf/antrean/{$pesanan->kode_pesanan}/status", ['target_status' => 'selesai'])
            ->assertRedirect("/staf/antrean/{$pesanan->kode_pesanan}/bukti");

        $pesanan->refresh();
        $this->assertEquals(Pesanan::STATUS_SELESAI, $pesanan->status);
        $this->assertNotNull($pesanan->diproses_at);
        $this->assertNotNull($pesanan->siap_at);
        $this->assertNotNull($pesanan->selesai_at);
        $this->assertEquals($staf->id, $pesanan->petugas_id);

        $this->actingAs($staf)->get("/staf/antrean/{$pesanan->kode_pesanan}/bukti")->assertStatus(200)->assertSee('Bukti Serah Terima Selesai');
        $this->actingAs($pelanggan)->get("/pesanan/{$pesanan->kode_pesanan}")->assertStatus(200)->assertSee('Selamat menikmati!');
    }

    public function test_expired_unpaid_order_auto_releases_held_stock(): void
    {
        $arabika = Bahan::query()->where('nama', 'Biji kopi arabika')->firstOrFail();
        $unpaid = Pesanan::query()->where('status', Pesanan::STATUS_MENUNGGU_BAYAR)->firstOrFail();
        $unpaid->update(['expired_at' => now()->subMinute()]);

        $released = app(StockService::class)->releaseExpiredOrders();
        $this->assertEquals(1, $released);

        $unpaid->refresh();
        $arabika->refresh();
        $this->assertEquals(Pesanan::STATUS_DIBATALKAN, $unpaid->status);
        $this->assertEquals(0, $arabika->stok_ditahan);
    }

    public function test_staff_restock_updates_physical_stock_and_resolves_alert(): void
    {
        $staf = User::query()->where('email', 'sari@hidji.id')->firstOrFail();
        $matcha = Bahan::query()->where('nama', 'Bubuk matcha')->firstOrFail();
        $this->assertEquals('habis', $matcha->status_stok);

        $response = $this->actingAs($staf)
            ->post('/staf/stok/restock', [
                'bahan_id' => $matcha->id,
                'jumlah' => 500,
                'alasan' => 'Pengiriman matcha grade A',
            ]);

        $riwayat = RiwayatStok::query()->latest('id')->firstOrFail();
        $response->assertRedirect("/staf/stok/restock/{$riwayat->id}/sukses");

        $matcha->refresh();
        $this->assertEquals(500, $matcha->stok_fisik);
        $this->assertEquals('aman', $matcha->status_stok);

        $this->actingAs($staf)->get("/staf/stok/restock/{$riwayat->id}/sukses")->assertStatus(200)->assertSee('Restock Berhasil Dicatat');
    }

    public function test_admin_menu_settings_and_report_exports_work(): void
    {
        $admin = User::query()->where('email', 'hendra@hidji.id')->firstOrFail();
        $susu = Bahan::query()->where('nama', 'Susu cair')->firstOrFail();

        $this->actingAs($admin)->post('/admin/menu', [
            'nama' => 'Matcha Cream',
            'kategori' => 'Non-Kopi',
            'harga' => 23000,
            'deskripsi' => 'Susu dingin dengan krim matcha.',
            'is_active' => 1,
            'bahans' => [
                ['bahan_id' => $susu->id, 'takaran' => 150],
            ],
        ])->assertRedirect('/admin/menu');

        $this->assertDatabaseHas('menus', ['nama' => 'Matcha Cream', 'harga' => 23000]);

        $this->actingAs($admin)->put('/admin/pengaturan', [
            'kapasitas_slot' => 12,
            'durasi_slot' => 15,
            'batas_bayar_menit' => 20,
            'jam_buka' => '08:30',
            'jam_tutup' => '17:00',
        ])->assertRedirect('/admin/pengaturan');

        $this->assertEquals(12, Pengaturan::current()->kapasitas_slot);

        $this->actingAs($admin)->get('/admin/laporan')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/laporan/export-csv?tab=penjualan')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/laporan/export-pdf?tab=riwayat_stok')->assertStatus(200);
    }

    public function test_all_remaining_customer_staff_and_admin_screens_render_cleanly(): void
    {
        $pelanggan = User::query()->where('email', 'rina@mail.com')->firstOrFail();
        $staf = User::query()->where('email', 'sari@hidji.id')->firstOrFail();
        $admin = User::query()->where('email', 'hendra@hidji.id')->firstOrFail();
        $kopiSusu = Menu::query()->where('nama', 'Kopi Susu Hidji')->firstOrFail();

        // Customer screens
        $this->actingAs($pelanggan)->post('/keranjang/tambah', ['menu_id' => $kopiSusu->id]);
        $this->actingAs($pelanggan)->get('/keranjang')->assertStatus(200);
        $this->actingAs($pelanggan)->get("/keranjang/edit/{$kopiSusu->id}")->assertStatus(200);
        $this->actingAs($pelanggan)->get('/checkout')->assertStatus(200);
        $this->actingAs($pelanggan)->get('/riwayat')->assertStatus(200);

        // Staff screens
        $this->actingAs($staf)->get('/staf/antrean?tab=dibayar')->assertStatus(200);
        $this->actingAs($staf)->get('/staf/antrean?tab=diproses')->assertStatus(200);
        $this->actingAs($staf)->get('/staf/antrean?tab=siap_ambil')->assertStatus(200);
        $this->actingAs($staf)->get('/staf/stok')->assertStatus(200);
        $this->actingAs($staf)->get('/staf/komposisi')->assertStatus(200);
        $this->actingAs($staf)->get('/staf/notifikasi')->assertStatus(200);
        $this->actingAs($staf)->get('/staf/stok/restock')->assertStatus(200);

        // Admin screens
        $this->actingAs($admin)->get('/admin/menu')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/menu/create')->assertStatus(200);
        $this->actingAs($admin)->get("/admin/menu/{$kopiSusu->id}/edit")->assertStatus(200);
        $this->actingAs($admin)->get('/admin/pengaturan')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/pengaturan/akun/create')->assertStatus(200);
    }
}
