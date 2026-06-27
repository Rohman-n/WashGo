@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')
@section('page-title', 'Pengaturan Sistem')

@section('content')

<!-- Header -->
<header class="mb-8">
    <h3 class="font-headline-lg text-headline-lg text-primary mb-2">Pengaturan Sistem & Profil</h3>
    <p class="text-body-md text-on-surface-variant font-medium">Konfigurasi operasional toko, penyesuaian template WhatsApp, profil administrator, dan keamanan akun Anda.</p>
</header>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
    
    <!-- LEFT COLUMN: OPERASIONAL & PEMBAYARAN -->
    <div class="lg:col-span-8 space-y-gutter">
        
        <!-- OPERASIONAL & PEMBAYARAN FORM -->
        <form action="{{ route('admin.pengaturan.update') }}" method="POST">
            @csrf
            <input type="hidden" name="action_type" value="general">
            
            <div class="space-y-gutter">
                <!-- OPERASIONAL SECTION -->
                <section class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm">
                    <div class="p-6 border-b border-outline-variant bg-surface-container-low flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary">schedule</span>
                            <h4 class="font-headline-md text-headline-md text-on-surface">Operasional Toko</h4>
                        </div>
                        <button type="submit" class="bg-primary text-on-primary px-6 py-2 rounded-lg font-bold text-body-md hover:opacity-90 transition-all shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                    
                    <div class="p-6">
                        <div class="overflow-x-auto mb-6">
                            <table class="w-full text-left">
                                <thead class="bg-surface-container-high">
                                    <tr>
                                        <th class="p-3 font-label-sm text-label-sm text-on-surface-variant first:rounded-tl-lg">Hari</th>
                                        <th class="p-3 font-label-sm text-label-sm text-on-surface-variant">Status</th>
                                        <th class="p-3 font-label-sm text-label-sm text-on-surface-variant">Buka</th>
                                        <th class="p-3 font-label-sm text-label-sm text-on-surface-variant last:rounded-tr-lg">Tutup</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <tr class="hover:bg-surface-container transition-colors">
                                        <td class="p-3 font-body-md text-on-surface font-semibold">Senin - Jumat</td>
                                        <td class="p-3">
                                            <label class="relative inline-flex items-center cursor-pointer">
                                                <input checked class="sr-only peer" type="checkbox">
                                                <div class="w-11 h-6 bg-outline-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                            </label>
                                        </td>
                                        <td class="p-3"><input class="bg-surface p-1.5 rounded border border-outline-variant text-body-md outline-none" type="time" value="08:00"></td>
                                        <td class="p-3"><input class="bg-surface p-1.5 rounded border border-outline-variant text-body-md outline-none" type="time" value="20:00"></td>
                                    </tr>
                                    <tr class="hover:bg-surface-container transition-colors">
                                        <td class="p-3 font-body-md text-on-surface font-semibold">Sabtu</td>
                                        <td class="p-3">
                                            <label class="relative inline-flex items-center cursor-pointer">
                                                <input checked class="sr-only peer" type="checkbox">
                                                <div class="w-11 h-6 bg-outline-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                            </label>
                                        </td>
                                        <td class="p-3"><input class="bg-surface p-1.5 rounded border border-outline-variant text-body-md outline-none" type="time" value="09:00"></td>
                                        <td class="p-3"><input class="bg-surface p-1.5 rounded border border-outline-variant text-body-md outline-none" type="time" value="18:00"></td>
                                    </tr>
                                    <tr class="hover:bg-surface-container transition-colors">
                                        <td class="p-3 font-body-md text-on-surface font-semibold">Minggu</td>
                                        <td class="p-3">
                                            <label class="relative inline-flex items-center cursor-pointer">
                                                <input class="sr-only peer" type="checkbox">
                                                <div class="w-11 h-6 bg-outline-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                            </label>
                                        </td>
                                        <td class="p-3"><input class="bg-surface-container-low p-1.5 rounded border border-outline-variant text-body-md opacity-50 outline-none" disabled type="time"></td>
                                        <td class="p-3"><input class="bg-surface-container-low p-1.5 rounded border border-outline-variant text-body-md opacity-50 outline-none" disabled type="time"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="flex flex-col gap-2">
                                <label class="text-label-sm font-label-sm text-on-surface-variant">Radius Layanan (km)</label>
                                <div class="relative">
                                    <input name="service_radius" class="w-full p-3 bg-surface border border-outline-variant rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all font-semibold" type="number" value="{{ $serviceRadius }}">
                                    <span class="absolute right-4 top-3.5 text-on-surface-variant font-semibold">km</span>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-label-sm font-label-sm text-on-surface-variant">Maksimal Pesanan per Karyawan / Hari</label>
                                <input name="max_orders" class="p-3 bg-surface border border-outline-variant rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all font-semibold" type="number" value="{{ $maxOrders }}">
                            </div>
                        </div>
                    </div>
                </section>
                
                <!-- PEMBAYARAN SECTION -->
                <section class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm">
                    <div class="p-6 border-b border-outline-variant bg-surface-container-low flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary">payments</span>
                            <h4 class="font-headline-md text-headline-md text-on-surface">Metode Pembayaran</h4>
                        </div>
                        <button type="submit" class="bg-primary text-on-primary px-6 py-2 rounded-lg font-bold text-body-md hover:opacity-90 transition-all shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <!-- Bank BCA -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between p-4 bg-surface rounded-xl border border-outline-variant gap-4">
                            <div class="flex items-center gap-4">
                                <span class="material-symbols-outlined text-primary bg-primary-fixed rounded-lg p-2.5">account_balance</span>
                                <div>
                                    <p class="font-bold text-body-lg text-on-surface">Transfer Bank (BCA)</p>
                                    <p class="text-body-md text-on-surface-variant">Manual verifikasi oleh admin</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <input name="bank_account" class="p-2 bg-white border border-outline-variant rounded-lg text-body-md w-48 focus:border-primary focus:ring-1 focus:ring-primary font-bold outline-none" placeholder="No. Rekening" type="text" value="{{ $bankAccount }}">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input name="bank_status" class="sr-only peer" type="checkbox" {{ $bankStatus ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-outline-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                </label>
                            </div>
                        </div>
                        
                        <!-- GoPay Midtrans -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between p-4 bg-surface rounded-xl border border-outline-variant gap-4">
                            <div class="flex items-center gap-4">
                                <span class="material-symbols-outlined text-secondary bg-secondary-fixed rounded-lg p-2.5">wallet</span>
                                <div>
                                    <p class="font-bold text-body-lg text-on-surface">GoPay / e-Wallet</p>
                                    <p class="text-body-md text-on-surface-variant">Verifikasi otomatis via Midtrans</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <input name="merchant_id" class="p-2 bg-white border border-outline-variant rounded-lg text-body-md w-48 focus:border-primary focus:ring-1 focus:ring-primary font-bold outline-none" placeholder="Merchant ID" type="text" value="{{ $merchantId }}">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input name="gopay_status" class="sr-only peer" type="checkbox" {{ $gopayStatus ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-outline-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                </label>
                            </div>
                        </div>
                        
                        <!-- QRIS -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between p-4 bg-surface rounded-xl border border-outline-variant gap-4">
                            <div class="flex items-center gap-4">
                                <span class="material-symbols-outlined text-tertiary bg-tertiary-fixed rounded-lg p-2.5">qr_code_2</span>
                                <div>
                                    <p class="font-bold text-body-lg text-on-surface">QRIS Dinamis</p>
                                    <p class="text-body-md text-on-surface-variant">Mendukung GoPay, OVO, Dana, LinkAja</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <button type="button" onclick="alert('Membuka file QRIS utama...')" class="text-primary font-bold text-body-md flex items-center gap-1 hover:underline">
                                    <span class="material-symbols-outlined text-[18px]">image</span> Lihat QR
                                </button>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input name="qris_status" class="sr-only peer" type="checkbox" {{ $qrisStatus ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-outline-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            
        </form>
        
        <!-- NOTIFIKASI TEMPLATE SECTION -->
        <form action="{{ route('admin.pengaturan.update') }}" method="POST">
            @csrf
            <input type="hidden" name="action_type" value="notifications">
            
            <section class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm">
                <div class="p-6 border-b border-outline-variant bg-surface-container-low flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-primary">notifications_active</span>
                        <h4 class="font-headline-md text-headline-md text-on-surface">Notifikasi WhatsApp</h4>
                    </div>
                    <button type="submit" class="bg-primary text-on-primary px-6 py-2 rounded-lg font-bold text-body-md hover:opacity-90 transition-all shadow-sm">
                        Simpan Template
                    </button>
                </div>
                <div class="p-6 space-y-6">
                    <div class="flex flex-col gap-2">
                        <label class="text-label-sm font-label-sm text-on-surface-variant font-bold">Template: Pesanan Baru</label>
                        <textarea name="wa_template_new" class="p-3 bg-surface border border-outline-variant rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none w-full min-h-[90px] transition-all text-body-md font-medium">{{ $waTemplateNew }}</textarea>
                    </div>
                    
                    <div class="flex flex-col gap-2">
                        <label class="text-label-sm font-label-sm text-on-surface-variant font-bold">Template: Pesanan Selesai</label>
                        <textarea name="wa_template_done" class="p-3 bg-surface border border-outline-variant rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none w-full min-h-[90px] transition-all text-body-md font-medium">{{ $waTemplateDone }}</textarea>
                    </div>
                </div>
            </section>
        </form>
        
    </div>
    
    <!-- RIGHT COLUMN: ACCESS, PROFILE, SECURITY -->
    <div class="lg:col-span-4 space-y-gutter">
        
        <!-- PROFIL ADMIN SECTION (NEW) -->
        <section class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <div class="p-6 border-b border-outline-variant bg-surface-container-low flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary">account_circle</span>
                    <h4 class="font-headline-md text-headline-md text-on-surface">Profil Saya</h4>
                </div>
            </div>
            <form action="{{ route('admin.pengaturan.update') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="action_type" value="profile">
                
                <div class="flex flex-col gap-1.5">
                    <label class="text-label-sm text-on-surface-variant">Nama Lengkap</label>
                    <input name="name" value="{{ old('name', $admin->name) }}" class="p-2.5 bg-surface border border-outline-variant rounded-lg text-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none font-bold" type="text">
                    @error('name')<p class="text-xs text-error font-semibold mt-1">{{ $message }}</p>@enderror
                </div>
                
                <div class="flex flex-col gap-1.5">
                    <label class="text-label-sm text-on-surface-variant">Alamat Email</label>
                    <input name="email" value="{{ old('email', $admin->email) }}" class="p-2.5 bg-surface border border-outline-variant rounded-lg text-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none font-bold" type="email">
                    @error('email')<p class="text-xs text-error font-semibold mt-1">{{ $message }}</p>@enderror
                </div>
                
                <div class="flex flex-col gap-1.5">
                    <label class="text-label-sm text-on-surface-variant">No. Telepon / HP</label>
                    <input name="phone" value="{{ old('phone', $admin->phone) }}" class="p-2.5 bg-surface border border-outline-variant rounded-lg text-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none font-bold" type="text">
                    @error('phone')<p class="text-xs text-error font-semibold mt-1">{{ $message }}</p>@enderror
                </div>
                
                <button type="submit" class="w-full bg-primary text-on-primary font-bold py-3 rounded-lg hover:opacity-90 transition-all duration-150 shadow-sm">
                    Simpan Profil
                </button>
            </form>
        </section>
        
        <!-- ADMIN & AKSES SECTION -->
        <section class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <div class="p-6 border-b border-outline-variant bg-surface-container-low">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary">admin_panel_settings</span>
                    <h4 class="font-headline-md text-headline-md text-on-surface">Daftar Administrator</h4>
                </div>
            </div>
            <div class="p-4">
                <div class="space-y-4">
                    @foreach($adminsList as $adm)
                    <div class="flex items-center justify-between p-3 border-b border-outline-variant last:border-0">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold">
                                {{ $adm['initial'] }}
                            </div>
                            <div>
                                <p class="font-bold text-body-md text-on-surface">{{ $adm['name'] }}</p>
                                <p class="text-label-sm text-outline">{{ $adm['role'] }}</p>
                            </div>
                        </div>
                        <span class="px-2 py-1 bg-green-100 text-green-700 text-[10px] rounded font-bold uppercase">{{ $adm['status'] }}</span>
                    </div>
                    @endforeach
                </div>
                <button type="button" onclick="alert('Membuka form pendaftaran admin baru...')" class="w-full mt-4 flex items-center justify-center gap-2 border border-primary text-primary font-bold py-3 rounded-lg hover:bg-primary-container/10 transition-all duration-150">
                    <span class="material-symbols-outlined">add</span>
                    Tambah Admin
                </button>
            </div>
        </section>
        
        <!-- KEAMANAN SECTION -->
        <section class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <div class="p-6 border-b border-outline-variant bg-surface-container-low">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-error">security</span>
                    <h4 class="font-headline-md text-headline-md text-error">Keamanan Akun</h4>
                </div>
            </div>
            <form action="{{ route('admin.pengaturan.update') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="action_type" value="password">
                
                <div class="flex flex-col gap-1">
                    <label class="text-label-sm text-on-surface-variant">Password Saat Ini</label>
                    <input name="current_password" required class="p-2.5 bg-surface border border-outline-variant rounded-lg text-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none" placeholder="••••••••" type="password">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-label-sm text-on-surface-variant">Password Baru</label>
                    <input name="new_password" required class="p-2.5 bg-surface border border-outline-variant rounded-lg text-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none" placeholder="Minimal 6 karakter" type="password">
                </div>
                <button type="submit" class="w-full bg-error text-on-error font-bold py-3 rounded-lg hover:opacity-90 transition-all duration-150 shadow-sm">
                    Ganti Password
                </button>
                <div class="pt-4 border-t border-outline-variant flex items-center justify-between">
                    <span class="text-body-md text-on-surface-variant">Log Keamanan</span>
                    <button type="button" onclick="alert('Membuka audit log keamanan...')" class="text-primary font-bold text-body-md flex items-center gap-1 hover:underline">
                        Log Aktivitas
                        <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                    </button>
                </div>
            </form>
        </section>
        
    </div>
    
</div>

@endsection
