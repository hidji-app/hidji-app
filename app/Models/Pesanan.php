<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    public const STATUS_MENUNGGU_BAYAR = 'menunggu_bayar';
    public const STATUS_DIBAYAR = 'dibayar';
    public const STATUS_DIPROSES = 'diproses';
    public const STATUS_SIAP_AMBIL = 'siap_ambil';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const ACTIVE_SLOT_STATUSES = [
        self::STATUS_MENUNGGU_BAYAR,
        self::STATUS_DIBAYAR,
        self::STATUS_DIPROSES,
        self::STATUS_SIAP_AMBIL,
    ];

    protected $fillable = [
        'kode_pesanan',
        'user_id',
        'tanggal_ambil',
        'slot_waktu',
        'catatan_pesanan',
        'total_harga',
        'status',
        'bukti_bayar',
        'expired_at',
        'paid_at',
        'diproses_at',
        'siap_at',
        'selesai_at',
        'petugas_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_ambil' => 'date',
            'total_harga' => 'integer',
            'expired_at' => 'datetime',
            'paid_at' => 'datetime',
            'diproses_at' => 'datetime',
            'siap_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU_BAYAR => 'Menunggu Bayar',
            self::STATUS_DIBAYAR => 'Dibayar',
            self::STATUS_DIPROSES => 'Diproses',
            self::STATUS_SIAP_AMBIL => 'Siap Diambil',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DIBATALKAN => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }
}
