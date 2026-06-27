@extends('layouts.admin')

@section('title', 'Tambah Paket')
@section('page-title', 'Tambah Paket')

@section('content')

<!-- Header bar -->
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.paket.index') }}" class="bg-surface-container border border-outline-variant text-on-surface px-4 py-2 rounded-lg text-body-md hover:bg-surface-container-high transition flex items-center gap-1.5 shadow-sm font-bold">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        Kembali
    </a>
</div>

<!-- Form Card -->
<div class="bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden max-w-3xl">
    <div class="p-6 border-b border-outline-variant bg-surface-container-low">
        <h3 class="font-headline-md text-headline-md text-on-surface">Tambah Paket Layanan Baru</h3>
        <p class="text-body-md text-on-surface-variant">Buat kategori cuci mobil/motor baru beserta tarif dasar dan estimasi waktu.</p>
    </div>

    <form action="{{ route('admin.paket.store') }}" method="POST" class="p-6 space-y-6">
        @csrf

        <div class="flex flex-col gap-2">
            <label for="nama" class="text-label-sm font-label-sm text-on-surface-variant">Nama Paket</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                placeholder="Contoh: Cuci Motor Reguler"
                class="p-3 bg-surface border {{ $errors->has('nama') ? 'border-error' : 'border-outline-variant' }} rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none w-full transition-all">
            @error('nama')<p class="text-xs text-error font-semibold mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="flex flex-col gap-2">
                <label for="tipe_kendaraan" class="text-label-sm font-label-sm text-on-surface-variant">Tipe Kendaraan</label>
                <select id="tipe_kendaraan" name="tipe_kendaraan"
                    class="p-3 bg-surface border {{ $errors->has('tipe_kendaraan') ? 'border-error' : 'border-outline-variant' }} rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none w-full transition-all">
                    <option value="">-- Pilih tipe --</option>
                    <option value="motor" {{ old('tipe_kendaraan') === 'motor' ? 'selected' : '' }}>Motor</option>
                    <option value="mobil" {{ old('tipe_kendaraan') === 'mobil' ? 'selected' : '' }}>Mobil</option>
                    <option value="keduanya" {{ old('tipe_kendaraan') === 'keduanya' ? 'selected' : '' }}>Motor & Mobil</option>
                </select>
                @error('tipe_kendaraan')<p class="text-xs text-error font-semibold mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="durasi_menit" class="text-label-sm font-label-sm text-on-surface-variant">Durasi (menit)</label>
                <input type="number" id="durasi_menit" name="durasi_menit"
                    value="{{ old('durasi_menit', 30) }}" min="1"
                    class="p-3 bg-surface border {{ $errors->has('durasi_menit') ? 'border-error' : 'border-outline-variant' }} rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none w-full transition-all">
                @error('durasi_menit')<p class="text-xs text-error font-semibold mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex flex-col gap-2">
            <label for="harga" class="text-label-sm font-label-sm text-on-surface-variant">Harga (Rp)</label>
            <input type="number" id="harga" name="harga"
                value="{{ old('harga') }}" min="0" placeholder="Contoh: 25000"
                class="p-3 bg-surface border {{ $errors->has('harga') ? 'border-error' : 'border-outline-variant' }} rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none w-full transition-all">
            @error('harga')<p class="text-xs text-error font-semibold mt-1">{{ $message }}</p>@enderror
            <p class="text-[11px] text-on-surface-variant mt-1">Masukkan harga dalam Rupiah tanpa titik atau koma.</p>
        </div>

        <div class="flex flex-col gap-2">
            <label for="deskripsi" class="text-label-sm font-label-sm text-on-surface-variant">Deskripsi <span class="text-outline font-normal">(opsional)</span></label>
            <textarea id="deskripsi" name="deskripsi" placeholder="Contoh: Termasuk cuci bodi, lap kering, dan semir ban"
                class="p-3 bg-surface border border-outline-variant rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none w-full min-h-[100px] transition-all">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="flex gap-4 pt-4 border-t border-outline-variant">
            <button type="submit" class="bg-primary text-on-primary px-6 py-3 rounded-lg font-bold text-body-md hover:opacity-90 transition-all shadow-sm">
                Simpan Paket
            </button>
            <a href="{{ route('admin.paket.index') }}" class="bg-surface-container border border-outline-variant text-on-surface px-6 py-3 rounded-lg text-body-md hover:bg-surface-container-high transition-all font-bold">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection