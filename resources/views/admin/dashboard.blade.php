@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Premium Chart Config
    document.addEventListener("DOMContentLoaded", function() {
        const ctxLine = document.getElementById('lineChart').getContext('2d');
        const primaryColor = '#004782';
        const secondaryColor = '#00668a';

        // Gradient for chart background
        const gradient = ctxLine.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(0, 71, 130, 0.25)');
        gradient.addColorStop(1, 'rgba(0, 71, 130, 0.00)');

        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: @json($weeklyLabels),
                datasets: [{
                    label: 'Pesanan',
                    data: @json($weeklyData),
                    borderColor: primaryColor,
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: primaryColor,
                    pointHoverBackgroundColor: '#ffffff',
                    pointHoverBorderColor: primaryColor,
                    pointHoverBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, color: '#424751', font: { family: 'Inter', size: 11 } },
                        grid: { color: '#eceef0' }
                    },
                    x: {
                        ticks: { color: '#424751', font: { family: 'Inter', size: 11 } },
                        grid: { display: false }
                    }
                }
            }
        });

        // Donut Chart
        const ctxDoughnut = document.getElementById('doughnutChart').getContext('2d');
        new Chart(ctxDoughnut, {
            type: 'doughnut',
            data: {
                labels: @json($packageDist->pluck('label')),
                datasets: [{
                    data: @json($packageDist->pluck('total')),
                    backgroundColor: [
                        '#004782', '#00668a', '#38475c',
                        '#4f5f75', '#a4c9ff', '#7bd0ff'
                    ],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 16, font: { family: 'Inter', size: 11 }, boxWidth: 12 }
                    }
                },
                cutout: '70%',
            }
        });
    });
</script>
@endpush

@section('content')

<!-- Header & Quick Actions -->
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
    <div>
        <h2 class="font-headline-lg text-headline-lg text-primary">Ringkasan Operasional</h2>
        <p class="text-on-surface-variant font-body-lg text-body-lg">Data real-time untuk performa operasional WashGo hari ini.</p>
    </div>
    <a href="{{ route('admin.pesanan.index') }}" class="bg-primary text-on-primary px-6 py-2.5 rounded-lg font-bold flex items-center gap-2 hover:opacity-90 active:scale-95 transition-all shadow-sm">
        <span class="material-symbols-outlined">add</span>
        Buat Pesanan Baru
    </a>
</div>

<!-- 4 Metric Cards (Bento Style) -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-gutter mb-gutter">
    
    <!-- Total Orders -->
    <div class="bg-white p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col justify-between h-36 hover:border-primary/30 transition-all hover:shadow-md">
        <div class="flex justify-between items-start">
            <span class="text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Total Pesanan</span>
            <span class="p-2 bg-primary/10 text-primary rounded-lg">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">shopping_cart</span>
            </span>
        </div>
        <div>
            <h3 class="text-headline-lg font-headline-lg leading-none text-on-surface">{{ $todayOrders }}</h3>
            <p class="text-[12px] text-primary mt-1 flex items-center font-bold">
                <span class="material-symbols-outlined text-[14px] mr-1">trending_up</span> +12% vs Kemarin
            </p>
        </div>
    </div>

    <!-- Active Orders -->
    <div class="bg-white p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col justify-between h-36 hover:border-primary/30 transition-all hover:shadow-md">
        <div class="flex justify-between items-start">
            <span class="text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Pesanan Aktif</span>
            <span class="p-2 bg-secondary/10 text-secondary rounded-lg">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">local_laundry_service</span>
            </span>
        </div>
        <div>
            <h3 class="text-headline-lg font-headline-lg leading-none text-on-surface">{{ $activeOrders }}</h3>
            <p class="text-[12px] text-on-surface-variant mt-1">Dalam proses pengerjaan</p>
        </div>
    </div>

    <!-- Active Workers -->
    <div class="bg-white p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col justify-between h-36 hover:border-primary/30 transition-all hover:shadow-md">
        <div class="flex justify-between items-start">
            <span class="text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Karyawan Aktif</span>
            <span class="p-2 bg-tertiary-fixed text-tertiary rounded-lg">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">person_check</span>
            </span>
        </div>
        <div>
            <h3 class="text-headline-lg font-headline-lg leading-none text-on-surface">{{ $activeWorkers }}</h3>
            <p class="text-[12px] text-on-surface-variant mt-1">Staff bertugas saat ini</p>
        </div>
    </div>

    <!-- Today Revenue -->
    <div class="bg-white p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col justify-between h-36 hover:border-primary/30 transition-all hover:shadow-md">
        <div class="flex justify-between items-start">
            <span class="text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Pendapatan</span>
            <span class="p-2 bg-green-50 text-green-700 rounded-lg">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">payments</span>
            </span>
        </div>
        <div>
            <h3 class="text-[22px] font-headline-lg leading-none text-on-surface">Rp {{ number_format($todayRevenue/1000, 0, ',', '.') }}K</h3>
            <p class="text-[12px] text-green-600 mt-1 flex items-center font-bold">
                <span class="material-symbols-outlined text-[14px] mr-1">check_circle</span> Target harian tercapai
            </p>
        </div>
    </div>

</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter mb-gutter">
    
    <!-- Line Chart: Trends -->
    <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col justify-between">
        <div class="flex justify-between items-center mb-6">
            <h4 class="font-headline-md text-headline-md text-on-surface">Pesanan 7 Hari Terakhir</h4>
            <span class="text-xs text-on-surface-variant bg-surface-container px-3 py-1.5 rounded-lg">
                {{ now()->subDays(6)->format('d M') }} — {{ now()->format('d M Y') }}
            </span>
        </div>
        <div class="h-[280px] w-full relative">
            <canvas id="lineChart"></canvas>
        </div>
    </div>

    <!-- Doughnut Chart: Distribution -->
    <div class="bg-white p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col justify-between">
        <h4 class="font-headline-md text-headline-md text-on-surface mb-6">Distribusi Paket</h4>
        <div class="h-[280px] w-full relative">
            @if($packageDist->isEmpty())
                <div class="flex flex-col items-center justify-center h-full text-on-surface-variant">
                    <span class="material-symbols-outlined text-3xl mb-2 text-outline">pie_chart</span>
                    <p class="text-sm">Belum ada data distribusi</p>
                </div>
            @else
                <canvas id="doughnutChart"></canvas>
            @endif
        </div>
    </div>

</div>

<!-- Recent Orders Table -->
<div class="bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
        <h3 class="font-headline-md text-headline-md text-on-surface">Pesanan Terbaru</h3>
        <a href="{{ route('admin.pesanan.index') }}"
           class="text-xs bg-primary text-on-primary px-4 py-2 rounded-lg hover:opacity-90 transition font-bold shadow-sm">
            Lihat Semua
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr class="text-xs text-on-surface-variant uppercase tracking-wider">
                    <th class="px-6 py-4">No. Order</th>
                    <th class="px-6 py-4">Pelanggan</th>
                    <th class="px-6 py-4">Karyawan</th>
                    <th class="px-6 py-4">Paket</th>
                    <th class="px-6 py-4">Total</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($pesananTerbaru as $p)
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="px-6 py-4 text-sm font-semibold text-primary">
                        {{ $p->order_code }}
                    </td>
                    <td class="px-6 py-4 text-sm text-on-surface">
                        {{ $p->pelanggan->name ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-on-surface">
                        {{ $p->karyawan->name ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-on-surface-variant">
                        {{ $p->paket->nama ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-on-surface">
                        Rp {{ number_format($p->total_harga, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="badge-{{ $p->status }}">
                            {{ $p->label_status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('admin.pesanan.show', $p) }}"
                           class="text-xs bg-primary-fixed text-on-primary-fixed px-3 py-1.5 rounded-lg hover:bg-primary-container/20 font-bold transition">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-3xl mb-2 block text-outline">inbox</span>
                        Belum ada pesanan masuk
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection