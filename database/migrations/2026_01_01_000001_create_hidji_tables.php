<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kategori', 30)->index();
            $table->unsignedInteger('harga');
            $table->text('deskripsi');
            $table->string('foto')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('bahans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('satuan', 20);
            $table->integer('stok_fisik')->default(0);
            $table->integer('stok_ditahan')->default(0);
            $table->integer('stok_minimum')->default(0);
            $table->timestamps();
        });

        Schema::create('menu_bahans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('menus')->cascadeOnDelete();
            $table->foreignId('bahan_id')->constrained('bahans')->cascadeOnDelete();
            $table->unsignedInteger('takaran');
            $table->timestamps();

            $table->unique(['menu_id', 'bahan_id']);
        });

        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal_ambil')->index();
            $table->string('slot_waktu', 10)->index();
            $table->text('catatan_pesanan')->nullable();
            $table->unsignedInteger('total_harga');
            $table->string('status', 30)->default('menunggu_bayar')->index();
            $table->string('bukti_bayar')->nullable();
            $table->timestamp('expired_at')->nullable()->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('diproses_at')->nullable();
            $table->timestamp('siap_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['tanggal_ambil', 'slot_waktu', 'status']);
        });

        Schema::create('detail_pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanans')->cascadeOnDelete();
            $table->foreignId('menu_id')->nullable()->constrained('menus')->nullOnDelete();
            $table->string('nama_menu_snapshot');
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('harga_satuan');
            $table->unsignedInteger('subtotal');
            $table->string('catatan_item', 200)->nullable();
            $table->timestamps();
        });

        Schema::create('riwayat_stoks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bahan_id')->constrained('bahans')->cascadeOnDelete();
            $table->string('jenis', 20)->index();
            $table->integer('jumlah');
            $table->integer('stok_sebelum');
            $table->integer('stok_sesudah');
            $table->string('alasan');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('pengaturans', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('kapasitas_slot')->default(10);
            $table->unsignedInteger('durasi_slot')->default(15);
            $table->unsignedInteger('batas_bayar_menit')->default(15);
            $table->string('jam_buka', 10)->default('09:00');
            $table->string('jam_tutup', 10)->default('17:00');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturans');
        Schema::dropIfExists('riwayat_stoks');
        Schema::dropIfExists('detail_pesanans');
        Schema::dropIfExists('pesanans');
        Schema::dropIfExists('menu_bahans');
        Schema::dropIfExists('bahans');
        Schema::dropIfExists('menus');
    }
};
