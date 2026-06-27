<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            BannerSeeder::class,
        ]);

        // Seeder untuk Karyawan
        User::create([
            'name'      => 'Karyawan Satu',
            'email'     => 'karyawan1@washgo.com',
            'password'  => Hash::make('karyawan123'),
            'role'      => 'karyawan',
            'is_active' => true,
            'phone'     => '081234567891',
        ]);

        User::create([
            'name'      => 'Karyawan Dua',
            'email'     => 'karyawan2@washgo.com',
            'password'  => Hash::make('karyawan123'),
            'role'      => 'karyawan',
            'is_active' => true,
            'phone'     => '081234567892',
        ]);

        // Seeder untuk Pelanggan (User)
        User::create([
            'name'      => 'Pelanggan Satu',
            'email'     => 'pelanggan1@washgo.com',
            'password'  => Hash::make('pelanggan123'),
            'role'      => 'pelanggan',
            'is_active' => true,
            'phone'     => '081234567893',
        ]);

        User::create([
            'name'      => 'Pelanggan Dua',
            'email'     => 'pelanggan2@washgo.com',
            'password'  => Hash::make('pelanggan123'),
            'role'      => 'pelanggan',
            'is_active' => true,
            'phone'     => '081234567894',
        ]);
    }
}
