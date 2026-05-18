<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — WashGo Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-64 bg-[#1A56A0] text-white fixed top-0 left-0 h-full flex flex-col z-50">

        {{-- Logo --}}
        <a href="{{ route('admin.dashboard') }}" class="block">
            <div class="px-6 py-6 border-b border-white/10">
                <h1 class="text-2xl font-bold">WashGo</h1>
                <p class="text-xs text-white/60 mt-1">Panel Admin</p>
            </div>
        </a>

        {{-- Menu --}}
        <nav class="flex-1 py-4 overflow-y-auto">
            <p class="text-xs font-semibold text-white/40 uppercase tracking-widest px-6 mb-2">Menu</p>

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-6 py-3 text-sm transition hover:bg-white/10
               {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 border-l-4 border-white font-semibold' : 'text-white/80' }}">
                <i class="fa-solid fa-chart-line w-5"></i> Dashboard
            </a>

            <a href="{{ route('admin.pesanan.index') }}"
               class="flex items-center gap-3 px-6 py-3 text-sm transition hover:bg-white/10
               {{ request()->routeIs('admin.pesanan.*') ? 'bg-white/20 border-l-4 border-white font-semibold' : 'text-white/80' }}">
                <i class="fa-solid fa-receipt w-5"></i> Pesanan
            </a>

            <a href="{{ route('admin.karyawan.index') }}"
               class="flex items-center gap-3 px-6 py-3 text-sm transition hover:bg-white/10
               {{ request()->routeIs('admin.karyawan.*') ? 'bg-white/20 border-l-4 border-white font-semibold' : 'text-white/80' }}">
                <i class="fa-solid fa-user-tie w-5"></i> Karyawan
            </a>

            <a href="{{ route('admin.pelanggan.index') }}"
               class="flex items-center gap-3 px-6 py-3 text-sm transition hover:bg-white/10
               {{ request()->routeIs('admin.pelanggan.*') ? 'bg-white/20 border-l-4 border-white font-semibold' : 'text-white/80' }}">
                <i class="fa-solid fa-users w-5"></i> Pelanggan
            </a>

            <a href="{{ route('admin.paket.index') }}"
               class="flex items-center gap-3 px-6 py-3 text-sm transition hover:bg-white/10
               {{ request()->routeIs('admin.paket.*') ? 'bg-white/20 border-l-4 border-white font-semibold' : 'text-white/80' }}">
                <i class="fa-solid fa-box w-5"></i> Paket Layanan
            </a>

            <a href="{{ route('admin.peta.index') }}"
               class="flex items-center gap-3 px-6 py-3 text-sm transition hover:bg-white/10
               {{ request()->routeIs('admin.peta.*') ? 'bg-white/20 border-l-4 border-white font-semibold' : 'text-white/80' }}">
                <i class="fa-solid fa-map-location-dot w-5"></i> Peta Lokasi
            </a>

            <p class="text-xs font-semibold text-white/40 uppercase tracking-widest px-6 mb-2 mt-4">Lainnya</p>

            <a href="#"
               class="flex items-center gap-3 px-6 py-3 text-sm transition hover:bg-white/10 text-white/80">
                <i class="fa-solid fa-chart-bar w-5"></i> Laporan
            </a>

            <a href="#"
               class="flex items-center gap-3 px-6 py-3 text-sm transition hover:bg-white/10 text-white/80">
                <i class="fa-solid fa-bell w-5"></i> Notifikasi
            </a>

            <a href="#"
               class="flex items-center gap-3 px-6 py-3 text-sm transition hover:bg-white/10 text-white/80">
                <i class="fa-solid fa-gear w-5"></i> Pengaturan
            </a>
        </nav>

        {{-- Logout --}}
        <div class="p-4 border-t border-white/10">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-lg
                    bg-white/10 hover:bg-white/20 text-sm transition text-white">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="ml-64 flex-1 min-h-screen">

        {{-- Topbar --}}
        <header class="bg-white shadow-sm px-8 py-4 flex justify-between items-center sticky top-0 z-40">
            <h2 class="text-xl font-bold text-[#072645]">@yield('page-title', 'Dashboard')</h2>
            <div class="flex items-center gap-4 text-sm text-gray-500">
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                <button class="w-9 h-9 bg-gray-100 rounded-full flex items-center justify-center hover:bg-gray-200">
                    <i class="fa-solid fa-bell text-[#072645]"></i>
                </button>
                <button class="w-9 h-9 bg-gray-100 rounded-full flex items-center justify-center hover:bg-gray-200">
                    <i class="fa-solid fa-user text-[#072645]"></i>
                </button>
            </div>
        </header>

        {{-- Alerts --}}
        <div class="px-8 pt-4">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        {{-- Page Content --}}
        <div class="px-8 py-6">
            @yield('content')
        </div>

    </main>
</div>

@stack('scripts')
</body>
</html>