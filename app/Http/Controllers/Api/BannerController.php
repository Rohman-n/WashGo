<?php
// app/Http/Controllers/Api/BannerController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::where('is_active', true)
            ->orderBy('urutan')
            ->get();

        return response()->json(['data' => $banners]);
    }
}