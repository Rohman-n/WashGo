<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\KaryawanController;
use App\Http\Controllers\Admin\PaketLayananController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\PetaController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PengaturanController;



// Redirect root ke login
Route::get('/', fn() => redirect()->route('login'));

// Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// Admin routes (protected)

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Pelanggan
        Route::get('/pelanggan', [PelangganController::class, 'index'])
            ->name('pelanggan.index');
        Route::get('/pelanggan/{user}', [PelangganController::class, 'show'])
            ->name('pelanggan.show');
        Route::post('/pelanggan/{user}/toggle', [PelangganController::class, 'toggleStatus'])
            ->name('pelanggan.toggle');

        // Karyawan
        Route::get('/karyawan', [KaryawanController::class, 'index'])
            ->name('karyawan.index');
        Route::get('/karyawan/tambah', [KaryawanController::class, 'create'])
            ->name('karyawan.create');
        Route::post('/karyawan', [KaryawanController::class, 'store'])
            ->name('karyawan.store');
        Route::get('/karyawan/{user}/edit', [KaryawanController::class, 'edit'])
            ->name('karyawan.edit');
        Route::put('/karyawan/{user}', [KaryawanController::class, 'update'])
            ->name('karyawan.update');
        Route::post('/karyawan/{user}/toggle', [KaryawanController::class, 'toggleStatus'])
            ->name('karyawan.toggle');
        Route::delete('/karyawan/{user}', [KaryawanController::class, 'destroy'])
            ->name('karyawan.destroy');

        // Paket Layanan
        Route::get('/paket', [PaketLayananController::class, 'index'])
            ->name('paket.index');
        Route::get('/paket/tambah', [PaketLayananController::class, 'create'])
            ->name('paket.create');
        Route::post('/paket', [PaketLayananController::class, 'store'])
            ->name('paket.store');
        Route::get('/paket/{paket}/edit', [PaketLayananController::class, 'edit'])
            ->name('paket.edit');
        Route::put('/paket/{paket}', [PaketLayananController::class, 'update'])
            ->name('paket.update');
        Route::post('/paket/{paket}/toggle', [PaketLayananController::class, 'toggleStatus'])
            ->name('paket.toggle');
        Route::delete('/paket/{paket}', [PaketLayananController::class, 'destroy'])
            ->name('paket.destroy');

        // Pesanan
        Route::get('/pesanan', [PesananController::class, 'index'])
            ->name('pesanan.index');
        Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])
            ->name('pesanan.show');
        Route::post('/pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])
            ->name('pesanan.updateStatus');

        // Peta Lokasi
        Route::get('/peta', [PetaController::class, 'index'])
            ->name('peta.index');

        // Laporan Analitik
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');
        Route::get('/laporan/rincian', [LaporanController::class, 'rincian'])
            ->name('laporan.rincian');

        // Pengaturan Sistem
        Route::get('/pengaturan', [PengaturanController::class, 'index'])
            ->name('pengaturan.index');
        Route::post('/pengaturan', [PengaturanController::class, 'update'])
            ->name('pengaturan.update');

        // Notifications
        Route::get('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])
            ->name('notifications.read');

        // Route bantuan untuk testing
        Route::get('/insert-dummy-telkom', function () {
            $pelanggan = \App\Models\User::where('role', 'pelanggan')->first();
            $paket = \App\Models\PaketLayanan::first();
            
            if (!$pelanggan || !$paket) {
                return 'Gagal: Data pelanggan atau paket belum ada di database. Pastikan sudah menjalankan seeder.';
            }

            \App\Models\Pesanan::create([
                'order_code' => 'ORD-TLKM' . rand(100, 999),
                'pelanggan_id' => $pelanggan->id,
                'karyawan_id' => null,
                'paket_id' => $paket->id,
                'status' => 'pending',
                'latitude' => -6.974001,
                'longitude' => 107.630348,
                'alamat' => 'Gedung Tokong Nanas, Telkom University, Jl. Telekomunikasi. 1, Terusan Buahbatu, Bandung',
                'total_harga' => $paket->harga,
                'tipe' => 'on_demand',
                'catatan' => 'Tolong telepon kalau sudah sampai di gerbang depan Telkom ya mas.',
            ]);

            return redirect()->route('admin.peta.index')->with('success', 'Data pesanan dummy di Telkom University berhasil ditambahkan!');
        })->name('dummy.telkom');
});
