@extends('layouts.admin')

@section('title', 'Kelola Paket Layanan')
@section('page-title', 'Kelola Paket Layanan')

@section('content')

<!-- Header Card & Search -->
<div class="bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden mb-6">
    <div class="p-6 border-b border-outline-variant flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-surface-container-low">
        <div>
            <h3 class="font-headline-md text-headline-md text-on-surface">Daftar Paket Layanan ({{ $paket->total() }})</h3>
            <p class="text-body-md text-on-surface-variant">Manajemen varian paket cuci mobil/motor, harga base-rate, durasi pengerjaan, dan status aktif.</p>
        </div>
        
        <div class="flex items-center gap-3 w-full md:w-auto">
            <a href="{{ route('admin.paket.create') }}" class="bg-primary text-on-primary px-4 py-2 rounded-lg font-bold text-body-md hover:opacity-90 transition flex items-center gap-1.5 shadow-sm">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Tambah Paket
            </a>
        </div>
    </div>

    <!-- Table content -->
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr class="text-xs text-on-surface-variant uppercase tracking-wider">
                    <th class="px-6 py-4">#</th>
                    <th class="px-6 py-4">Nama Paket</th>
                    <th class="px-6 py-4">Tipe Kendaraan</th>
                    <th class="px-6 py-4">Harga</th>
                    <th class="px-6 py-4">Durasi</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($paket as $index => $p)
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="px-6 py-4 text-body-md text-on-surface font-semibold">
                        {{ $paket->firstItem() + $index }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-body-md text-on-surface">{{ $p->nama }}</div>
                        @if($p->deskripsi)
                            <div class="text-label-sm text-on-surface-variant mt-0.5 line-clamp-1">{{ Str::limit($p->deskripsi, 60) }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 {{ $p->tipe_kendaraan == 'mobil' ? 'bg-blue-50 text-[#1A56A0]' : ($p->tipe_kendaraan == 'motor' ? 'bg-orange-50 text-orange-700' : 'bg-purple-50 text-purple-700') }} font-label-sm text-[11px] rounded font-bold uppercase">
                            {{ ucfirst($p->tipe_kendaraan) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-body-md text-on-surface font-bold">
                        Rp {{ number_format($p->harga, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-body-md text-on-surface-variant font-data-mono text-data-mono">
                        {{ $p->durasi_menit }} menit
                    </td>
                    <td class="px-6 py-4">
                        <span class="badge-{{ $p->is_active ? 'selesai' : 'dibatalkan' }}">
                            {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.paket.edit', $p) }}" class="text-xs bg-secondary-fixed text-on-secondary-fixed px-3 py-1.5 rounded-lg hover:bg-secondary-container/20 font-bold transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.paket.toggle', $p) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-xs {{ $p->is_active ? 'bg-error-container text-on-error-container' : 'bg-green-50 text-green-700 border border-green-200' }} px-3 py-1.5 rounded-lg font-bold hover:opacity-90 transition"
                                    onclick="return confirm('{{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }} paket {{ $p->nama }}?')">
                                    {{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.paket.destroy', $p) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs bg-red-50 text-red-600 border border-red-200 px-3 py-1.5 rounded-lg font-bold hover:bg-red-100 transition animate-hover"
                                    onclick="return confirm('Hapus paket {{ $p->nama }}?')">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-3xl mb-2 block text-outline">inventory_2</span>
                        <p>Belum ada paket layanan. Klik tambah paket untuk memulai.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($paket->hasPages())
    <div class="p-6 border-t border-outline-variant flex flex-col sm:flex-row justify-between items-center gap-4 bg-surface-container-low text-label-sm text-on-surface-variant">
        <span>Menampilkan {{ $paket->firstItem() }}–{{ $paket->lastItem() }} dari {{ $paket->total() }} paket</span>
        <div class="pagination-links">
            {{ $paket->links() }}
        </div>
    </div>
    @endif
</div>

@endsection