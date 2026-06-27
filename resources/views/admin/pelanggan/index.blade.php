@extends('layouts.admin')

@section('title', 'Kelola Pelanggan')
@section('page-title', 'Kelola Pelanggan')

@section('content')

<!-- Header Card & Search -->
<div class="bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden mb-6">
    <div class="p-6 border-b border-outline-variant flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-surface-container-low">
        <div>
            <h3 class="font-headline-md text-headline-md text-on-surface">Daftar Pelanggan ({{ $pelanggan->total() }})</h3>
            <p class="text-body-md text-on-surface-variant">Manajemen data profil, no. telepon, status keanggotaan, dan detail pesanan pelanggan.</p>
        </div>
        
        <form action="{{ route('admin.pelanggan.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto max-w-md">
            <div class="relative flex-1 md:w-64">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input name="search" value="{{ $search }}" class="w-full pl-10 pr-4 py-2 bg-white border border-outline-variant rounded-lg text-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" placeholder="Cari nama, email, HP..." type="text">
            </div>
            <button type="submit" class="bg-primary text-on-primary px-4 py-2 rounded-lg font-bold text-body-md hover:opacity-90 transition">
                Cari
            </button>
            @if($search)
                <a href="{{ route('admin.pelanggan.index') }}" class="bg-surface-container border border-outline-variant text-on-surface px-3 py-2 rounded-lg text-body-md hover:bg-surface-container-high transition">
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
                    <th class="px-6 py-4">#</th>
                    <th class="px-6 py-4">Pelanggan</th>
                    <th class="px-6 py-4">No. HP</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Bergabung</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($pelanggan as $index => $user)
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="px-6 py-4 text-body-md text-on-surface font-semibold">
                        {{ $pelanggan->firstItem() + $index }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-bold text-body-md text-on-surface">{{ $user->name }}</div>
                                <div class="text-label-sm text-on-surface-variant">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-body-md text-on-surface font-data-mono text-data-mono">
                        {{ $user->phone ?? '-' }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="badge-{{ $user->is_active ? 'selesai' : 'dibatalkan' }}">
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-body-md text-on-surface-variant">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.pelanggan.show', $user) }}" class="text-xs bg-primary-fixed text-on-primary-fixed px-3 py-1.5 rounded-lg hover:bg-primary-container/20 font-bold transition">
                                Detail
                            </a>
                            <form action="{{ route('admin.pelanggan.toggle', $user) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-xs {{ $user->is_active ? 'bg-error-container text-on-error-container' : 'bg-green-50 text-green-700 border border-green-200' }} px-3 py-1.5 rounded-lg font-bold hover:opacity-90 transition"
                                    onclick="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun pelanggan {{ $user->name }}?')">
                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-3xl mb-2 block text-outline">group</span>
                        <p>{{ $search ? 'Pelanggan tidak ditemukan.' : 'Belum ada pelanggan terdaftar.' }}</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($pelanggan->hasPages())
    <div class="p-6 border-t border-outline-variant flex flex-col sm:flex-row justify-between items-center gap-4 bg-surface-container-low text-label-sm text-on-surface-variant">
        <span>Menampilkan {{ $pelanggan->firstItem() }}–{{ $pelanggan->lastItem() }} dari {{ $pelanggan->total() }} pelanggan</span>
        <div class="pagination-links">
            {{ $pelanggan->appends(['search' => $search])->links() }}
        </div>
    </div>
    @endif
</div>

@endsection