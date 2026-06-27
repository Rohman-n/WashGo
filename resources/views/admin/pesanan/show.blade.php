@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan')

@section('content')

<!-- Header bar -->
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.pesanan.index') }}" class="bg-surface-container border border-outline-variant text-on-surface px-4 py-2 rounded-lg text-body-md hover:bg-surface-container-high transition flex items-center gap-1.5 shadow-sm font-bold">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        Kembali
    </a>
</div>

<!-- Update Status Bar Card -->
<div class="bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden mb-6">
    <div class="p-6 border-b border-outline-variant bg-surface-container-low">
        <h3 class="font-headline-md text-headline-md text-on-surface">Update Status Pesanan & Penugasan Karyawan</h3>
    </div>
    
    <div class="p-6 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="flex items-center gap-4 flex-wrap">
            <div>
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Status Saat Ini</p>
                <span class="badge-{{ $pesanan->status }} text-xs inline-block">
                    {{ $pesanan->label_status }}
                </span>
            </div>
            
            <div class="text-2xl text-outline-variant hidden md:block">→</div>
            
            <form action="{{ route('admin.pesanan.updateStatus', $pesanan) }}" method="POST" class="flex flex-wrap items-end gap-4 w-full md:w-auto">
                @csrf
                
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-on-surface-variant">Pilih Status Baru</label>
                    <select name="status" class="p-2.5 bg-surface border border-outline-variant rounded-lg text-body-md focus:border-primary focus:ring-1 focus:ring-primary w-48 outline-none">
                        <option value="pending"           {{ $pesanan->status === 'pending'           ? 'selected' : '' }}>Menunggu</option>
                        <option value="dikonfirmasi"      {{ $pesanan->status === 'dikonfirmasi'      ? 'selected' : '' }}>Dikonfirmasi</option>
                        <option value="dalam_perjalanan"  {{ $pesanan->status === 'dalam_perjalanan'  ? 'selected' : '' }}>Dalam Perjalanan</option>
                        <option value="tiba"              {{ $pesanan->status === 'tiba'              ? 'selected' : '' }}>Tiba di Lokasi</option>
                        <option value="selesai"           {{ $pesanan->status === 'selesai'           ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan"        {{ $pesanan->status === 'dibatalkan'        ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-on-surface-variant">Petugas Karyawan</label>
                    <select name="karyawan_id" class="p-2.5 bg-surface border border-outline-variant rounded-lg text-body-md focus:border-primary focus:ring-1 focus:ring-primary w-56 outline-none">
                        <option value="">-- Pilih karyawan --</option>
                        @foreach($karyawan as $k)
                            <option value="{{ $k->id }}" {{ $pesanan->karyawan_id === $k->id ? 'selected' : '' }}>
                                {{ $k->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <button type="submit" class="bg-primary text-on-primary px-6 py-2.5 rounded-lg font-bold text-body-md hover:opacity-90 transition shadow-sm">
                    Perbarui
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Bento Grid Layout -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter mb-6">
    
    <!-- Info Pesanan Card -->
    <div class="bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden p-6">
        <h3 class="font-headline-md text-headline-md text-on-surface pb-4 border-b border-outline-variant mb-6">Informasi Pesanan</h3>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Kode Pesanan</p>
                <p class="text-body-md text-primary font-bold">{{ $pesanan->order_code }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Paket Layanan</p>
                <p class="text-body-md text-on-surface font-semibold">{{ $pesanan->paket->nama ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Harga Dasar</p>
                <p class="text-body-md text-on-surface font-bold">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Tipe Pemesanan</p>
                <span class="px-2 py-0.5 {{ $pesanan->tipe === 'on_demand' ? 'bg-blue-50 text-blue-700' : 'bg-purple-50 text-purple-700' }} font-label-sm text-[10px] rounded font-bold uppercase mt-1 inline-block">
                    {{ $pesanan->tipe === 'on_demand' ? 'On-Demand (Langsung)' : 'Terjadwal' }}
                </span>
            </div>
            @if($pesanan->scheduled_at)
            <div>
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Jadwal Pembersihan</p>
                <p class="text-body-md text-on-surface font-data-mono text-data-mono">{{ $pesanan->scheduled_at->format('d M Y H:i') }}</p>
            </div>
            @endif
            <div>
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Waktu Pemesanan</p>
                <p class="text-body-md text-on-surface font-data-mono text-data-mono">{{ $pesanan->created_at->format('d M Y H:i') }}</p>
            </div>
        </div>
        
        @if($pesanan->catatan)
        <div class="mt-4 pt-4 border-t border-outline-variant">
            <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Catatan Pelanggan</p>
            <p class="text-body-md text-on-surface italic">"{{ $pesanan->catatan }}"</p>
        </div>
        @endif
    </div>

    <!-- Pelanggan & Karyawan Card -->
    <div class="bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden p-6">
        <h3 class="font-headline-md text-headline-md text-on-surface pb-4 border-b border-outline-variant mb-6">Pelanggan & Petugas Karyawan</h3>
        
        <div class="space-y-4">
            <div class="flex items-center gap-3 pb-3 border-b border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold">
                    {{ strtoupper(substr($pesanan->pelanggan->name ?? 'P', 0, 1)) }}
                </div>
                <div>
                    <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Nama Pelanggan</p>
                    <p class="text-body-md text-on-surface font-bold">{{ $pesanan->pelanggan->name ?? '-' }}</p>
                    <p class="text-xs text-on-surface-variant">{{ $pesanan->pelanggan->email ?? '-' }} | {{ $pesanan->pelanggan->phone ?? '-' }}</p>
                </div>
            </div>
            
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-bold">
                    {{ strtoupper(substr($pesanan->karyawan->name ?? 'K', 0, 1)) }}
                </div>
                <div>
                    <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Karyawan Bertugas</p>
                    <p class="text-body-md text-on-surface font-bold">{{ $pesanan->karyawan->name ?? 'Belum ditugaskan' }}</p>
                    @if($pesanan->selesai_at)
                    <p class="text-xs text-green-600 font-bold mt-0.5">Selesai pada: {{ $pesanan->selesai_at->format('d M Y H:i') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Lokasi & Map Card -->
<div class="bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden mb-6">
    <div class="p-6 border-b border-outline-variant bg-surface-container-low flex justify-between items-center">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-primary">pin_drop</span>
            <h3 class="font-headline-md text-headline-md text-on-surface">Lokasi Pelanggan</h3>
        </div>
        <a href="https://maps.google.com/?q={{ $pesanan->latitude }},{{ $pesanan->longitude }}"
            target="_blank"
            class="bg-primary text-on-primary px-4 py-2 rounded-lg font-bold text-body-md hover:opacity-90 transition flex items-center gap-1.5 shadow-sm">
            <span class="material-symbols-outlined text-[18px]">open_in_new</span>
            Buka di Google Maps
        </a>
    </div>
    
    <div class="p-6">
        <div class="mb-4">
            <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Alamat Pengantaran / Penjemputan</p>
            <p class="text-body-md text-on-surface font-bold">{{ $pesanan->alamat }}</p>
            <p class="text-xs text-on-surface-variant mt-1">Koordinat: {{ $pesanan->latitude }}, {{ $pesanan->longitude }}</p>
        </div>
        
        <div id="map" class="w-full h-[360px] bg-surface-container rounded-xl overflow-hidden border border-outline-variant"></div>
    </div>
</div>

@push('scripts')
<script>
    function initMap() {
        const lokasi = {
            lat: {{ $pesanan->latitude }},
            lng: {{ $pesanan->longitude }}
        };

        const map = new google.maps.Map(document.getElementById('map'), {
            zoom: 16,
            center: lokasi,
            mapTypeControl: false,
            streetViewControl: false,
            fullscreenControl: true,
        });

        // Marker lokasi pelanggan
        const marker = new google.maps.Marker({
            position: lokasi,
            map: map,
            title: '{{ $pesanan->pelanggan->name ?? "Pelanggan" }}',
            animation: google.maps.Animation.DROP,
        });

        // Info window
        const infoWindow = new google.maps.InfoWindow({
            content: `
                <div style="font-family:Inter,sans-serif;padding:6px;min-width:180px;">
                    <div style="font-weight:700;font-size:13px;color:#004782;margin-bottom:4px;">
                        {{ $pesanan->pelanggan->name ?? '-' }}
                    </div>
                    <div style="font-size:12px;color:#191c1e;margin-bottom:4px;">
                        {{ $pesanan->alamat }}
                    </div>
                    <div style="font-size:11px;color:#424751;">
                        Pesanan: <strong>{{ $pesanan->order_code }}</strong>
                    </div>
                </div>
            `
        });

        // Buka info window otomatis
        infoWindow.open(map, marker);

        marker.addListener('click', function() {
            infoWindow.open(map, marker);
        });
    }
</script>

<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMap" async defer></script>
@endpush

@endsection