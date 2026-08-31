<footer>
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="{{ route('home') }}" class="brand" style="margin-bottom: 1.2rem; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <img src="{{ asset('images/logo.png') }}" alt="Mie Prik Logo" style="height: 40px; width: auto; object-fit: contain;">
                    <div>Mie<span style="color: var(--primary);">Prik</span></div>
                </a>
                <p style="color: rgba(255,255,255,0.45); font-size: 0.9rem; line-height: 1.8; margin-top: 1rem; margin-bottom: 1.5rem;">Mie pedas dengan bumbu rempah pilihan, dijamin bikin nagih. Rasakan sensasi pedas yang sesungguhnya!</p>
                <div style="display: flex; gap: 0.8rem;">
                    <a href="https://www.instagram.com/mie.prik" target="_blank" rel="noopener noreferrer" class="contact-icon" title="Instagram @mie.prik" style="display: flex; align-items: center; justify-content: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div>
                <h4 class="footer-title">Halaman</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('menu.index') }}">Menu</a></li>
                    <li><a href="{{ route('leaderboard.index') }}">Leaderboard</a></li>
                    <li><a href="{{ route('kontak.index') }}">Kontak</a></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-title">Menu Kami</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('menu.index') }}">Mie Prik</a></li>
                    <li><a href="{{ route('menu.index') }}">Cappucino Cincau</a></li>
                    <li><a href="{{ route('menu.index') }}">Lemon Squash</a></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-title">Kontak</h4>
                <ul class="footer-links" style="display: flex; flex-direction: column; gap: 0.9rem;">
                    <li style="display: flex; gap: 0.8rem;">
                        <span style="color: var(--primary);">📍</span>
                        <span style="color: rgba(255,255,255,0.45); font-size: 0.9rem;">Politeknik Negeri Tanah Laut, Pelaihari, Kalimantan Selatan</span>
                    </li>
                    <li style="display: flex; gap: 0.8rem;">
                        <span style="color: var(--primary);">📞</span>
                        <span style="color: rgba(255,255,255,0.45); font-size: 0.9rem;">+62 815 2846 8847</span>
                    </li>
                    <li style="display: flex; gap: 0.8rem;">
                        <span style="color: var(--primary);">✉️</span>
                        <span style="color: rgba(255,255,255,0.45); font-size: 0.9rem;">mieprik123@gmail.com</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 Mie Prik. All rights reserved. Dibuat dengan Cinta untuk pecinta pedas.</p>
        </div>
    </div>
</footer>


