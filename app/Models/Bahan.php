<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bahan extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'satuan',
        'stok_fisik',
        'stok_ditahan',
        'stok_minimum',
        'harga_beli',
    ];

    protected function casts(): array
    {
        return [
            'stok_fisik' => 'integer',
            'stok_ditahan' => 'integer',
            'stok_minimum' => 'integer',
            'harga_beli' => 'integer',
        ];
    }

    public function getStokTersediaAttribute(): int
    {
        return max(0, $this->stok_fisik - $this->stok_ditahan);
    }

    public function getStatusStokAttribute(): string
    {
        $tersedia = $this->stok_tersedia;

        if ($tersedia === 0) {
            return 'habis';
        }

        if ($tersedia <= $this->stok_minimum) {
            return 'menipis';
        }

        return 'aman';
    }

    public function menuBahans(): HasMany
    {
        return $this->hasMany(MenuBahan::class, 'bahan_id');
    }

    public function menus(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class, 'menu_bahans')
            ->withPivot('takaran')
            ->withTimestamps();
    }

    public function riwayatStoks(): HasMany
    {
        return $this->hasMany(RiwayatStok::class, 'bahan_id');
    }
}
