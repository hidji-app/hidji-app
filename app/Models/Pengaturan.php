<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengaturan extends Model
{
    protected $fillable = [
        'kapasitas_slot',
        'durasi_slot',
        'batas_bayar_menit',
        'jam_buka',
        'jam_tutup',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas_slot' => 'integer',
            'durasi_slot' => 'integer',
            'batas_bayar_menit' => 'integer',
        ];
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function current(): self
    {
        return self::query()->first() ?? self::query()->create([
            'kapasitas_slot' => 10,
            'durasi_slot' => 15,
            'batas_bayar_menit' => 15,
            'jam_buka' => '09:00',
            'jam_tutup' => '17:00',
        ]);
    }
}
