@extends('layouts.admin')

@section('title', 'Monitor Pesanan')
@section('page-title', 'Monitor Pesanan')

@section('content')

<!-- Filter Status Bar -->
<div class="flex flex-wrap gap-2 mb-6">
    <a href="{{ route('admin.pesanan.index') }}"
       class="px-4 py-2 rounded-full text-label-sm text-label-sm font-semibold transition shadow-sm
       {{ !$status ? 'bg-primary text-on-primary' : 'bg-white text-on-surface border border-outline-variant hover:border-primary' }}">
        Semua
    </a>
    
    <a href="{{ route('admin.pesanan.index', ['status' => 'pending']) }}"
       class="px-4 py-2 rounded-full text-label-sm text-label-sm font-semibold transition shadow-sm
       {{ $status === 'pending' ? 'bg-orange-500 text-white' : 'bg-white text-on-surface border border-outline-variant hover:border-orange-500' }}">
        Menunggu
    </a>

    <a href="{{ route('admin.pesanan.index', ['status' => 'dikonfirmasi']) }}"
       class="px-4 py-2 rounded-full text-label-sm text-label-sm font-semibold transition shadow-sm
       {{ $status === 'dikonfirmasi' ? 'bg-blue-600 text-white' : 'bg-white text-on-surface border border-outline-variant hover:border-blue-600' }}">
        Dikonfirmasi
    </a>

    <a href="{{ route('admin.pesanan.index', ['status' => 'dalam_perjalanan']) }}"
       class="px-4 py-2 rounded-full text-label-sm text-label-sm font-semibold transition shadow-sm
       {{ $status === 'dalam_perjalanan' ? 'bg-purple-600 text-white' : 'bg-white text-on-surface border border-outline-variant hover:border-purple-600' }}">
        Dalam Perjalanan
    </a>

    <a href="{{ route('admin.pesanan.index', ['status' => 'tiba']) }}"
       class="px-4 py-2 rounded-full text-label-sm text-label-sm font-semibold transition shadow-sm
       {{ $status === 'tiba' ? 'bg-teal-600 text-white' : 'bg-white text-on-surface border border-outline-variant hover:border-teal-600' }}">
        Tiba
    </a>

    <a href="{{ route('admin.pesanan.index', ['status' => 'selesai']) }}"
       class="px-4 py-2 rounded-full text-label-sm text-label-sm font-semibold transition shadow-sm
       {{ $status === 'selesai' ? 'bg-green-600 text-white' : 'bg-white text-on-surface border border-outline-variant hover:border-green-600' }}">
        Selesai
    </a>

    <a href="{{ route('admin.pesanan.index', ['status' => 'dibatalkan']) }}"
       class="px-4 py-2 rounded-full text-label-sm text-label-sm font-semibold transition shadow-sm
       {{ $status === 'dibatalkan' ? 'bg-red-600 text-white' : 'bg-white text-on-surface border border-outline-variant hover:border-red-600' }}">
        Dibatalkan
    </a>
</div>

<!-- Header Card & Search -->
<div class="bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden mb-6">
    <div class="p-6 border-b border-outline-variant flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-surface-container-low">
        <div>
            <h3 class="font-headline-md text-headline-md text-on-surface">Daftar Pesanan ({{ $pesanan->total() }})</h3>
            <p class="text-body-md text-on-surface-variant">Monitor status pencucian mobil/motor, petugas karyawan terdekat, serta rincian pembayaran.</p>
        </div>
        
        <form action="{{ route('admin.pesanan.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto max-w-md">
            @if($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="relative flex-1 md:w-64">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input name="search" value="{{ $search }}" class="w-full pl-10 pr-4 py-2 bg-white border border-outline-variant rounded-lg text-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" placeholder="Cari kode atau pelanggan..." type="text">
            </div>
            <button type="submit" class="bg-primary text-on-primary px-4 py-2 rounded-lg font-bold text-body-md hover:opacity-90 transition">
                Cari
            </button>
            @if($search)
                <a href="{{ route('admin.pesanan.index', $status ? ['status' => $status] : []) }}" class="bg-surface-container border border-outline-variant text-on-surface px-3 py-2 rounded-lg text-body-md hover:bg-surface-container-high transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Table content -->
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr class="text-xs text-on-surface-variant uppercase tracking-wider">
                    <th class="px-6 py-4">Kode</th>
                    <th class="px-6 py-4">Pelanggan</th>
                    <th class="px-6 py-4">Paket</th>
                    <th class="px-6 py-4">Karyawan</th>
                    <th class="px-6 py-4">Total</th>
                    <th class="px-6 py-4">Tipe</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Waktu</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($pesanan as $p)
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="px-6 py-4 text-sm font-bold text-primary">
                        {{ $p->order_code }}
                    </td>
                    <td class="px-6 py-4 text-sm text-on-surface font-semibold">
                        {{ $p->pelanggan->name ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-on-surface-variant">
                        {{ $p->paket->nama ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-on-surface">
                        {{ $p->karyawan->name ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-on-surface">
                        Rp {{ number_format($p->total_harga, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 {{ $p->tipe === 'on_demand' ? 'bg-blue-50 text-blue-700' : 'bg-purple-50 text-purple-700' }} font-label-sm text-[11px] rounded font-semibold uppercase">
                            {{ $p->tipe === 'on_demand' ? 'Langsung' : 'Terjadwal' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="badge-{{ $p->status }}">
                            {{ $p->label_status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-on-surface-variant font-data-mono text-data-mono">
                        {{ $p->created_at->format('d M Y H:i') }}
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
                    <td colspan="9" class="px-6 py-12 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-3xl mb-2 block text-outline">receipt_long</span>
                        <p>{{ $search ? 'Pesanan tidak ditemukan.' : 'Belum ada pesanan masuk.' }}</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($pesanan->hasPages())
    <div class="p-6 border-t border-outline-variant flex flex-col sm:flex-row justify-between items-center gap-4 bg-surface-container-low text-label-sm text-on-surface-variant">
        <span>Menampilkan {{ $pesanan->firstItem() }}–{{ $pesanan->lastItem() }} dari {{ $pesanan->total() }} pesanan</span>
        <div class="pagination-links">
            {{ $pesanan->appends(['search' => $search, 'status' => $status])->links() }}
        </div>
    </div>
    @endif
</div>

@endsection