<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Mie Prik</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        /* ── Notification Dropdown ── */
        .notif-wrap { position: relative; }
        .notification-btn { position: relative; cursor: pointer; width: 42px; height: 42px; border-radius: 12px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; transition: background 0.2s; user-select: none; }
        .notification-btn:hover { background: rgba(255,255,255,0.1); }
        .notification-badge { position: absolute; top: -6px; right: -6px; background: #ef4444; color: #fff; font-size: 0.65rem; font-weight: 800; min-width: 18px; height: 18px; border-radius: 9px; display: flex; align-items: center; justify-content: center; padding: 0 4px; border: 2px solid var(--admin-bg-dark, #111); transition: transform 0.2s; }
        .notification-badge.ping { animation: badge-ping 0.4s ease; }
        @keyframes badge-ping { 0%{transform:scale(1)} 50%{transform:scale(1.4)} 100%{transform:scale(1)} }
        .notification-badge.hidden { display: none; }

        .notif-dropdown { display: none; position: absolute; top: calc(100% + 12px); right: 0; width: 340px; background: #1a1a1a; border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.6); z-index: 9999; overflow: hidden; }
        .notif-dropdown.open { display: block; animation: notif-in 0.2s ease; }
        @keyframes notif-in { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }

        .notif-header { display: flex; align-items: center; justify-content: space-between; padding: 1rem 1.2rem 0.75rem; border-bottom: 1px solid rgba(255,255,255,0.07); }
        .notif-title { font-weight: 700; font-size: 0.9rem; color: #fff; }
        .notif-see-all { font-size: 0.78rem; color: var(--admin-primary, #ffc107); text-decoration: none; font-weight: 600; }
        .notif-see-all:hover { text-decoration: underline; }

        .notif-list { max-height: 340px; overflow-y: auto; }
        .notif-list::-webkit-scrollbar { width: 4px; }
        .notif-list::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }

        .notif-item { display: flex; align-items: flex-start; gap: 0.75rem; padding: 0.85rem 1.2rem; border-bottom: 1px solid rgba(255,255,255,0.05); text-decoration: none; transition: background 0.15s; }
        .notif-item:hover { background: rgba(255,255,255,0.04); }
        .notif-item:last-child { border-bottom: none; }
        .notif-icon { width: 36px; height: 36px; border-radius: 10px; background: rgba(255,193,7,0.12); display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
        .notif-body { flex: 1; min-width: 0; }
        .notif-body-title { font-size: 0.82rem; font-weight: 700; color: #fff; margin-bottom: 0.15rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .notif-body-sub { font-size: 0.75rem; color: rgba(255,255,255,0.45); }
        .notif-time { font-size: 0.7rem; color: rgba(255,255,255,0.3); white-space: nowrap; flex-shrink: 0; margin-top: 2px; }

        .notif-empty { padding: 2rem 1.2rem; text-align: center; color: rgba(255,255,255,0.3); font-size: 0.85rem; }
        .notif-empty span { display: block; font-size: 2rem; margin-bottom: 0.5rem; }

        .notif-footer { padding: 0.75rem 1.2rem; border-top: 1px solid rgba(255,255,255,0.07); }
        .notif-footer a { display: block; text-align: center; background: rgba(255,193,7,0.1); color: var(--admin-primary, #ffc107); border: 1px solid rgba(255,193,7,0.2); border-radius: 8px; padding: 0.55rem; font-size: 0.82rem; font-weight: 600; text-decoration: none; transition: background 0.2s; }
        .notif-footer a:hover { background: rgba(255,193,7,0.2); }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">MB</div>
            <div>
                mieprik<br>
                <span style="font-size: 0.7rem; color: var(--admin-primary); font-weight: normal; letter-spacing: 1px;">ADMIN</span>
            </div>
        </div>
        
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span>🎛️</span> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <span>🧾</span> Orders
                </a>
            </li>
            <li>
                <a href="{{ route('admin.menus.index') }}" class="sidebar-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                    <span>🍴</span> Menus
                </a>
            </li>

            <li>
                <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <span>📊</span> Sales Report
                </a>
            </li>
            <li>
                <a href="{{ route('admin.settings') }}" class="sidebar-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <span>⚙️</span> Settings
                </a>
            </li>
        </ul>
        
        <div style="margin-top: auto;">
            <a href="{{ route('home') }}" class="sidebar-link" target="_blank">
                <span>←</span> Back to Website
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Topbar -->
        <header class="topbar">
            <div>
                <p class="welcome-text">Welcome back,</p>
                <p class="welcome-name">Admin Mie Prik</p>
            </div>
            <div class="topbar-right">

                <!-- Notification Bell -->
                <div class="notif-wrap" id="notifWrap">
                    <div class="notification-btn" id="notifBtn" onclick="toggleNotif(event)" title="Notifikasi Pesanan">
                        🔔
                        <div class="notification-badge hidden" id="notifBadge">0</div>
                    </div>

                    <!-- Dropdown -->
                    <div class="notif-dropdown" id="notifDropdown">
                        <div class="notif-header">
                            <span class="notif-title">🧾 Pesanan Menunggu</span>
                            <a href="{{ route('admin.orders.index') }}" class="notif-see-all">Lihat Semua</a>
                        </div>
                        <div class="notif-list" id="notifList">
                            <div class="notif-empty"><span>🔔</span>Belum ada pesanan baru</div>
                        </div>
                        <div class="notif-footer">
                            <a href="{{ route('admin.orders.index') }}">Buka Halaman Orders →</a>
                        </div>
                    </div>
                </div>

                <div class="profile-btn">
                    <div class="profile-avatar">A</div>
                    <div class="profile-info">
                        <span class="profile-name">Admin</span>
                        <span class="profile-role">Owner</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="content-wrapper">
            @yield('content')
        </div>
    </main>

    <script>
        const NOTIF_API   = '{{ route("admin.notifications") }}';
        const ORDERS_URL  = '{{ route("admin.orders.index") }}';
        const POLL_MS     = 15000; // 15 detik
        let lastCount     = -1;
        let dropdownOpen  = false;

        // ── Format waktu relatif ──
        function timeAgo(dateStr) {
            const diff = Math.floor((Date.now() - new Date(dateStr)) / 1000);
            if (diff < 60)  return diff + 's lalu';
            if (diff < 3600) return Math.floor(diff/60) + 'm lalu';
            return Math.floor(diff/3600) + 'j lalu';
        }

        // ── Format rupiah ──
        function rupiah(n) {
            return 'Rp ' + parseInt(n).toLocaleString('id-ID');
        }

        // ── Render daftar notifikasi ──
        function renderNotifs(orders) {
            const list = document.getElementById('notifList');
            if (!orders.length) {
                list.innerHTML = '<div class="notif-empty"><span>✅</span>Tidak ada pesanan menunggu</div>';
                return;
            }
            list.innerHTML = orders.map(o => `
                <a class="notif-item" href="${ORDERS_URL}">
                    <div class="notif-icon">🛒</div>
                    <div class="notif-body">
                        <div class="notif-body-title">${o.queue_number} — ${o.customer_name}</div>
                        <div class="notif-body-sub">${rupiah(o.total_price)} · ${o.payment_method}</div>
                    </div>
                    <div class="notif-time">${timeAgo(o.created_at)}</div>
                </a>
            `).join('');
        }

        // ── Update badge ──
        function updateBadge(count) {
            const badge = document.getElementById('notifBadge');
            if (count > 0) {
                badge.textContent = count > 99 ? '99+' : count;
                badge.classList.remove('hidden');
                if (count > lastCount && lastCount >= 0) {
                    badge.classList.add('ping');
                    setTimeout(() => badge.classList.remove('ping'), 500);
                    playBeep();
                }
            } else {
                badge.classList.add('hidden');
            }
        }

        // ── Suara notifikasi sederhana ──
        function playBeep() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain); gain.connect(ctx.destination);
                osc.type = 'sine'; osc.frequency.value = 880;
                gain.gain.setValueAtTime(0.3, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.4);
                osc.start(ctx.currentTime); osc.stop(ctx.currentTime + 0.4);
            } catch(e) {}
        }

        // ── Fetch dari API ──
        async function fetchNotifs() {
            try {
                const res  = await fetch(NOTIF_API);
                const data = await res.json();
                updateBadge(data.count);
                renderNotifs(data.orders || []);
                lastCount = data.count;
            } catch(e) { /* silent fail */ }
        }

        // ── Toggle dropdown ──
        function toggleNotif(e) {
            e.stopPropagation();
            const dd = document.getElementById('notifDropdown');
            dropdownOpen = !dropdownOpen;
            dd.classList.toggle('open', dropdownOpen);
            if (dropdownOpen) fetchNotifs();
        }

        // ── Tutup saat klik luar ──
        document.addEventListener('click', function(e) {
            if (!document.getElementById('notifWrap').contains(e.target)) {
                document.getElementById('notifDropdown').classList.remove('open');
                dropdownOpen = false;
            }
        });

        // ── Jalankan polling ──
        fetchNotifs();
        setInterval(fetchNotifs, POLL_MS);
    </script>

</body>
</html>


