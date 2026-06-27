<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>@yield('title', 'Dashboard') — WashGo Admin</title>
    
    {{-- Google Fonts & Material Symbols --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&family=JetBrains+Mono&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    {{-- Tailwind CSS, AlpineJS & Custom Config --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container-high": "#e6e8ea",
                        "on-secondary-fixed": "#001e2c",
                        "tertiary-fixed-dim": "#b7c8e1",
                        "on-primary-fixed-variant": "#004883",
                        "error-container": "#ffdad6",
                        "on-error": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary": "#ffffff",
                        "inverse-surface": "#2d3133",
                        "on-primary": "#ffffff",
                        "surface-variant": "#e0e3e5",
                        "secondary-fixed-dim": "#7bd0ff",
                        "on-error-container": "#93000a",
                        "tertiary": "#38475c",
                        "on-background": "#191c1e",
                        "inverse-primary": "#a4c9ff",
                        "surface-container-low": "#f2f4f6",
                        "background": "#f7f9fb",
                        "on-tertiary-fixed-variant": "#38485d",
                        "on-primary-container": "#c1d9ff",
                        "tertiary-fixed": "#d3e4fe",
                        "surface-container-highest": "#e0e3e5",
                        "inverse-on-surface": "#eff1f3",
                        "surface-dim": "#d8dadc",
                        "secondary-container": "#40c2fd",
                        "surface-tint": "#1960a6",
                        "primary": "#004782",
                        "outline-variant": "#c2c6d2",
                        "primary-fixed": "#d4e3ff",
                        "on-tertiary-container": "#c8d9f3",
                        "on-surface": "#191c1e",
                        "on-surface-variant": "#424751",
                        "surface": "#f7f9fb",
                        "primary-fixed-dim": "#a4c9ff",
                        "tertiary-container": "#4f5f75",
                        "on-secondary-fixed-variant": "#004c69",
                        "primary-container": "#185fa5",
                        "on-secondary": "#ffffff",
                        "secondary": "#00668a",
                        "surface-container": "#eceef0",
                        "on-tertiary-fixed": "#0b1c30",
                        "on-primary-fixed": "#001c39",
                        "error": "#ba1a1a",
                        "surface-bright": "#f7f9fb",
                        "secondary-fixed": "#c4e7ff",
                        "outline": "#727782",
                        "on-secondary-container": "#004d6a"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-mobile": "16px",
                        "stack-gap": "16px",
                        "sidebar-width": "260px",
                        "container-max-width": "1440px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "data-mono": ["JetBrains Mono"],
                        "headline-lg-mobile": ["Inter"],
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "label-sm": ["Inter"]
                    },
                    "fontSize": {
                        "headline-md": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "data-mono": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "700"}],
                        "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "label-sm": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}]
                    }
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f7f9fb; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #c2c6d2; border-radius: 10px; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border: 1px solid #e2e8f0; }
        
        /* Compatibility badges from app.css */
        .badge-pending        { background-color: rgba(249, 115, 22, 0.1); color: #d97706; padding: 4px 8px; border-radius: 9999px; font-size: 12px; font-weight: 600; }
        .badge-dikonfirmasi   { background-color: rgba(59, 130, 246, 0.1); color: #2563eb; padding: 4px 8px; border-radius: 9999px; font-size: 12px; font-weight: 600; }
        .badge-dalam_perjalanan { background-color: rgba(168, 85, 247, 0.1); color: #9333ea; padding: 4px 8px; border-radius: 9999px; font-size: 12px; font-weight: 600; }
        .badge-tiba           { background-color: rgba(20, 184, 166, 0.1); color: #0d9488; padding: 4px 8px; border-radius: 9999px; font-size: 12px; font-weight: 600; }
        .badge-selesai        { background-color: rgba(34, 197, 94, 0.1); color: #16a34a; padding: 4px 8px; border-radius: 9999px; font-size: 12px; font-weight: 600; }
        .badge-dibatalkan     { background-color: rgba(239, 68, 68, 0.1); color: #dc2626; padding: 4px 8px; border-radius: 9999px; font-size: 12px; font-weight: 600; }
    </style>
</head>
<body class="bg-background text-on-surface">

<div class="flex min-h-screen">

    {{-- SideNavBar --}}
    <aside class="w-[260px] h-screen fixed left-0 top-0 bg-surface-container-low border-r border-outline-variant flex flex-col py-6 z-50">
        <div class="px-6 mb-8">
            <h1 class="font-headline-md text-headline-md font-extrabold text-primary">WashGo</h1>
            <p class="font-label-sm text-label-sm text-on-surface-variant">Management System</p>
        </div>

        {{-- Navigation Menu --}}
        <nav class="flex-1 flex flex-col space-y-1 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-150 active:opacity-80
               {{ request()->routeIs('admin.dashboard') ? 'border-s-4 border-primary bg-primary-container/10 text-primary font-bold' : '' }}">
                <span class="material-symbols-outlined" style="{{ request()->routeIs('admin.dashboard') ? 'font-variation-settings: \'FILL\' 1;' : '' }}">dashboard</span>
                <span class="font-label-sm text-label-sm">Dashboard</span>
            </a>

            <a href="{{ route('admin.pesanan.index') }}"
               class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-150 active:opacity-80
               {{ request()->routeIs('admin.pesanan.*') ? 'border-s-4 border-primary bg-primary-container/10 text-primary font-bold' : '' }}">
                <span class="material-symbols-outlined" style="{{ request()->routeIs('admin.pesanan.*') ? 'font-variation-settings: \'FILL\' 1;' : '' }}">receipt_long</span>
                <span class="font-label-sm text-label-sm">Pesanan</span>
            </a>

            <a href="{{ route('admin.karyawan.index') }}"
               class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-150 active:opacity-80
               {{ request()->routeIs('admin.karyawan.*') ? 'border-s-4 border-primary bg-primary-container/10 text-primary font-bold' : '' }}">
                <span class="material-symbols-outlined" style="{{ request()->routeIs('admin.karyawan.*') ? 'font-variation-settings: \'FILL\' 1;' : '' }}">badge</span>
                <span class="font-label-sm text-label-sm">Karyawan</span>
            </a>

            <a href="{{ route('admin.pelanggan.index') }}"
               class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-150 active:opacity-80
               {{ request()->routeIs('admin.pelanggan.*') ? 'border-s-4 border-primary bg-primary-container/10 text-primary font-bold' : '' }}">
                <span class="material-symbols-outlined" style="{{ request()->routeIs('admin.pelanggan.*') ? 'font-variation-settings: \'FILL\' 1;' : '' }}">group</span>
                <span class="font-label-sm text-label-sm">Pelanggan</span>
            </a>

            <a href="{{ route('admin.paket.index') }}"
               class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-150 active:opacity-80
               {{ request()->routeIs('admin.paket.*') ? 'border-s-4 border-primary bg-primary-container/10 text-primary font-bold' : '' }}">
                <span class="material-symbols-outlined" style="{{ request()->routeIs('admin.paket.*') ? 'font-variation-settings: \'FILL\' 1;' : '' }}">inventory_2</span>
                <span class="font-label-sm text-label-sm">Paket Layanan</span>
            </a>

            <a href="{{ route('admin.peta.index') }}"
               class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-150 active:opacity-80
               {{ request()->routeIs('admin.peta.*') ? 'border-s-4 border-primary bg-primary-container/10 text-primary font-bold' : '' }}">
                <span class="material-symbols-outlined" style="{{ request()->routeIs('admin.peta.*') ? 'font-variation-settings: \'FILL\' 1;' : '' }}">map</span>
                <span class="font-label-sm text-label-sm">Peta Lokasi</span>
            </a>

            <a href="{{ route('admin.laporan.index') }}"
               class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-150 active:opacity-80
               {{ request()->routeIs('admin.laporan.*') ? 'border-s-4 border-primary bg-primary-container/10 text-primary font-bold' : '' }}">
                <span class="material-symbols-outlined" style="{{ request()->routeIs('admin.laporan.*') ? 'font-variation-settings: \'FILL\' 1;' : '' }}">assessment</span>
                <span class="font-label-sm text-label-sm">Laporan</span>
            </a>

            <a href="{{ route('admin.pengaturan.index') }}"
               class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-150 active:opacity-80
               {{ request()->routeIs('admin.pengaturan.*') ? 'border-s-4 border-primary bg-primary-container/10 text-primary font-bold' : '' }}">
                <span class="material-symbols-outlined" style="{{ request()->routeIs('admin.pengaturan.*') ? 'font-variation-settings: \'FILL\' 1;' : '' }}">settings</span>
                <span class="font-label-sm text-label-sm">Pengaturan</span>
            </a>
        </nav>

        {{-- Footer Logout --}}
        <div class="mt-auto px-2 space-y-1">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-error hover:bg-error-container/20 rounded-lg transition-all duration-150 text-left">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="font-label-sm text-label-sm font-bold">Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content Area --}}
    <main class="ml-[260px] min-h-screen flex flex-col flex-1">
        
        {{-- TopNavBar --}}
        <header class="h-16 px-gutter sticky top-0 z-40 bg-surface border-b border-outline-variant flex justify-between items-center w-full">
            <div class="flex items-center gap-4">
                <h2 class="font-headline-md text-headline-md font-black text-primary">@yield('page-title', 'Dashboard')</h2>
                <div class="h-8 w-[1px] bg-outline-variant mx-2"></div>
                <nav class="flex gap-2 text-body-md">
                    <span class="text-on-surface-variant">Beranda</span>
                    <span class="text-outline-variant">/</span>
                    <span class="text-primary font-bold">@yield('page-title', 'Dashboard')</span>
                </nav>
            </div>
            
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-4">
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open" class="p-2 rounded-full hover:bg-surface-container-low text-on-surface-variant transition-colors relative">
                            <span class="material-symbols-outlined">notifications</span>
                            @if(auth()->check() && auth()->user()->unreadNotifications->count() > 0)
                                <span class="absolute top-1.5 right-1.5 w-4 h-4 bg-error text-white text-[10px] font-bold flex items-center justify-center rounded-full border-2 border-surface">
                                    {{ auth()->user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </button>
                        
                        <div x-show="open" style="display: none;" x-transition
                             class="absolute right-0 mt-2 w-80 bg-surface border border-outline-variant rounded-xl shadow-lg z-50 overflow-hidden">
                            <div class="p-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
                                <h3 class="font-headline-md text-base text-primary">Notifikasi</h3>
                                @if(auth()->check() && auth()->user()->unreadNotifications->count() > 0)
                                    <span class="text-xs text-on-surface-variant">{{ auth()->user()->unreadNotifications->count() }} baru</span>
                                @endif
                            </div>
                            <div class="max-h-80 overflow-y-auto">
                                @if(auth()->check() && auth()->user()->notifications->count() > 0)
                                    @foreach(auth()->user()->unreadNotifications->take(5) as $notification)
                                        <a href="{{ route('admin.notifications.read', $notification->id) }}" class="block p-4 border-b border-outline-variant hover:bg-surface-container-low transition-colors bg-blue-50/50">
                                            <p class="text-sm text-on-surface font-semibold">{{ $notification->data['message'] ?? 'Notifikasi baru' }}</p>
                                            <p class="text-xs text-on-surface-variant mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                        </a>
                                    @endforeach
                                    @foreach(auth()->user()->readNotifications->take(5) as $notification)
                                        <a href="{{ $notification->data['link'] ?? '#' }}" class="block p-4 border-b border-outline-variant hover:bg-surface-container-low transition-colors opacity-70">
                                            <p class="text-sm text-on-surface">{{ $notification->data['message'] ?? 'Notifikasi' }}</p>
                                            <p class="text-xs text-on-surface-variant mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                        </a>
                                    @endforeach
                                @else
                                    <div class="p-6 text-center text-on-surface-variant">
                                        <span class="material-symbols-outlined text-4xl mb-2 opacity-50">notifications_off</span>
                                        <p class="text-sm">Tidak ada notifikasi.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <button class="p-2 rounded-full hover:bg-surface-container-low text-on-surface-variant transition-colors">
                        <span class="material-symbols-outlined">help</span>
                    </button>
                    <div class="flex items-center gap-2 cursor-pointer group">
                        <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary">account_circle</span>
                        <span class="text-body-md font-semibold hidden md:block">Super Admin</span>
                    </div>
                </div>
            </div>
        </header>

        {{-- Alerts container matching Stitch aesthetics --}}
        <div class="px-gutter pt-4 max-w-container-max-width mx-auto w-full">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-green-600">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-red-600">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        </div>

        {{-- Content Canvas --}}
        <div class="p-gutter max-w-container-max-width mx-auto w-full flex-1">
            @yield('content')
        </div>

        {{-- Footer --}}
        <footer class="p-gutter max-w-container-max-width mx-auto w-full border-t border-outline-variant flex flex-col md:flex-row justify-between items-center text-on-surface-variant text-label-sm gap-4">
            <p>WashGo © 2026 — Aplikasi Cuci Kendaraan</p>
            <div class="flex gap-6">
                <a class="hover:text-primary transition-colors" href="#">Syarat & Ketentuan</a>
                <a class="hover:text-primary transition-colors" href="#">Kebijakan Privasi</a>
                <a class="hover:text-primary transition-colors" href="#">Versi 1.1</a>
            </div>
        </footer>

    </main>

</div>

@stack('scripts')
</body>
</html>