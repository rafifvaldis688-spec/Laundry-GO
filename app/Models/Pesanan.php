<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanans';

    protected $fillable = [
        'pelanggan_id',
        'kasir_id',
        'layanan_id',
        'tanggal_pesanan',
        'berat',
        'total_harga',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pesanan' => 'date',
            'berat' => 'decimal:2',
            'total_harga' => 'decimal:2',
        ];
    }

    // Relasi dengan Pelanggan
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(
            Pelanggan::class,
            'pelanggan_id'
        );
    }

    // Relasi dengan Kasir
    public function kasir(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'kasir_id'
        );
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    // Relasi dengan Detail Pesanan
    public function detailPesanans(): HasMany
    {
        return $this->hasMany(
            DetailPesanan::class,
            'pesanan_id'
        );
    }

    // Relasi dengan Pembayaran
    public function pembayarans(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'pesanan_id'
        );
    }
}
