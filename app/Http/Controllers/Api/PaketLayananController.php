<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaketLayanan;

class PaketLayananController extends Controller
{
    public function index()
    {
        $paket = PaketLayanan::where('is_active', true)
            ->orderBy('tipe_kendaraan')
            ->orderBy('harga')
            ->get();

        return response()->json(['data' => $paket]);
    }
}