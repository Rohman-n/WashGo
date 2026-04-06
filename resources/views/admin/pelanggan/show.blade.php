<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pelanggan — WashGo Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; display: flex; min-height: 100vh; }
        .sidebar { width: 240px; min-height: 100vh; background: #1A56A0; color: #fff; position: fixed; top: 0; left: 0; }
        .sidebar-logo { padding: 24px 20px; font-size: 22px; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-logo span { font-size: 13px; font-weight: 400; display: block; opacity: 0.7; margin-top: 2px; }
        .sidebar-menu { padding: 16px 0; }
        .menu-item { display: flex; align-items: center; gap: 10px; padding: 12px 20px; font-size: 14px; color: rgba(255,255,255,0.8); text-decoration: none; }
        .menu-item:hover, .menu-item.active { background: rgba(255,255,255,0.15); color: #fff; }
        .menu-item.active { border-left: 3px solid #fff; }
        .menu-section { font-size: 10px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: rgba(255,255,255,0.4); padding: 16px 20px 6px; }
        .logout-form { padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.1); position: absolute; bottom: 0; width: 100%; }
        .btn-logout { width: 100%; padding: 10px; background: rgba(255,255,255,0.1); color: #fff; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; font-size: 13px; cursor: pointer; }

        .main { margin-left: 240px; flex: 1; padding: 28px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .topbar h1 { font-size: 20px; font-weight: 600; color: #1a2a3a; }
        .btn-back { padding: 8px 16px; background: #f0f0f0; color: #333; border-radius: 8px; text-decoration: none; font-size: 13px; }
        .admin-badge { background: #1A56A0; color: #fff; padding: 6px 14px; border-radius: 20px; font-size: 12px; }

        .grid { display: grid; grid-template-columns: 1fr 2fr; gap: 16px; }
        .card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); padding: 20px; }
        .card h2 { font-size: 14px; font-weight: 600; color: #1a2a3a; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid #f0f0f0; }

        .avatar-lg { width: 64px; height: 64px; border-radius: 50%; background: #1A56A0; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700; margin: 0 auto 16px; }
        .info-label { font-size: 11px; color: #888; font-weight: 500; text-transform: uppercase; margin-bottom: 3px; }
        .info-value { font-size: 14px; color: #1a2a3a; margin-bottom: 14px; }

        .badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 500; }
        .badge-active   { background: #e8f5e9; color: #2e7d32; }
        .badge-inactive { background: #ffebee; color: #c62828; }
        .badge-green  { background: #e8f5e9; color: #2e7d32; }
        .badge-orange { background: #fff3e0; color: #e65100; }
        .badge-blue   { background: #e3f2fd; color: #1565c0; }
        .badge-purple { background: #f3e5f5; color: #6a1b9a; }
        .badge-red    { background: #ffebee; color: #c62828; }
        .badge-teal   { background: #e0f2f1; color: #00695c; }

        table { width: 100%; border-collapse: collapse; }
        th { padding: 10px 12px; text-align: left; font-size: 11px; color: #888; font-weight: 600; text-transform: uppercase; background: #fafafa; border-bottom: 1px solid #f0f0f0; }
        td { padding: 10px 12px; font-size: 13px; color: #333; border-bottom: 1px solid #f9f9f9; }
        tr:last-child td { border-bottom: none; }

        .empty-state { text-align: center; padding: 24px; color: #aaa; font-size: 13px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-logo">WashGo <span>Panel Admin</span></div>
        <nav class="sidebar-menu">
            <div class="menu-section">Menu</div>
            <a href="{{ route('admin.dashboard') }}" class="menu-item">📊 Dashboard</a>
            <a href="{{ route('admin.pelanggan.index') }}" class="menu-item active">👥 Pelanggan</a>
            <a href="#" class="menu-item">🧹 Karyawan</a>
            <a href="#" class="menu-item">📦 Paket Layanan</a>
            <a href="#" class="menu-item">🧾 Pesanan</a>
            <a href="#" class="menu-item">🗺️ Peta Lokasi</a>
        </nav>
        <div class="logout-form">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Keluar</button>
            </form>
        </div>
    </div>

    <div class="main">
        <div class="topbar">
            <div style="display:flex;align-items:center;gap:12px;">
                <a href="{{ route('admin.pelanggan.index') }}" class="btn-back">← Kembali</a>
                <h1>Detail Pelanggan</h1>
            </div>
            <span class="admin-badge">{{ auth()->user()->name }}</span>
        </div>

        <div class="grid">
            {{-- Info Pelanggan --}}
            <div class="card">
                <div class="avatar-lg">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <h2 style="text-align:center;border:none;margin-bottom:20px;">{{ $user->name }}</h2>
                <div class="info-label">Email</div>
                <div class="info-value">{{ $user->email }}</div>
                <div class="info-label">No. HP</div>
                <div class="info-value">{{ $user->phone ?? '-' }}</div>
                <div class="info-label">Status Akun</div>
                <div class="info-value">
                    <span class="badge {{ $user->is_active ? 'badge-active' : 'badge-inactive' }}">
                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <div class="info-label">Bergabung Sejak</div>
                <div class="info-value">{{ $user->created_at->format('d M Y') }}</div>

                <form action="{{ route('admin.pelanggan.toggle', $user) }}" method="POST" style="margin-top:8px;">
                    @csrf
                    <button type="submit"
                        style="width:100%;padding:10px;border:none;border-radius:8px;font-size:13px;cursor:pointer;background:{{ $user->is_active ? '#ffebee' : '#e8f5e9' }};color:{{ $user->is_active ? '#c62828' : '#2e7d32' }};"
                        onclick="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun ini?')">
                        {{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                    </button>
                </form>
            </div>

            {{-- Riwayat Pesanan --}}
            <div class="card">
                <h2>Riwayat Pesanan Terakhir</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Paket</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesanan as $p)
                        <tr>
                            <td><strong>{{ $p->order_code }}</strong></td>
                            <td>{{ $p->paket->nama ?? '-' }}</td>
                            <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge badge-{{ $p->badge_color }}">
                                    {{ $p->label_status }}
                                </span>
                            </td>
                            <td>{{ $p->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="empty-state">Belum ada riwayat pesanan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>