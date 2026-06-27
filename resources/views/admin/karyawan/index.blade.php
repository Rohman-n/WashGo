@extends('layouts.admin')

@section('title', 'Kelola Karyawan')
@section('page-title', 'Kelola Karyawan')

@section('content')

<!-- Header Card & Search -->
<div class="bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden mb-6">
    <div class="p-6 border-b border-outline-variant flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-surface-container-low">
        <div>
            <h3 class="font-headline-md text-headline-md text-on-surface">Daftar Karyawan ({{ $karyawan->total() }})</h3>
            <p class="text-body-md text-on-surface-variant">Manajemen profil, hak akses akun, status, dan riwayat pengerjaan pesanan karyawan.</p>
        </div>
        
        <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
            <form action="{{ route('admin.karyawan.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto">
                <div class="relative flex-1 md:w-64">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                    <input name="search" value="{{ $search }}" class="w-full pl-10 pr-4 py-2 bg-white border border-outline-variant rounded-lg text-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" placeholder="Cari nama, email, HP..." type="text">
                </div>
                <button type="submit" class="bg-primary text-on-primary px-4 py-2 rounded-lg font-bold text-body-md hover:opacity-90 transition">
                    Cari
                </button>
                @if($search)
                    <a href="{{ route('admin.karyawan.index') }}" class="bg-surface-container border border-outline-variant text-on-surface px-3 py-2 rounded-lg text-body-md hover:bg-surface-container-high transition">
                        Reset
                    </a>
                @endif
            </form>
            <a href="{{ route('admin.karyawan.create') }}" class="bg-secondary text-on-secondary px-4 py-2 rounded-lg font-bold text-body-md hover:opacity-90 transition flex items-center gap-1.5 shadow-sm">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Tambah Karyawan
            </a>
        </div>
    </div>

    <!-- Table content -->
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr class="text-xs text-on-surface-variant uppercase tracking-wider">
                    <th class="px-6 py-4">#</th>
                    <th class="px-6 py-4">Karyawan</th>
                    <th class="px-6 py-4">No. HP</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Bergabung</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($karyawan as $index => $user)
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="px-6 py-4 text-body-md text-on-surface font-semibold">
                        {{ $karyawan->firstItem() + $index }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-bold">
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
                            <a href="{{ route('admin.karyawan.edit', $user) }}" class="text-xs bg-secondary-fixed text-on-secondary-fixed px-3 py-1.5 rounded-lg hover:bg-secondary-container/20 font-bold transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.karyawan.toggle', $user) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-xs {{ $user->is_active ? 'bg-error-container text-on-error-container' : 'bg-green-50 text-green-700 border border-green-200' }} px-3 py-1.5 rounded-lg font-bold hover:opacity-90 transition"
                                    onclick="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun karyawan {{ $user->name }}?')">
                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.karyawan.destroy', $user) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs bg-red-50 text-red-600 border border-red-200 px-3 py-1.5 rounded-lg font-bold hover:bg-red-100 transition animate-hover"
                                    onclick="return confirm('Hapus karyawan {{ $user->name }}? Tindakan ini tidak bisa dibatalkan!')">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-3xl mb-2 block text-outline">badge</span>
                        <p>{{ $search ? 'Karyawan tidak ditemukan.' : 'Belum ada karyawan terdaftar.' }}</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($karyawan->hasPages())
    <div class="p-6 border-t border-outline-variant flex flex-col sm:flex-row justify-between items-center gap-4 bg-surface-container-low text-label-sm text-on-surface-variant">
        <span>Menampilkan {{ $karyawan->firstItem() }}–{{ $karyawan->lastItem() }} dari {{ $karyawan->total() }} karyawan</span>
        <div class="pagination-links">
            {{ $karyawan->appends(['search' => $search])->links() }}
        </div>
    </div>
    @endif
</div>

@endsection