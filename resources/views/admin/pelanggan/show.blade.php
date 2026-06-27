@extends('layouts.admin')

@section('title', 'Detail Pelanggan')
@section('page-title', 'Detail Pelanggan')

@section('content')

<!-- Header bar -->
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.pelanggan.index') }}" class="bg-surface-container border border-outline-variant text-on-surface px-4 py-2 rounded-lg text-body-md hover:bg-surface-container-high transition flex items-center gap-1.5 shadow-sm font-bold">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        Kembali
    </a>
</div>

<!-- Bento Grid layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter mb-6">
    
    <!-- Info Pelanggan Card -->
    <div class="lg:col-span-4 bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden p-6 flex flex-col items-center">
        <div class="w-16 h-16 rounded-full bg-primary-fixed text-primary flex items-center justify-center text-2xl font-bold mb-4 shadow-sm">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <h3 class="font-headline-md text-headline-md text-on-surface text-center mb-6">{{ $user->name }}</h3>
        
        <div class="w-full space-y-4">
            <div>
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Email</p>
                <p class="text-body-md text-on-surface font-semibold">{{ $user->email }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">No. HP</p>
                <p class="text-body-md text-on-surface font-data-mono text-data-mono">{{ $user->phone ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Status Akun</p>
                <span class="badge-{{ $user->is_active ? 'selesai' : 'dibatalkan' }} text-xs inline-block mt-0.5">
                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
            <div>
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Bergabung Sejak</p>
                <p class="text-body-md text-on-surface-variant">{{ $user->created_at->format('d M Y') }}</p>
            </div>
        </div>

        <form action="{{ route('admin.pelanggan.toggle', $user) }}" method="POST" class="w-full mt-8 pt-6 border-t border-outline-variant">
            @csrf
            <button type="submit"
                class="w-full py-3 rounded-lg font-bold text-body-md transition-all duration-150 shadow-sm
                {{ $user->is_active ? 'bg-error-container text-on-error-container hover:bg-error-container/80' : 'bg-green-50 text-green-700 border border-green-200 hover:bg-green-100' }}"
                onclick="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun ini?')">
                {{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
            </button>
        </form>
    </div>

    <!-- Riwayat Pesanan Card -->
    <div class="lg:col-span-8 bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden flex flex-col justify-between">
        <div class="p-6 border-b border-outline-variant bg-surface-container-low">
            <h3 class="font-headline-md text-headline-md text-on-surface">Riwayat Pesanan Terakhir</h3>
        </div>
        
        <div class="overflow-x-auto flex-1">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr class="text-xs text-on-surface-variant uppercase tracking-wider">
                        <th class="px-6 py-4">Kode</th>
                        <th class="px-6 py-4">Paket</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse($pesanan as $p)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="px-6 py-4 text-sm font-bold text-primary">
                            {{ $p->order_code }}
                        </td>
                        <td class="px-6 py-4 text-sm text-on-surface font-semibold">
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
                        <td class="px-6 py-4 text-sm text-on-surface-variant font-data-mono text-data-mono">
                            {{ $p->created_at->format('d M Y') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-on-surface-variant">
                            <span class="material-symbols-outlined text-3xl mb-2 block text-outline">receipt_long</span>
                            Belum ada riwayat pesanan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection