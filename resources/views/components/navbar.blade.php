<header id="main-header">
    <div class="container nav">
        <a href="{{ route('home') }}" class="brand" style="display: flex; align-items: center; gap: 0.5rem;">
            <img src="{{ asset('images/logo.png') }}" alt="Mie Prik Logo" style="height: clamp(35px, 5vw, 55px); width: auto; object-fit: contain;">
            <div>Mie<span> Prik</span></div>
        </a>
        
        <button class="mobile-menu-btn" id="mobileMenuBtn">
            ☰
        </button>
        <div class="nav-links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('menu.index') }}">Menu</a>
            <a href="{{ route('leaderboard.index') }}">Leaderboard</a>
            <a href="{{ route('kontak.index') }}">Kontak</a>
            <a href="{{ route('tracking.index') }}" style="color: rgba(255,255,255,0.6);">Lacak Pesanan</a>
            <a href="{{ route('cart.index') }}" class="btn" style="padding: 0.65rem 1.4rem; font-size: 0.9rem; border-radius: 50px;">
                Keranjang
                @if(session('cart') && count(session('cart')) > 0)
                <span style="background: rgba(0,0,0,0.3); padding: 0.1rem 0.5rem; border-radius: 20px; margin-left: 0.3rem; font-size: 0.8rem;">{{ count(session('cart')) }}</span>
                @endif
            </a>
        </div>
    </div>
</header>


