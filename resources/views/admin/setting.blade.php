@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Settings</h1>
        <p>Manage your store configuration</p>
    </div>
    <button class="btn-add-menu" onclick="saveSettings()">💾 Save Changes</button>
</div>

<div style="display: grid; grid-template-columns: 260px 1fr; gap: 2rem; align-items: start;">

    <!-- Settings Sidebar Nav -->
    <div class="panel" style="padding: 1rem;">
        <ul style="list-style: none;">
            <li>
                <a href="#store-info" class="settings-nav-link active" onclick="switchTab(this, 'store-info')">
                    🏪 Store Information
                </a>
            </li>
            <li>
                <a href="#operating-hours" class="settings-nav-link" onclick="switchTab(this, 'operating-hours')">
                    🕒 Operating Hours
                </a>
            </li>
            <li>
                <a href="#payment" class="settings-nav-link" onclick="switchTab(this, 'payment')">
                    💳 Payment Methods
                </a>
            </li>
            <li>
                <a href="#notifications" class="settings-nav-link" onclick="switchTab(this, 'notifications')">
                    🔔 Notifications
                </a>
            </li>
            <li>
                <a href="#account" class="settings-nav-link" onclick="switchTab(this, 'account')">
                    👤 Account & Security
                </a>
            </li>
        </ul>
    </div>

    <!-- Settings Content Panels -->
    <div>

        <!-- Store Information -->
        <div id="store-info" class="settings-panel panel active">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--admin-border);">
                <div style="width: 45px; height: 45px; background: rgba(255,193,7,0.1); color: var(--admin-primary); border-radius: 12px; display: flex; justify-content: center; align-items: center; font-size: 1.3rem;">🏪</div>
                <div>
                    <h3 style="font-size: 1.2rem;">Store Information</h3>
                    <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Your public-facing store details</p>
                </div>
            </div>

            <!-- Store Logo -->
            <div class="settings-field">
                <label class="settings-label">Store Logo</label>
                <div style="display: flex; align-items: center; gap: 1.5rem;">
                    <div style="width: 80px; height: 80px; background: var(--admin-primary); border-radius: 16px; display: flex; justify-content: center; align-items: center; font-size: 2rem; font-weight: 800; color: #000;">M</div>
                    <div>
                        <button class="btn-outline-small">📁 Upload Image</button>
                        <p style="color: var(--admin-text-muted); font-size: 0.82rem; margin-top: 0.5rem;">PNG, JPG up to 2MB. Recommended: 200x200px</p>
                    </div>
                </div>
            </div>

            <div class="settings-grid-2">
                <div class="settings-field">
                    <label class="settings-label">Store Name</label>
                    <input type="text" class="settings-input" value="Mie Prik">
                </div>
                <div class="settings-field">
                    <label class="settings-label">Store Tagline</label>
                    <input type="text" class="settings-input" value="Sudah Pasti Pecah!!!!">
                </div>
            </div>

            <div class="settings-field">
                <label class="settings-label">Store Address</label>
                <textarea class="settings-input" rows="2" style="resize: vertical;">Jl. Soekarno Hatta No. 123, Malang, Jawa Timur 65145</textarea>
            </div>

            <div class="settings-grid-2">
                <div class="settings-field">
                    <label class="settings-label">Phone / WhatsApp</label>
                    <input type="text" class="settings-input" value="+62 812 3456 7890">
                </div>
                <div class="settings-field">
                    <label class="settings-label">Email</label>
                    <input type="email" class="settings-input" value="halo@mieprik.com">
                </div>
            </div>

            <div class="settings-field">
                <label class="settings-label">Google Maps Embed URL</label>
                <input type="text" class="settings-input" value="https://www.google.com/maps/embed?pb=...">
            </div>
        </div>

        <!-- Operating Hours -->
        <div id="operating-hours" class="settings-panel panel" style="display: none;">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--admin-border);">
                <div style="width: 45px; height: 45px; background: rgba(255,193,7,0.1); color: var(--admin-primary); border-radius: 12px; display: flex; justify-content: center; align-items: center; font-size: 1.3rem;">🕒</div>
                <div>
                    <h3 style="font-size: 1.2rem;">Operating Hours</h3>
                    <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Set your daily store schedule</p>
                </div>
            </div>

            @php
                $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            @endphp

            @foreach($days as $day)
            <div class="hour-row">
                <div style="display: flex; align-items: center; gap: 1rem; min-width: 160px;">
                    <label class="toggle">
                        <input type="checkbox" {{ $day !== 'Minggu' ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                    <span style="font-weight: 500; color: {{ $day !== 'Minggu' ? 'var(--admin-text-light)' : 'var(--admin-text-muted)' }};">{{ $day }}</span>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem; flex: 1;">
                    <input type="time" class="settings-input" value="{{ $day !== 'Minggu' ? '10:00' : '' }}" style="max-width: 150px; {{ $day === 'Minggu' ? 'opacity:0.4;' : '' }}">
                    <span style="color: var(--admin-text-muted);">–</span>
                    <input type="time" class="settings-input" value="{{ $day !== 'Minggu' ? '22:00' : '' }}" style="max-width: 150px; {{ $day === 'Minggu' ? 'opacity:0.4;' : '' }}">
                    @if($day === 'Minggu')
                    <span class="status-pill status-completed" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Tutup</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Payment Methods -->
        <div id="payment" class="settings-panel panel" style="display: none;">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--admin-border);">
                <div style="width: 45px; height: 45px; background: rgba(255,193,7,0.1); color: var(--admin-primary); border-radius: 12px; display: flex; justify-content: center; align-items: center; font-size: 1.3rem;">💳</div>
                <div>
                    <h3 style="font-size: 1.2rem;">Payment Methods</h3>
                    <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Choose which payments to accept</p>
                </div>
            </div>

            <!-- Cash -->
            <div class="payment-card">
                <div style="display: flex; align-items: center; gap: 1.5rem; flex: 1;">
                    <div style="width: 50px; height: 50px; background: rgba(16,185,129,0.1); color: #10b981; border-radius: 12px; display: flex; justify-content: center; align-items: center; font-size: 1.5rem;">💵</div>
                    <div>
                        <h4 style="margin-bottom: 0.3rem;">Cash</h4>
                        <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Pembayaran tunai di kasir</p>
                    </div>
                </div>
                <label class="toggle" style="flex-shrink: 0;">
                    <input type="checkbox" checked>
                    <span class="slider"></span>
                </label>
            </div>

            <!-- QRIS -->
            <div class="payment-card">
                <div style="display: flex; align-items: center; gap: 1.5rem; flex: 1;">
                    <div style="width: 50px; height: 50px; background: rgba(96,165,250,0.1); color: #60a5fa; border-radius: 12px; display: flex; justify-content: center; align-items: center; font-size: 1.5rem;">📱</div>
                    <div>
                        <h4 style="margin-bottom: 0.3rem;">QRIS</h4>
                        <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Scan & bayar via semua e-wallet</p>
                    </div>
                </div>
                <label class="toggle" style="flex-shrink: 0;">
                    <input type="checkbox" checked>
                    <span class="slider"></span>
                </label>
            </div>

            <!-- QRIS Upload -->
            <div class="settings-field" style="margin-top: 1rem;">
                <label class="settings-label">Upload QR Code Pembayaran</label>
                <div style="display: flex; align-items: center; gap: 1.5rem;">
                    <div style="width: 100px; height: 100px; background: white; border-radius: 12px; display: flex; justify-content: center; align-items: center; font-size: 2.5rem;">📷</div>
                    <div>
                        <button class="btn-outline-small">📁 Upload QR Image</button>
                        <p style="color: var(--admin-text-muted); font-size: 0.82rem; margin-top: 0.5rem;">Gambar QRIS akan ditampilkan saat pelanggan checkout.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <div id="notifications" class="settings-panel panel" style="display: none;">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--admin-border);">
                <div style="width: 45px; height: 45px; background: rgba(255,193,7,0.1); color: var(--admin-primary); border-radius: 12px; display: flex; justify-content: center; align-items: center; font-size: 1.3rem;">🔔</div>
                <div>
                    <h3 style="font-size: 1.2rem;">Notifications</h3>
                    <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Manage alert preferences</p>
                </div>
            </div>

            <div class="notif-row">
                <div>
                    <h4 style="margin-bottom: 0.3rem;">Pesanan Baru Masuk</h4>
                    <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Tampilkan notifikasi setiap ada pesanan baru dari pelanggan.</p>
                </div>
                <label class="toggle"><input type="checkbox" checked><span class="slider"></span></label>
            </div>

            <div class="notif-row">
                <div>
                    <h4 style="margin-bottom: 0.3rem;">Pesanan Dibatalkan</h4>
                    <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Beri tahu admin jika pesanan dibatalkan atau timeout.</p>
                </div>
                <label class="toggle"><input type="checkbox" checked><span class="slider"></span></label>
            </div>

            <div class="notif-row">
                <div>
                    <h4 style="margin-bottom: 0.3rem;">Laporan Harian Otomatis</h4>
                    <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Kirim ringkasan penjualan harian setiap jam 23.00.</p>
                </div>
                <label class="toggle"><input type="checkbox"><span class="slider"></span></label>
            </div>

            <div class="notif-row">
                <div>
                    <h4 style="margin-bottom: 0.3rem;">Notifikasi Suara</h4>
                    <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Mainkan suara notifikasi ketika ada pesanan baru.</p>
                </div>
                <label class="toggle"><input type="checkbox" checked><span class="slider"></span></label>
            </div>
        </div>

        <!-- Account & Security -->
        <div id="account" class="settings-panel panel" style="display: none;">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--admin-border);">
                <div style="width: 45px; height: 45px; background: rgba(255,193,7,0.1); color: var(--admin-primary); border-radius: 12px; display: flex; justify-content: center; align-items: center; font-size: 1.3rem;">👤</div>
                <div>
                    <h3 style="font-size: 1.2rem;">Account & Security</h3>
                    <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Manage your login credentials</p>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 2rem; margin-bottom: 2rem; padding: 1.5rem; background: var(--admin-bg-dark); border-radius: 16px; border: 1px solid var(--admin-border);">
                <div style="width: 70px; height: 70px; background: var(--admin-primary); border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 2rem; font-weight: 800; color: #000; flex-shrink: 0;">A</div>
                <div>
                    <h3 style="margin-bottom: 0.2rem;">Admin</h3>
                    <p style="color: var(--admin-primary); font-size: 0.9rem;">Owner · Super Admin</p>
                    <p style="color: var(--admin-text-muted); font-size: 0.85rem; margin-top: 0.2rem;">admin@mieprik.com</p>
                </div>
            </div>

            <div class="settings-grid-2">
                <div class="settings-field">
                    <label class="settings-label">Full Name</label>
                    <input type="text" class="settings-input" value="Admin">
                </div>
                <div class="settings-field">
                    <label class="settings-label">Email</label>
                    <input type="email" class="settings-input" value="admin@mieprik.com">
                </div>
            </div>

            <div style="padding-top: 2rem; border-top: 1px solid var(--admin-border); margin-top: 1rem;">
                <h4 style="margin-bottom: 1.5rem; color: var(--admin-text-muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Change Password</h4>
                <div class="settings-field">
                    <label class="settings-label">Current Password</label>
                    <input type="password" class="settings-input" placeholder="••••••••">
                </div>
                <div class="settings-grid-2">
                    <div class="settings-field">
                        <label class="settings-label">New Password</label>
                        <input type="password" class="settings-input" placeholder="••••••••">
                    </div>
                    <div class="settings-field">
                        <label class="settings-label">Confirm New Password</label>
                        <input type="password" class="settings-input" placeholder="••••••••">
                    </div>
                </div>
            </div>

            <div style="padding-top: 2rem; border-top: 1px solid var(--admin-border); margin-top: 0.5rem;">
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 1.5rem; background: rgba(239, 68, 68, 0.05); border: 1px solid rgba(239, 68, 68, 0.15); border-radius: 12px;">
                    <div>
                        <h4 style="color: #ef4444; margin-bottom: 0.3rem;">Danger Zone</h4>
                        <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Logout dari semua sesi yang aktif.</p>
                    </div>
                    <a href="{{ route('admin.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="background: rgba(239,68,68,0.1); color: #ef4444; border: 1px solid rgba(239,68,68,0.3); padding: 0.7rem 1.4rem; border-radius: 10px; font-weight: 600; text-decoration: none;">🚪 Logout</a>
                    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">@csrf</form>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Toast Notification -->
<div id="toast" style="position: fixed; bottom: 2rem; right: 2rem; background: #10b981; color: white; padding: 1rem 1.5rem; border-radius: 12px; font-weight: 600; transform: translateY(100px); opacity: 0; transition: all 0.3s ease; z-index: 999;">
    ✅ Pengaturan berhasil disimpan!
</div>

<style>
.btn-add-menu {
    background: var(--admin-primary); color: #000;
    padding: 0.8rem 1.5rem; border-radius: 30px; font-weight: 700;
    font-size: 1rem; display: inline-flex; align-items: center; gap: 0.5rem;
    transition: 0.2s; text-decoration: none; border: none; cursor: pointer;
}
.btn-add-menu:hover { background: var(--admin-primary-hover); }
.btn-outline-small {
    background: transparent; border: 1px solid var(--admin-border);
    color: var(--admin-text-light); padding: 0.6rem 1.2rem; border-radius: 8px;
    cursor: pointer; font-size: 0.9rem; transition: 0.2s;
}
.btn-outline-small:hover { border-color: var(--admin-primary); color: var(--admin-primary); }

.settings-nav-link {
    display: flex; align-items: center; gap: 1rem;
    padding: 0.9rem 1.2rem; border-radius: 10px;
    color: var(--admin-text-muted); font-weight: 500;
    font-size: 0.95rem; margin-bottom: 0.3rem; cursor: pointer;
    text-decoration: none; transition: 0.2s;
}
.settings-nav-link:hover { background: rgba(255,255,255,0.03); color: var(--admin-text-light); }
.settings-nav-link.active { background: rgba(255,193,7,0.08); color: var(--admin-primary); border: 1px solid rgba(255,193,7,0.15); }

.settings-field { margin-bottom: 1.5rem; }
.settings-label { display: block; font-size: 0.9rem; font-weight: 600; color: var(--admin-text-muted); margin-bottom: 0.6rem; text-transform: uppercase; letter-spacing: 0.5px; }
.settings-input {
    width: 100%; padding: 0.9rem 1.2rem;
    background: var(--admin-bg-dark); border: 1px solid var(--admin-border);
    border-radius: 12px; color: var(--admin-text-light); font-size: 1rem;
    outline: none; transition: 0.2s;
}
.settings-input:focus { border-color: var(--admin-primary); }
.settings-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }

.hour-row {
    display: flex; align-items: center; gap: 2rem;
    padding: 1.2rem; background: var(--admin-bg-dark); border: 1px solid var(--admin-border);
    border-radius: 12px; margin-bottom: 1rem;
}
.payment-card {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1.5rem; background: var(--admin-bg-dark); border: 1px solid var(--admin-border);
    border-radius: 16px; margin-bottom: 1rem;
}
.notif-row {
    display: flex; align-items: center; justify-content: space-between; gap: 2rem;
    padding: 1.5rem; background: var(--admin-bg-dark); border: 1px solid var(--admin-border);
    border-radius: 16px; margin-bottom: 1rem;
}

/* Toggle */
.toggle { position: relative; display: inline-block; width: 48px; height: 26px; flex-shrink: 0; }
.toggle input { opacity: 0; width: 0; height: 0; }
.slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background: var(--admin-border); transition: 0.3s; border-radius: 34px; }
.slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px; background: white; transition: 0.3s; border-radius: 50%; }
.toggle input:checked + .slider { background: var(--admin-primary); }
.toggle input:checked + .slider:before { transform: translateX(22px); background: #000; }
</style>

<script>
function switchTab(el, tabId) {
    event.preventDefault();
    document.querySelectorAll('.settings-nav-link').forEach(l => l.classList.remove('active'));
    document.querySelectorAll('.settings-panel').forEach(p => p.style.display = 'none');
    el.classList.add('active');
    document.getElementById(tabId).style.display = 'block';
}

function saveSettings() {
    const toast = document.getElementById('toast');
    toast.style.transform = 'translateY(0)';
    toast.style.opacity = '1';
    setTimeout(() => {
        toast.style.transform = 'translateY(100px)';
        toast.style.opacity = '0';
    }, 3000);
}
</script>
@endsection


