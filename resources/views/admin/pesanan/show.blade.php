<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan — WashGo Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        /* body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; display: flex; min-height: 100vh; }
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
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .topbar h1 { font-size: 20px; font-weight: 600; color: #1a2a3a; }
        .btn-back { padding: 8px 16px; background: #f0f0f0; color: #333; border-radius: 8px; text-decoration: none; font-size: 13px; }
        .admin-badge { background: #1A56A0; color: #fff; padding: 6px 14px; border-radius: 20px; font-size: 12px; } */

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


        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
        .card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); padding: 20px; }
        .card h2 { font-size: 14px; font-weight: 600; color: #1a2a3a; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid #f0f0f0; }
        .card-full { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 16px; }
        .card-full h2 { font-size: 14px; font-weight: 600; color: #1a2a3a; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid #f0f0f0; }

        .info-label { font-size: 11px; color: #888; font-weight: 500; text-transform: uppercase; margin-bottom: 3px; }
        .info-value { font-size: 14px; color: #1a2a3a; margin-bottom: 14px; }

        .badge { display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 500; }
        .badge-pending        { background: #fff3e0; color: #e65100; }
        .badge-dikonfirmasi   { background: #e3f2fd; color: #1565c0; }
        .badge-dalam_perjalanan { background: #f3e5f5; color: #6a1b9a; }
        .badge-tiba           { background: #e0f2f1; color: #00695c; }
        .badge-selesai        { background: #e8f5e9; color: #2e7d32; }
        .badge-dibatalkan     { background: #ffebee; color: #c62828; }

        .status-form { display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap; }
        .form-group { margin-bottom: 0; }
        label { display: block; font-size: 12px; font-weight: 500; color: #555; margin-bottom: 5px; }
        select { padding: 9px 14px; border: 1px solid #ddd; border-radius: 8px; font-size: 13px; outline: none; background: #fff; }
        select:focus { border-color: #1A56A0; }
        .btn-update { padding: 9px 20px; background: #1A56A0; color: #fff; border: none; border-radius: 8px; font-size: 13px; cursor: pointer; font-weight: 500; }
        .btn-update:hover { background: #154080; }

        .alert-success { background: #e8f5e9; color: #2e7d32; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; border: 1px solid #c8e6c9; }

        .map-placeholder { background: #f0f4f8; border: 1px dashed #ccc; border-radius: 8px; padding: 20px; text-align: center; color: #888; font-size: 13px; margin-top: 8px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-logo">WashGo <span>Panel Admin</span></div>
        <nav class="sidebar-menu">
            <div class="menu-section">Menu</div>
            <a href="{{ route('admin.dashboard') }}" class="menu-item">
                <i class="fa-solid fa-chart-line menu-dashboard"></i></a>
            <a href="{{ route('admin.pelanggan.index') }}" class="menu-item">
                <i class="fa-solid fa-users menu-pelanggan"></i></a>
            <a href="{{ route('admin.karyawan.index') }}" class="menu-item">
                <i class="fa-solid fa-user-tie menu-karyawan"></i></a>
            <a href="{{ route('admin.paket.index') }}" class="menu-item">
                <i class="fa-solid fa-inbox menu-paket"></i></a>
            <a href="{{ route('admin.pesanan.index') }}" class="menu-item active">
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

    <div class="main">
        <div class="topbar">
            <div class="topbar-left">
                <a href="{{ route('admin.pesanan.index') }}" class="btn-back">← Kembali</a>
                <h1>Detail Pesanan</h1>
            </div>
            <span class="admin-badge">{{ auth()->user()->name }}</span>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        {{-- Update Status --}}
        <div class="card-full">
            <h2>Update Status Pesanan</h2>
            <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:16px;">
                <div>
                    <div class="info-label">Status Saat Ini</div>
                    <span class="badge badge-{{ $pesanan->status }}">{{ $pesanan->label_status }}</span>
                </div>
                <div style="font-size:20px;color:#ccc;">→</div>
                <form action="{{ route('admin.pesanan.updateStatus', $pesanan) }}" method="POST">
                    @csrf
                    <div class="status-form">
                        <div class="form-group">
                            <label>Ubah Status</label>
                            <select name="status">
                                <option value="pending"           {{ $pesanan->status === 'pending'           ? 'selected' : '' }}>Menunggu</option>
                                <option value="dikonfirmasi"      {{ $pesanan->status === 'dikonfirmasi'      ? 'selected' : '' }}>Dikonfirmasi</option>
                                <option value="dalam_perjalanan"  {{ $pesanan->status === 'dalam_perjalanan'  ? 'selected' : '' }}>Dalam Perjalanan</option>
                                <option value="tiba"              {{ $pesanan->status === 'tiba'              ? 'selected' : '' }}>Tiba di Lokasi</option>
                                <option value="selesai"           {{ $pesanan->status === 'selesai'           ? 'selected' : '' }}>Selesai</option>
                                <option value="dibatalkan"        {{ $pesanan->status === 'dibatalkan'        ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Assign Karyawan</label>
                            <select name="karyawan_id">
                                <option value="">-- Pilih karyawan --</option>
                                @foreach($karyawan as $k)
                                    <option value="{{ $k->id }}" {{ $pesanan->karyawan_id === $k->id ? 'selected' : '' }}>
                                        {{ $k->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn-update">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="grid">
            {{-- Info Pesanan --}}
            <div class="card">
                <h2>Info Pesanan</h2>
                <div class="info-label">Kode Pesanan</div>
                <div class="info-value"><strong>{{ $pesanan->order_code }}</strong></div>
                <div class="info-label">Paket Layanan</div>
                <div class="info-value">{{ $pesanan->paket->nama ?? '-' }}</div>
                <div class="info-label">Harga</div>
                <div class="info-value">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</div>
                <div class="info-label">Tipe</div>
                <div class="info-value">{{ $pesanan->tipe === 'on_demand' ? 'On-Demand (Langsung)' : 'Terjadwal' }}</div>
                @if($pesanan->scheduled_at)
                <div class="info-label">Jadwal</div>
                <div class="info-value">{{ $pesanan->scheduled_at->format('d M Y H:i') }}</div>
                @endif
                <div class="info-label">Waktu Pesan</div>
                <div class="info-value">{{ $pesanan->created_at->format('d M Y H:i') }}</div>
                @if($pesanan->catatan)
                <div class="info-label">Catatan Pelanggan</div>
                <div class="info-value">{{ $pesanan->catatan }}</div>
                @endif
            </div>

            {{-- Info Pelanggan & Karyawan --}}
            <div class="card">
                <h2>Pelanggan & Karyawan</h2>
                <div class="info-label">Nama Pelanggan</div>
                <div class="info-value">{{ $pesanan->pelanggan->name ?? '-' }}</div>
                <div class="info-label">Email Pelanggan</div>
                <div class="info-value">{{ $pesanan->pelanggan->email ?? '-' }}</div>
                <div class="info-label">HP Pelanggan</div>
                <div class="info-value">{{ $pesanan->pelanggan->phone ?? '-' }}</div>
                <div class="info-label">Karyawan Bertugas</div>
                <div class="info-value">{{ $pesanan->karyawan->name ?? 'Belum diassign' }}</div>
                @if($pesanan->selesai_at)
                <div class="info-label">Selesai Pada</div>
                <div class="info-value">{{ $pesanan->selesai_at->format('d M Y H:i') }}</div>
                @endif
            </div>
        </div>

        {{-- Lokasi Pelanggan --}}
        <div class="card-full">
            <h2>Lokasi Pelanggan</h2>
            <div class="info-label">Alamat</div>
            <div class="info-value">{{ $pesanan->alamat }}</div>
            <div class="info-label">Koordinat</div>
            <div class="info-value">{{ $pesanan->latitude }}, {{ $pesanan->longitude }}</div>
            <div class="map-placeholder">
                🗺️ Tampilan peta akan ditambahkan setelah integrasi Google Maps API
                <br>
                <a href="https://maps.google.com/?q={{ $pesanan->latitude }},{{ $pesanan->longitude }}"
                   target="_blank"
                   style="color:#1A56A0;font-size:12px;margin-top:6px;display:inline-block;">
                   Buka di Google Maps →
                </a>
            </div>
        </div>
    </div>
</body>
</html>