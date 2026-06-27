@extends('layouts.admin')

@section('title', 'Laporan Analitik')
@section('page-title', 'Laporan Analitik')

@section('content')

<!-- Header & Global Filters -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
    <div>
        <h2 class="font-headline-lg text-headline-lg text-primary">Analisis & Laporan</h2>
        <p class="text-body-md text-on-surface-variant">Pantau performa pendapatan, rincian paket, dan pertumbuhan bisnis Anda.</p>
    </div>
    
    <div class="flex flex-wrap items-center gap-3">
        <div class="flex items-center bg-white border border-outline-variant rounded-lg px-3 py-2 shadow-sm">
            <span class="material-symbols-outlined text-on-surface-variant mr-2">calendar_today</span>
            <span class="font-body-md text-body-md text-on-surface pr-4 border-r border-outline-variant mr-4">
                {{ now()->subDays(30)->translatedFormat('d M Y') }} - {{ now()->translatedFormat('d M Y') }}
            </span>
            <button class="text-primary font-bold font-label-sm text-label-sm hover:underline">Ubah</button>
        </div>
        <div class="flex gap-2">
            <button onclick="window.print()" class="flex items-center gap-2 px-4 py-2 bg-white border border-outline-variant rounded-lg text-on-surface font-label-sm text-label-sm hover:bg-surface-container transition-colors shadow-sm">
                <span class="material-symbols-outlined text-primary">picture_as_pdf</span>
                PDF
            </button>
            <button onclick="alert('Mengekspor data ke Excel...')" class="flex items-center gap-2 px-4 py-2 bg-white border border-outline-variant rounded-lg text-on-surface font-label-sm text-label-sm hover:bg-surface-container transition-colors shadow-sm">
                <span class="material-symbols-outlined text-primary">table_chart</span>
                Excel
            </button>
        </div>
    </div>
</div>

<!-- Tabs -->
<div class="border-b border-outline-variant overflow-x-auto mb-6">
    <div class="flex gap-8">
        <a href="{{ route('admin.laporan.index') }}" class="px-1 py-4 border-b-2 border-primary text-primary font-bold font-label-sm text-label-sm whitespace-nowrap">Pendapatan</a>
        <a href="{{ route('admin.pesanan.index') }}" class="px-1 py-4 border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm transition-colors whitespace-nowrap">Pesanan</a>
        <a href="{{ route('admin.karyawan.index') }}" class="px-1 py-4 border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm transition-colors whitespace-nowrap">Karyawan</a>
        <a href="{{ route('admin.pelanggan.index') }}" class="px-1 py-4 border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm transition-colors whitespace-nowrap">Pelanggan</a>
    </div>
</div>

<!-- Bento Grid Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-6">
    <!-- Card 1 -->
    <div class="bg-white p-6 rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-4">
            <div class="p-2 bg-primary-fixed rounded-lg text-primary">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">payments</span>
            </div>
            <span class="flex items-center text-green-600 bg-green-50 px-2 py-1 rounded-full font-label-sm text-[10px]">
                <span class="material-symbols-outlined text-[14px] mr-1">trending_up</span>
                +12.5%
            </span>
        </div>
        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Total Pendapatan</p>
        <h3 class="font-headline-lg text-headline-lg text-on-surface">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
    </div>
    
    <!-- Card 2 -->
    <div class="bg-white p-6 rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-4">
            <div class="p-2 bg-secondary-fixed rounded-lg text-secondary">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">analytics</span>
            </div>
            <span class="flex items-center text-green-600 bg-green-50 px-2 py-1 rounded-full font-label-sm text-[10px]">
                <span class="material-symbols-outlined text-[14px] mr-1">trending_up</span>
                +4.2%
            </span>
        </div>
        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Rata-rata Harian</p>
        <h3 class="font-headline-lg text-headline-lg text-on-surface">Rp {{ number_format($avgDailyRevenue, 0, ',', '.') }}</h3>
    </div>
    
    <!-- Card 3 -->
    <div class="bg-white p-6 rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-4">
            <div class="p-2 bg-tertiary-fixed rounded-lg text-tertiary">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">insights</span>
            </div>
            <span class="flex items-center text-primary bg-primary-fixed/20 px-2 py-1 rounded-full font-label-sm text-[10px]">
                Target 85%
            </span>
        </div>
        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Pertumbuhan (MoM)</p>
        <h3 class="font-headline-lg text-headline-lg text-on-surface">{{ $growthRate }}%</h3>
    </div>
</div>

<!-- Charts & Breakdowns Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter mb-6">
    <!-- Daily Trend Pure CSS Chart -->
    <div class="lg:col-span-2 bg-white p-gutter rounded-xl border border-outline-variant shadow-sm flex flex-col">
        <div class="flex justify-between items-center mb-8">
            <h4 class="font-headline-md text-headline-md text-on-surface">Tren Pendapatan Harian</h4>
            <select class="bg-surface-container-low border border-outline-variant rounded px-2 py-1 font-label-sm text-label-sm outline-none focus:ring-1 focus:ring-primary">
                <option>7 Hari Terakhir</option>
                <option>30 Hari Terakhir</option>
            </select>
        </div>
        
        <div class="flex-1 min-h-[320px] flex items-end gap-4 px-2">
            @foreach($dailyTrends as $trend)
            <div class="flex-1 flex flex-col items-center gap-2 group">
                <div class="w-full bg-primary/15 group-hover:bg-primary/30 rounded-t transition-all relative" style="height: {{ $trend['height'] }}%;">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-on-surface text-white text-[10px] py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-10">
                        Rp {{ number_format($trend['revenue']/1000, 0, ',', '.') }}K
                    </div>
                </div>
                <span class="font-label-sm text-[10px] text-on-surface-variant">{{ $trend['day'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
    
    <!-- Package Portion Breakdown -->
    <div class="bg-white p-gutter rounded-xl border border-outline-variant shadow-sm">
        <h4 class="font-headline-md text-headline-md text-on-surface mb-6">Porsi Paket Layanan</h4>
        
        <div class="space-y-6">
            @foreach($packages as $pkg)
            <div class="space-y-2">
                <div class="flex justify-between font-label-sm text-label-sm">
                    <span class="text-on-surface">{{ $pkg['nama'] }}</span>
                    <span class="text-primary font-bold">Rp {{ number_format($pkg['total']/1000, 0, ',', '.') }}K ({{ $pkg['percentage'] }}%)</span>
                </div>
                <div class="h-2 w-full bg-surface-container rounded-full overflow-hidden">
                    <div class="h-full bg-primary rounded-full" style="width: {{ $pkg['percentage'] }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-8 p-4 bg-surface-container-low rounded-lg border border-dashed border-outline">
            <p class="font-label-sm text-label-sm text-on-surface-variant">Insights:</p>
            <p class="font-body-md text-body-md text-on-surface mt-1 italic">
                "Paket layanan Premium Wash berkontribusi paling tinggi terhadap total pendapatan WashGo bulan ini."
            </p>
        </div>
    </div>
</div>

<!-- Period Details Table -->
<div class="bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden mb-6">
    <div class="p-6 border-b border-outline-variant flex justify-between items-center">
        <h4 class="font-headline-md text-headline-md text-on-surface">Rincian Pendapatan Berkala</h4>
        <a href="{{ route('admin.laporan.rincian') }}" class="text-primary font-bold font-label-sm text-label-sm flex items-center gap-1 hover:underline">
            Lihat Semua
            <span class="material-symbols-outlined text-[16px]">open_in_new</span>
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                    <th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jumlah Pesanan</th>
                    <th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Layanan Terpopuler</th>
                    <th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Rata-rata Tiket</th>
                    <th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Total Pendapatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($periodicDetails as $row)
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="px-6 py-4 font-body-md text-body-md text-on-surface">
                        {{ \Carbon\Carbon::parse($row['date'])->translatedFormat('d M Y') }}
                    </td>
                    <td class="px-6 py-4 font-body-md text-body-md text-on-surface">
                        {{ $row['total_orders'] }} Pesanan
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 bg-primary-fixed text-on-primary-fixed font-label-sm text-[11px] rounded font-semibold">
                            {{ $row['popular_package'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-data-mono text-data-mono text-on-surface-variant">
                        Rp {{ number_format($row['avg_ticket'], 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 font-body-md text-body-md text-on-surface text-right font-bold">
                        Rp {{ number_format($row['total_revenue'], 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-3xl mb-2 block text-outline">inbox</span>
                        Belum ada rincian data pendapatan untuk periode ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
