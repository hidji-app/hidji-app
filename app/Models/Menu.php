<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'harga',
        'deskripsi',
        'foto',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function menuBahans(): HasMany
    {
        return $this->hasMany(MenuBahan::class, 'menu_id');
    }

    public function bahans(): BelongsToMany
    {
        return $this->belongsToMany(Bahan::class, 'menu_bahans')
            ->withPivot('takaran')
            ->withTimestamps();
    }

    public function detailPesanans(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'menu_id');
    }

    public function getEstimasiPorsiAttribute(): int
    {
        $recipes = $this->relationLoaded('menuBahans')
            ? $this->menuBahans
            : $this->menuBahans()->with('bahan')->get();

        if ($recipes->isEmpty()) {
            return 99;
        }

        $minPortions = PHP_INT_MAX;

        foreach ($recipes as $recipe) {
            $bahan = $recipe->bahan;
            if (! $bahan || $recipe->takaran <= 0) {
                return 0;
            }
            $portions = (int) floor($bahan->stok_tersedia / $recipe->takaran);
            if ($portions < $minPortions) {
                $minPortions = $portions;
            }
        }

        return $minPortions === PHP_INT_MAX ? 99 : max(0, $minPortions);
    }

    public function getIsTersediaAttribute(): bool
    {
        return $this->is_active && $this->estimasi_porsi > 0;
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        if (str_starts_with($this->foto, 'http://') || str_starts_with($this->foto, 'https://')) {
            return $this->foto;
        }

        if (Storage::disk('public')->exists($this->foto)) {
            return asset('storage/'.$this->foto);
        }

        return null;
    }
}
