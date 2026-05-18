@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Grafik Line — Pesanan 7 Hari
    const ctxLine = document.getElementById('lineChart').getContext('2d');
    new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: @json($weeklyLabels),
            datasets: [{
                label: 'Pesanan',
                data: @json($weeklyData),
                borderColor: '#1A56A0',
                backgroundColor: 'rgba(26,86,160,0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#1A56A0',
                pointRadius: 4,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 },
                    grid: { color: '#f0f0f0' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // Grafik Donut — Distribusi Paket
    const ctxDoughnut = document.getElementById('doughnutChart').getContext('2d');
    new Chart(ctxDoughnut, {
        type: 'doughnut',
        data: {
            labels: @json($packageDist->pluck('label')),
            datasets: [{
                data: @json($packageDist->pluck('total')),
                backgroundColor: [
                    '#1A56A0', '#0F7B6C', '#5B4DB8',
                    '#854F0B', '#c62828', '#00695c'
                ],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 16, font: { size: 12 } }
                }
            },
            cutout: '65%',
        }
    });
</script>
@endpush

@section('content')

{{-- 4 Metric Cards --}}
<div class="grid grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-xl p-5 border-l-4 border-[#1A56A0] shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Pesanan Hari Ini</p>
            <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center">
                <i class="fa-solid fa-receipt text-[#1A56A0] text-sm"></i>
            </div>
        </div>
        <p class="text-3xl font-bold text-[#072645]">{{ $todayOrders }}</p>
        <p class="text-xs text-gray-400 mt-1">Total pesanan masuk hari ini</p>
    </div>

    <div class="bg-white rounded-xl p-5 border-l-4 border-[#0F7B6C] shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Pesanan Aktif</p>
            <div class="w-9 h-9 bg-teal-50 rounded-lg flex items-center justify-center">
                <i class="fa-solid fa-spinner text-[#0F7B6C] text-sm"></i>
            </div>
        </div>
        <p class="text-3xl font-bold text-[#072645]">{{ $activeOrders }}</p>
        <p class="text-xs text-gray-400 mt-1">Sedang dalam proses</p>
    </div>

    <div class="bg-white rounded-xl p-5 border-l-4 border-[#5B4DB8] shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Karyawan Aktif</p>
            <div class="w-9 h-9 bg-purple-50 rounded-lg flex items-center justify-center">
                <i class="fa-solid fa-user-tie text-[#5B4DB8] text-sm"></i>
            </div>
        </div>
        <p class="text-3xl font-bold text-[#072645]">{{ $activeWorkers }}</p>
        <p class="text-xs text-gray-400 mt-1">Karyawan siap bertugas</p>
    </div>

    <div class="bg-white rounded-xl p-5 border-l-4 border-amber-600 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Pendapatan Hari Ini</p>
            <div class="w-9 h-9 bg-amber-50 rounded-lg flex items-center justify-center">
                <i class="fa-solid fa-money-bill-wave text-amber-600 text-sm"></i>
            </div>
        </div>
        <p class="text-3xl font-bold text-[#072645]">
            Rp {{ number_format($todayRevenue, 0, ',', '.') }}
        </p>
        <p class="text-xs text-gray-400 mt-1">Dari pesanan selesai</p>
    </div>
</div>

{{-- Grafik --}}
<div class="grid grid-cols-3 gap-6 mb-6">

    {{-- Line Chart --}}
    <div class="col-span-2 bg-white rounded-xl p-6 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-[#072645]">Pesanan 7 Hari Terakhir</h3>
            <span class="text-xs text-gray-400">{{ now()->subDays(6)->format('d M') }} — {{ now()->format('d M Y') }}</span>
        </div>
        <canvas id="lineChart" height="100"></canvas>
    </div>

    {{-- Doughnut Chart --}}
    <div class="bg-white rounded-xl p-6 shadow-sm">
        <h3 class="font-semibold text-[#072645] mb-4">Distribusi Paket</h3>
        @if($packageDist->isEmpty())
            <div class="flex flex-col items-center justify-center h-48 text-gray-400">
                <i class="fa-solid fa-chart-pie text-3xl mb-2"></i>
                <p class="text-sm">Belum ada data</p>
            </div>
        @else
            <canvas id="doughnutChart" height="200"></canvas>
        @endif
    </div>
</div>

{{-- Tabel Pesanan Terbaru --}}
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
        <h3 class="font-semibold text-[#072645]">Pesanan Terbaru</h3>
        <a href="{{ route('admin.pesanan.index') }}"
           class="text-xs bg-[#1A56A0] text-white px-4 py-2 rounded-lg hover:bg-blue-800 transition">
            Lihat Semua
        </a>
    </div>
    <table class="w-full">
        <thead>
            <tr class="bg-gray-50 text-xs text-gray-400 uppercase tracking-wide">
                <th class="px-6 py-3 text-left">No. Order</th>
                <th class="px-6 py-3 text-left">Pelanggan</th>
                <th class="px-6 py-3 text-left">Karyawan</th>
                <th class="px-6 py-3 text-left">Paket</th>
                <th class="px-6 py-3 text-left">Total</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($pesananTerbaru as $p)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 text-sm font-semibold text-[#1A56A0]">
                    {{ $p->order_code }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-700">
                    {{ $p->pelanggan->name ?? '-' }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-700">
                    {{ $p->karyawan->name ?? '-' }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-700">
                    {{ $p->paket->nama ?? '-' }}
                </td>
                <td class="px-6 py-4 text-sm font-semibold text-gray-800">
                    Rp {{ number_format($p->total_harga, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4">
                    <span class="badge-{{ $p->status }}">
                        {{ $p->label_status }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <a href="{{ route('admin.pesanan.show', $p) }}"
                       class="text-xs bg-blue-50 text-[#1A56A0] px-3 py-1.5 rounded-lg hover:bg-blue-100 transition">
                        Detail
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                    <i class="fa-solid fa-inbox text-3xl mb-2 block"></i>
                    Belum ada pesanan
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection