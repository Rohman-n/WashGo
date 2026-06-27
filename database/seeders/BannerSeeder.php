<?php
// database/seeders/BannerSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Banner;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'judul'     => 'Cuci Motor Cuma Rp 15.000',
                'gambar'    => 'https://placehold.co/800x300/1A56A0/FFFFFF?text=Promo+Motor',
                'is_active' => true,
                'urutan'    => 1,
            ],
            [
                'judul'     => 'Promo Cuci Mobil Weekend',
                'gambar'    => 'https://placehold.co/800x300/0F7B6C/FFFFFF?text=Promo+Mobil',
                'is_active' => true,
                'urutan'    => 2,
            ],
            [
                'judul'     => 'Member Baru Diskon 20%',
                'gambar'    => 'https://placehold.co/800x300/5B4DB8/FFFFFF?text=Member+Baru',
                'is_active' => true,
                'urutan'    => 3,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::create($banner);
        }
    }
}