@extends('layouts.admin')

@section('title', 'Semua Rincian Pendapatan')
@section('page-title', 'Rincian Pendapatan')

@section('content')
<div class="mb-6 flex items-center gap-4">
    <a href="{{ route('admin.laporan.index') }}" class="p-2 rounded-full hover:bg-surface-container text-on-surface-variant transition-colors flex items-center">
        <span class="material-symbols-outlined">arrow_back</span>
    </a>
    <h2 class="font-headline-lg text-headline-lg text-primary">Rincian Pendapatan Harian</h2>
</div>

<div class="bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden mb-6">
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
                        {{ $row['total_orders'] }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-container/20 text-primary">
                            {{ $row['popular_package'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-body-md text-body-md text-on-surface">
                        Rp {{ number_format($row['avg_ticket'], 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 font-body-md text-body-md text-on-surface font-bold text-right">
                        Rp {{ number_format($row['total_revenue'], 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-on-surface-variant">
                        Belum ada data pendapatan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t border-outline-variant flex justify-center">
        {{ $periodicDetails->links() }}
    </div>
</div>
@endsection
