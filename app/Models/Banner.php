<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'judul', 'gambar', 'url', 'is_active', 'urutan'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}