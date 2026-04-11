<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — WashGo Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Fredoka One', sans-serif; background: #f0f4f8; display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar { width: 180px; min-height: 100vh; background: #1A56A0; color: #ffffff; position: fixed; top: 0; left: 0; }
        .sidebar-logo { cursor: pointer; padding: 34px 20px; font-size: 30px; font-weight: 700; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-logo span { font-size: 13px; font-weight: 400; display: block; opacity: 0.7; margin-top: 2px; }
        .sidebar-menu { padding: 12px 0; }
        .menu-item { display: flex; align-items: center; gap: 10px; padding: 12px 20px; font-size: 14px; color: rgba(255,255,255,0.8); text-decoration: none; transition: background 0.2s; }
        .menu-item:hover, .menu-item.active { background: rgba(255, 255, 255, 0.15); color: #fff; }
        .menu-item.active { border-left: 3px solid #ffffff; }
        .menu-section { font-size: 15px; font-weight: 600; letter-spacing: 1px; text-align: center; text-transform: uppercase; color: rgba(255, 255, 255, 0.8); padding: 16px 20px 6px; }
        .menu-dashboard { background: rgba(255, 255, 255, 0); color: #ffffff; padding: 5px 15px; font-size: 18px; display: flex; margin: auto;}
        .menu-pelanggan { background: rgba(255, 255, 255, 0); color: #ffffff; padding: 5px 15px; font-size: 18px; display: flex; margin: auto;}
        .menu-karyawan { background: rgba(255, 255, 255, 0); color: #ffffff; padding: 5px 15px; font-size: 18px; display: flex; margin: auto; } 
        .menu-paket { background: rgba(255, 255, 255, 0); color: #ffffff; padding: 5px 15px; font-size: 18px; display: flex; margin: auto;}
        .menu-pesanan { background: rgba(255, 255, 255, 0); color: #ffffff; padding: 5px 15px; font-size: 18px; display: flex; margin: auto; }  
        .menu-peta { background: rgba(255, 255, 255, 0); color: #ffffff; padding: 5px 15px; font-size: 18px; display: flex; margin: auto; }

        /* Logout */
        .logout-form { margin-top: auto; padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.1); position: absolute; bottom: 0; width: 100%; }
        .btn-logout { width: 100%; padding: 10px; background: rgba(255,255,255,0.1); color: #fff; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; font-size: 13px; cursor: pointer; transition: background 0.2s; }
        .btn-logout:hover { background: rgba(255,255,255,0.2); }

        /* Main */
        .main { margin-left: 180px; flex: 1; padding: 30px; }

        /* Topbar */
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .topbar h1 { font-size: 30px; font-weight: 800; color: #072645; }
        .topbar-right { display: flex; align-items: center; gap: 12px; font-size: 13px; color: #666; }
        /* admin profile */
        .admin-profile { background: rgb(255, 255, 255); color: #072645; padding: 10px 15px; font-size: 20px; border-radius: 50%; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.05);}
        .notification-bell { background: rgb(255, 255, 255); color: #072645; padding: 10px 15px; font-size: 20px; border-radius: 50%; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.05);}

        /* Stat cards */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: #fff; border-radius: 12px; padding: 20px; border-left: 4px solid; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .stat-card.blue   { border-color: hsl(213, 72%, 36%); }
        .stat-card.green  { border-color: #0F7B6C; }
        .stat-card.purple { border-color: #5B4DB8; }
        .stat-card.amber  { border-color: #854F0B; }
        .stat-label { font-size: 12px; color: #888; margin-bottom: 8px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-value { font-size: 28px; font-weight: 700; color: #1a2a3a; }
        .stat-sub { font-size: 11px; color: #aaa; margin-top: 4px; }

        /* Status summary */
        .status-row { display: flex; gap: 10px; margin-bottom: 24px; flex-wrap: wrap; }
        .status-pill { padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 500; }
        .pill-orange { background: #fff3e0; color: #e65100; }
        .pill-blue   { background: #e3f2fd; color: #1565c0; }
        .pill-purple { background: #f3e5f5; color: #6a1b9a; }
        .pill-teal   { background: #e0f2f1; color: #00695c; }
        .pill-green  { background: #e8f5e9; color: #2e7d32; }
        .pill-red    { background: #ffebee; color: #c62828; }

        /* Table */
        .card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow: hidden; }
        .card-header { padding: 16px 20px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; }
        .card-header h2 { font-size: 15px; font-weight: 600; color: #1a2a3a; }
        .btn-sm { padding: 6px 14px; border-radius: 6px; font-size: 12px; text-decoration: none; background: #1A56A0; color: #fff; }
        table { width: 100%; border-collapse: collapse; }
        th { padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #888; text-transform: uppercase; letter-spacing: 0.5px; background: #fafafa; border-bottom: 1px solid #f0f0f0; }
        td { padding: 12px 16px; font-size: 13px; color: #333; border-bottom: 1px solid #f9f9f9; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafbff; }

        .badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 500; }
        .badge-orange { background: #fff3e0; color: #e65100; }
        .badge-blue   { background: #e3f2fd; color: #1565c0; }
        .badge-purple { background: #f3e5f5; color: #6a1b9a; }
        .badge-teal   { background: #e0f2f1; color: #00695c; }
        .badge-green  { background: #e8f5e9; color: #2e7d32; }
        .badge-red    { background: #ffebee; color: #c62828; }
        .badge-gray   { background: #f5f5f5; color: #666; }

        .empty-state { text-align: center; padding: 40px; color: #aaa; font-size: 14px; }

    </style>
</head>
<body>

    {{-- Sidebar --}}
    <div class="sidebar">
        <a href="{{ route('admin.dashboard') }}" style="text-decoration:none;color:inherit;">
        <div class="sidebar-logo">
            WashGo
            <span>Panel Admin</span>
            <a href="{{ route('admin.dashboard') }}" style="position: absolute; top: 34px; left: 20px; width: 100%; height: 30px;"></a>
        </div>
        <nav class="sidebar-menu">
            <div class="menu-section">Menu</div>
            <a href="{{ route('admin.dashboard') }}" class="menu-item active">
                <i class="fa-solid fa-chart-line menu-dashboard"></i></a>
            <a href="{{ route('admin.pelanggan.index') }}" class="menu-item">
                <i class="fa-solid fa-users menu-pelanggan"></i></a>
            <a href="{{ route('admin.karyawan.index') }}" class="menu-item">
                <i class="fa-solid fa-user-tie menu-karyawan"></i></a>
            <a href="{{ route('admin.paket.index') }}" class="menu-item">
                <i class="fa-solid fa-inbox menu-paket"></i></a>
            <a href="{{ route('admin.pesanan.index') }}" class="menu-item">
                <i class="fa-solid fa-receipt menu-pesanan"></i></a>
            <a href="{{ route('admin.peta.index') }}" class="menu-item">
                <i class="fa-solid fa-map-marker-alt menu-peta"></i></a>
        </nav>
        <div class="logout-form">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Keluar</button>
            </form>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="main">

        {{-- Topbar --}}
        <div class="topbar">
            <h1>Dashboard</h1>
            <div class="topbar-right">
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                <span class="notification-bell">
                    <i class="fa-solid fa-bell"></i>
                </span>
                <span class="admin-profile">
                    <i class="fa-solid fa-user"></i>
                </span>
            </div>
        </div>

        {{-- Stat Cards --}}
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-label">Pesanan Hari Ini</div>
                <div class="stat-value">{{ $stats['pesanan_hari_ini'] }}</div>
                <div class="stat-sub">Total pesanan masuk hari ini</div>
            </div>
            <div class="stat-card green">
                <div class="stat-label">Pendapatan Hari Ini</div>
                <div class="stat-value">Rp {{ number_format($stats['pendapatan'], 0, ',', '.') }}</div>
                <div class="stat-sub">Dari pesanan selesai</div>
            </div>
            <div class="stat-card purple">
                <div class="stat-label">Total Pelanggan</div>
                <div class="stat-value">{{ $stats['total_pelanggan'] }}</div>
                <div class="stat-sub">Pelanggan aktif terdaftar</div>
            </div>
            <div class="stat-card amber">
                <div class="stat-label">Total Karyawan</div>
                <div class="stat-value">{{ $stats['total_karyawan'] }}</div>
                <div class="stat-sub">Karyawan aktif lapangan</div>
            </div>
        </div>

        {{-- Status Summary --}}
        @if(count($statusSummary) > 0)
        <div class="status-row">
            @foreach($statusSummary as $status => $total)
                @php
                    $colors = [
                        'pending'          => 'orange',
                        'dikonfirmasi'     => 'blue',
                        'dalam_perjalanan' => 'purple',
                        'tiba'             => 'teal',
                        'selesai'          => 'green',
                        'dibatalkan'       => 'red',
                    ];
                    $labels = [
                        'pending'          => 'Menunggu',
                        'dikonfirmasi'     => 'Dikonfirmasi',
                        'dalam_perjalanan' => 'Dalam Perjalanan',
                        'tiba'             => 'Tiba di Lokasi',
                        'selesai'          => 'Selesai',
                        'dibatalkan'       => 'Dibatalkan',
                    ];
                    $color = $colors[$status] ?? 'gray';
                    $label = $labels[$status] ?? $status;
                @endphp
                <span class="status-pill pill-{{ $color }}">
                    {{ $label }}: {{ $total }}
                </span>
            @endforeach
        </div>
        @endif

        {{-- Tabel Pesanan Terbaru --}}
        <div class="card">
            <div class="card-header">
                <h2>Pesanan Terbaru</h2>
                <a href="{{ route('admin.pesanan.index') }}" class="btn-sm">Lihat Semua</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Paket</th>
                        <th>Total</th>
                        <th>Tipe</th>
                        <th>Status</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesananTerbaru as $pesanan)
                    <tr>
                        <td><strong>{{ $pesanan->order_code }}</strong></td>
                        <td>{{ $pesanan->pelanggan->name ?? '-' }}</td>
                        <td>{{ $pesanan->paket->nama ?? '-' }}</td>
                        <td>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                        <td>{{ $pesanan->tipe === 'on_demand' ? 'Langsung' : 'Terjadwal' }}</td>
                        <td>
                            <span class="badge badge-{{ $pesanan->badge_color }}">
                                {{ $pesanan->label_status }}
                            </span>
                        </td>
                        <td>{{ $pesanan->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            Belum ada pesanan masuk hari ini
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>