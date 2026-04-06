<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Karyawan — WashGo Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; display: flex; min-height: 100vh; }
        .sidebar { width: 240px; min-height: 100vh; background: #1A56A0; color: #fff; position: fixed; top: 0; left: 0; }
        .sidebar-logo { padding: 24px 20px; font-size: 22px; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-logo span { font-size: 13px; font-weight: 400; display: block; opacity: 0.7; margin-top: 2px; }
        .sidebar-menu { padding: 16px 0; }
        .menu-item { display: flex; align-items: center; gap: 10px; padding: 12px 20px; font-size: 14px; color: rgba(255,255,255,0.8); text-decoration: none; transition: background 0.2s; }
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
        .admin-badge { background: #1A56A0; color: #fff; padding: 6px 14px; border-radius: 20px; font-size: 12px; }

        .card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); padding: 24px; max-width: 600px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 13px; font-weight: 500; color: #444; margin-bottom: 6px; }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%; padding: 10px 14px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s;
        }
        input:focus { border-color: #1A56A0; }
        .input-error { border-color: #e74c3c !important; }
        .error-msg { font-size: 12px; color: #e74c3c; margin-top: 4px; }
        .form-hint { font-size: 11px; color: #aaa; margin-top: 4px; }
        .form-actions { display: flex; gap: 12px; margin-top: 24px; }
        .btn-simpan { padding: 10px 24px; background: #1A56A0; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; }
        .btn-simpan:hover { background: #154080; }
        .btn-batal { padding: 10px 20px; background: #f0f0f0; color: #555; border: none; border-radius: 8px; font-size: 14px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-logo">WashGo <span>Panel Admin</span></div>
        <nav class="sidebar-menu">
            <div class="menu-section">Menu</div>
            <a href="{{ route('admin.dashboard') }}" class="menu-item">📊 Dashboard</a>
            <a href="{{ route('admin.pelanggan.index') }}" class="menu-item">👥 Pelanggan</a>
            <a href="{{ route('admin.karyawan.index') }}" class="menu-item active">🧹 Karyawan</a>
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
            <div class="topbar-left">
                <a href="{{ route('admin.karyawan.index') }}" class="btn-back">← Kembali</a>
                <h1>Edit Karyawan</h1>
            </div>
            <span class="admin-badge">{{ auth()->user()->name }}</span>
        </div>

        <div class="card">
            <form action="{{ route('admin.karyawan.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name"
                        value="{{ old('name', $user->name) }}"
                        class="{{ $errors->has('name') ? 'input-error' : '' }}">
                    @error('name')<p class="error-msg">{{ $message }}</p>@enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                        value="{{ old('email', $user->email) }}"
                        class="{{ $errors->has('email') ? 'input-error' : '' }}">
                    @error('email')<p class="error-msg">{{ $message }}</p>@enderror
                </div>

                <div class="form-group">
                    <label for="phone">Nomor HP</label>
                    <input type="text" id="phone" name="phone"
                        value="{{ old('phone', $user->phone) }}"
                        class="{{ $errors->has('phone') ? 'input-error' : '' }}">
                    @error('phone')<p class="error-msg">{{ $message }}</p>@enderror
                </div>

                <div class="form-group">
                    <label for="password">Password Baru</label>
                    <input type="password" id="password" name="password"
                        placeholder="Kosongkan jika tidak ingin mengubah password"
                        class="{{ $errors->has('password') ? 'input-error' : '' }}">
                    @error('password')<p class="error-msg">{{ $message }}</p>@enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru">
                    <p class="form-hint">Kosongkan kedua field password jika tidak ingin mengubah password.</p>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                    <a href="{{ route('admin.karyawan.index') }}" class="btn-batal">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>