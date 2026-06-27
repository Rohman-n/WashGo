@extends('layouts.admin')

@section('title', 'Peta Lokasi Pesanan')
@section('page-title', 'Peta Lokasi Pesanan')

@section('content')

<!-- Content Bento Grid -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter mb-6">
    
    <!-- Google Maps Card -->
    <div class="lg:col-span-8 bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden flex flex-col justify-between">
        <div class="p-6 border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-primary">map</span>
                <h3 class="font-headline-md text-headline-md text-on-surface">Peta Lokasi Cuci Mobil/Motor</h3>
            </div>
            <span class="text-xs text-on-surface-variant font-semibold bg-primary-fixed text-on-primary-fixed px-3 py-1 rounded-full">
                {{ $pesanan->count() }} pesanan aktif
            </span>
        </div>
        
        <div id="map" class="w-full h-[520px] bg-surface-container-low"></div>
        
        <div class="flex flex-wrap gap-4 p-6 border-t border-outline-variant bg-surface-container-low">
            <div class="flex items-center gap-2 text-label-sm">
                <div class="w-3.5 h-3.5 rounded-full" style="background:#e65100;"></div>
                <span class="text-on-surface-variant">Menunggu</span>
            </div>
            <div class="flex items-center gap-2 text-label-sm">
                <div class="w-3.5 h-3.5 rounded-full" style="background:#1565c0;"></div>
                <span class="text-on-surface-variant">Dikonfirmasi</span>
            </div>
            <div class="flex items-center gap-2 text-label-sm">
                <div class="w-3.5 h-3.5 rounded-full" style="background:#6a1b9a;"></div>
                <span class="text-on-surface-variant">Dalam Perjalanan</span>
            </div>
            <div class="flex items-center gap-2 text-label-sm">
                <div class="w-3.5 h-3.5 rounded-full" style="background:#00695c;"></div>
                <span class="text-on-surface-variant">Tiba</span>
            </div>
        </div>
    </div>
    
    <!-- Recent Orders Sidebar Card -->
    <div class="lg:col-span-4 bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden flex flex-col">
        <div class="p-6 border-b border-outline-variant bg-surface-container-low">
            <h3 class="font-headline-md text-headline-md text-on-surface">Pesanan Terbaru (20)</h3>
        </div>
        
        <div class="divide-y divide-outline-variant overflow-y-auto max-h-[520px]">
            @forelse($semuaPesanan as $p)
            <div class="p-4 cursor-pointer hover:bg-surface-container transition-all"
                 id="item-{{ $p->id }}"
                 onclick="focusMarker({{ $p->latitude }}, {{ $p->longitude }}, {{ $p->id }})">
                <div class="flex justify-between items-start mb-1">
                    <span class="text-sm font-bold text-primary">{{ $p->order_code }}</span>
                    <span class="badge-{{ $p->status }} text-[10px] px-2 py-0.5 rounded-full">{{ $p->label_status }}</span>
                </div>
                <p class="font-bold text-body-md text-on-surface leading-tight">{{ $p->pelanggan->name ?? '-' }}</p>
                <p class="text-label-sm text-on-surface-variant mt-1">{{ $p->paket->nama ?? '-' }}</p>
                <p class="text-sm font-bold text-on-surface mt-2">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</p>
            </div>
            @empty
            <div class="p-8 text-center text-on-surface-variant">
                <span class="material-symbols-outlined text-3xl mb-2 text-outline">inbox</span>
                <p>Belum ada pesanan</p>
            </div>
            @endforelse
        </div>
    </div>

</div>

@push('scripts')
{{-- Data pesanan untuk JavaScript --}}
<script>
    const pesananData = {!! $pesanan->map(function($p) {
        return [
            'id'        => $p->id,
            'code'      => $p->order_code,
            'pelanggan' => $p->pelanggan->name ?? '-',
            'paket'     => $p->paket->nama ?? '-',
            'karyawan'  => optional($p->karyawan)->name ?? 'Belum diassign',
            'harga'     => number_format($p->total_harga, 0, ',', '.'),
            'status'    => $p->status,
            'label'     => $p->label_status,
            'alamat'    => $p->alamat,
            'lat'       => (float) $p->latitude,
            'lng'       => (float) $p->longitude,
            'url'       => route('admin.pesanan.show', $p->id),
        ];
    })->toJson() !!};

    let map;
    let markers = {};
    let infoWindow;
    let activeItem = null;

    function initMap() {
        function getMarkerIcon(status) {
            const colors = {
                'pending':          '#e65100',
                'dikonfirmasi':     '#1565c0',
                'dalam_perjalanan': '#6a1b9a',
                'tiba':             '#00695c',
                'selesai':          '#2e7d32',
                'dibatalkan':       '#c62828',
            };

            const color = colors[status] || '#888';

            return {
                url: 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(`
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="50" viewBox="0 0 40 50">
                        <path d="M20 0C9 0 0 9 0 20c0 14 20 30 20 30s20-16 20-30C40 9 31 0 20 0z"
                            fill="${color}" stroke="white" stroke-width="2"/>
                        <circle cx="20" cy="20" r="12" fill="white"/>
                    </svg>
                `),
                scaledSize: new google.maps.Size(40, 50),
                anchor: new google.maps.Point(20, 50),
            };
        }

        // Default center: Indonesia or first order location
        const center = pesananData.length > 0
            ? { lat: pesananData[0].lat, lng: pesananData[0].lng }
            : { lat: -6.2, lng: 106.8 }; // Jakarta default fallback

        map = new google.maps.Map(document.getElementById('map'), {
            zoom: pesananData.length > 0 ? 14 : 11,
            center: center,
            mapTypeControl: false,
            streetViewControl: false,
            fullscreenControl: true,
            styles: [
                {
                    "featureType": "all",
                    "elementType": "geometry.fill",
                    "stylers": [{ "weight": "2.00" }]
                },
                {
                    "featureType": "all",
                    "elementType": "geometry.stroke",
                    "stylers": [{ "color": "#e0e3e5" }]
                },
                {
                    "featureType": "all",
                    "elementType": "labels.text.fill",
                    "stylers": [{ "color": "#004782" }]
                }
            ]
        });

        infoWindow = new google.maps.InfoWindow();

        // Buat marker untuk setiap pesanan
        pesananData.forEach(function(p) {
            const marker = new google.maps.Marker({
                position: { lat: p.lat, lng: p.lng },
                map: map,
                title: p.code,
                icon: getMarkerIcon(p.status),
                animation: google.maps.Animation.DROP, 
            });

            marker.addListener('click', function() {
                showInfo(marker, p);
            });

            markers[p.id] = marker;
        });

        // Fit bounds jika ada marker
        if (pesananData.length > 1) {
            const bounds = new google.maps.LatLngBounds();
            pesananData.forEach(p => bounds.extend({ lat: p.lat, lng: p.lng }));
            map.fitBounds(bounds);
        }
    }
    
    function showInfo(marker, p) {
        const content = `
            <div style="font-family:Inter,sans-serif;min-width:200px;padding:8px;">
                <div style="font-weight:700;font-size:14px;color:#004782;margin-bottom:6px;">${p.code}</div>
                <div style="font-size:12px;color:#191c1e;margin-bottom:2px;">👤 ${p.pelanggan}</div>
                <div style="font-size:12px;color:#191c1e;margin-bottom:2px;">📦 ${p.paket}</div>
                <div style="font-size:12px;color:#191c1e;margin-bottom:2px;">🧹 ${p.karyawan}</div>
                <div style="font-size:12px;color:#424751;margin-bottom:2px;max-width:180px;">📍 ${p.alamat}</div>
                <div style="font-size:12px;font-weight:700;color:#191c1e;margin-bottom:6px;">💰 Rp ${p.harga}</div>
                <a href="${p.url}" style="font-size:12px;color:#004782;font-weight:bold;text-decoration:none;display:inline-block;margin-top:4px;">
                    Lihat Detail →
                </a>
            </div>
        `;
        infoWindow.setContent(content);
        infoWindow.open(map, marker);
    }

    function focusMarker(lat, lng, id) {
        // Hapus active sebelumnya
        if (activeItem) {
            document.getElementById('item-' + activeItem)?.classList.remove('bg-surface-container-high');
        }

        // Set active baru
        activeItem = id;
        document.getElementById('item-' + id)?.classList.add('bg-surface-container-high');

        // Pan ke marker
        map.panTo({ lat: lat, lng: lng });
        map.setZoom(16);

        // Buka info window jika ada marker
        if (markers[id]) {
            const p = pesananData.find(p => p.id === id);
            if (p) showInfo(markers[id], p);
        }
    }
</script>

{{-- Load Google Maps API --}}
<script src="https://maps.googleapis.com/maps/api/js?key={{ $apiKey }}&callback=initMap" async defer></script>
@endpush

@endsection