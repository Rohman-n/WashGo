@extends('layouts.admin')

@section('title', 'Tambah Karyawan')
@section('page-title', 'Tambah Karyawan')

@section('content')

<!-- Header bar -->
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.karyawan.index') }}" class="bg-surface-container border border-outline-variant text-on-surface px-4 py-2 rounded-lg text-body-md hover:bg-surface-container-high transition flex items-center gap-1.5 shadow-sm font-bold">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        Kembali
    </a>
</div>

<!-- Form Card -->
<div class="bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden max-w-3xl">
    <div class="p-6 border-b border-outline-variant bg-surface-container-low">
        <h3 class="font-headline-md text-headline-md text-on-surface">Form Registrasi Karyawan Baru</h3>
        <p class="text-body-md text-on-surface-variant">Buatkan profil login mobile untuk staff pembersih WashGo.</p>
    </div>

    <form action="{{ route('admin.karyawan.store') }}" method="POST" class="p-6 space-y-6">
        @csrf

        <div class="flex flex-col gap-2">
            <label for="name" class="text-label-sm font-label-sm text-on-surface-variant">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                placeholder="Contoh: Budi Santoso"
                class="p-3 bg-surface border {{ $errors->has('name') ? 'border-error' : 'border-outline-variant' }} rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none w-full transition-all">
            @error('name')<p class="text-xs text-error font-semibold mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col gap-2">
            <label for="email" class="text-label-sm font-label-sm text-on-surface-variant">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                placeholder="budi@washgo.com"
                class="p-3 bg-surface border {{ $errors->has('email') ? 'border-error' : 'border-outline-variant' }} rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none w-full transition-all">
            @error('email')<p class="text-xs text-error font-semibold mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col gap-2">
            <label for="phone" class="text-label-sm font-label-sm text-on-surface-variant">Nomor HP</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                placeholder="08xxxxxxxxxx"
                class="p-3 bg-surface border {{ $errors->has('phone') ? 'border-error' : 'border-outline-variant' }} rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none w-full transition-all">
            @error('phone')<p class="text-xs text-error font-semibold mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col gap-2">
            <label for="password" class="text-label-sm font-label-sm text-on-surface-variant">Password</label>
            <input type="password" id="password" name="password"
                placeholder="Minimal 6 karakter"
                class="p-3 bg-surface border {{ $errors->has('password') ? 'border-error' : 'border-outline-variant' }} rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none w-full transition-all">
            @error('password')<p class="text-xs text-error font-semibold mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col gap-2">
            <label for="password_confirmation" class="text-label-sm font-label-sm text-on-surface-variant">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                placeholder="Ulangi password"
                class="p-3 bg-surface border border-outline-variant rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none w-full transition-all">
            <p class="text-[11px] text-on-surface-variant mt-1">Password akan digunakan karyawan untuk login ke aplikasi mobile.</p>
        </div>

        <div class="flex gap-4 pt-4 border-t border-outline-variant">
            <button type="submit" class="bg-primary text-on-primary px-6 py-3 rounded-lg font-bold text-body-md hover:opacity-90 transition-all shadow-sm">
                Simpan Karyawan
            </button>
            <a href="{{ route('admin.karyawan.index') }}" class="bg-surface-container border border-outline-variant text-on-surface px-6 py-3 rounded-lg text-body-md hover:bg-surface-container-high transition-all font-bold">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection