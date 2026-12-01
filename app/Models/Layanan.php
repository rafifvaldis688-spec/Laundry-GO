<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanans';

    protected $fillable = [
        'nama_layanan',
        'harga_per_kg',
        'estimasi_hari',
    ];

    protected function casts(): array
    {
        return [
            'harga_per_kg' => 'decimal:2',
            'estimasi_hari' => 'integer',
        ];
    }

    // Relasi dengan Detail Pesanan
    public function detailPesanans(): HasMany
    {
        return $this->hasMany(
            DetailPesanan::class,
            'layanan_id'
        );
    }
}
