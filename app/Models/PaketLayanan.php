<?php
// app/Models/PaketLayanan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketLayanan extends Model
{
    protected $fillable = [
        'nama', 'tipe_kendaraan', 'harga',
        'durasi_menit', 'deskripsi', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'harga'     => 'decimal:2',
    ];

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class, 'paket_id');
    }
}