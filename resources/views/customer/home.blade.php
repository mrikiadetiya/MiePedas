@extends('layouts.customer')

@section('content')

{{-- ── HERO ── --}}
<section class="hero">
    <div class="hero-inner">
        <div class="hero-eyebrow">Mie Prik Spesial</div>
        <h1>Sensasi Pedas yang<br><span class="text-primary">Bikin Nagih!</span></h1>
        <p>Mie pedas racikan khas Nusantara dengan bumbu rahasia pilihan. Rasakan perpaduan pedas, gurih, dan nikmat dalam setiap suapan.</p>
        <div class="hero-actions">
            <a href="{{ route('menu.index') }}" class="btn">Pesan Sekarang</a>
            <a href="{{ route('menu.index') }}" class="btn btn-outline">Explore Menu</a>
        </div>
    </div>
</section>

{{-- ── MENU HIGHLIGHT ── --}}
<section class="section-padding">
    <div class="container">
        <div class="section-heading">
            <span class="section-eyebrow">Our Menu</span>
            <h2>Menu Favorit <span class="text-primary">Pelanggan</span></h2>
            <p>Pilihan menu terbaik yang selalu menjadi andalan setiap harinya.</p>
        </div>

        <div class="menu-grid">
            @forelse($menus as $menu)
            <div class="menu-card">
                <div style="overflow: hidden; position: relative;">
                    <img src="{{ $menu->image ?? asset('images/produk.png') }}"
                         alt="{{ $menu->name }}" class="menu-card-img">
                    <span class="menu-card-badge">Best Seller</span>
                </div>
                <div class="menu-card-body">
                    <div class="menu-card-meta">
                        <span class="menu-card-cat">{{ $menu->category->name ?? 'Special' }}</span>
                        <span class="menu-card-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                    </div>
                    <h3 class="menu-card-name">{{ $menu->name }}</h3>
                    <p class="menu-card-desc">{{ Str::limit($menu->description, 75) }}</p>
                    <button type="button" onclick="openCartModal({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }})" class="btn menu-card-btn" style="width: 100%;">Tambah ke Keranjang</button>
                </div>
            </div>
            @empty
            <div class="menu-card">
                <div style="overflow: hidden; position: relative;">
                    <img src="{{ asset('images/produk.png') }}" alt="Mie Prik Original" class="menu-card-img">
                    <span class="menu-card-badge">Best Seller</span>
                </div>
                <div class="menu-card-body">
                    <div class="menu-card-meta">
                        <span class="menu-card-cat">Noodles</span>
                        <span class="menu-card-price">Rp 25.000</span>
                    </div>
                    <h3 class="menu-card-name">Mie Prik Original</h3>
                    <p class="menu-card-desc">Mie kenyal dengan bumbu pedas manis gurih, ditambah telur mata sapi dan taburan ayam cincang spesial.</p>
                    <a href="{{ route('menu.index') }}" class="btn menu-card-btn" style="display: block; text-align: center;">Lihat Semua Menu</a>
                </div>
            </div>
            <div class="menu-card">
                <div style="overflow: hidden; position: relative;">
                    <img src="{{ asset('images/produk.png') }}" alt="Mie Prik Level 5" class="menu-card-img">
                    <span class="menu-card-badge">Terpedas</span>
                </div>
                <div class="menu-card-body">
                    <div class="menu-card-meta">
                        <span class="menu-card-cat">Noodles</span>
                        <span class="menu-card-price">Rp 32.000</span>
                    </div>
                    <h3 class="menu-card-name">Mie Prik Level 5</h3>
                    <p class="menu-card-desc">Untuk jiwa pemberani! Kepedasan ekstrem dari cabai Carolina Reaper asli yang akan menguji nyalimu.</p>
                    <a href="{{ route('menu.index') }}" class="btn menu-card-btn" style="display: block; text-align: center;">Lihat Semua Menu</a>
                </div>
            </div>
            <div class="menu-card">
                <div style="overflow: hidden; position: relative;">
                    <img src="{{ asset('images/produk.png') }}" alt="Mie Prik Kuah" class="menu-card-img">
                    <span class="menu-card-badge" style="background: rgba(255,255,255,0.15); color: white; backdrop-filter: blur(4px);">Rekomendasi</span>
                </div>
                <div class="menu-card-body">
                    <div class="menu-card-meta">
                        <span class="menu-card-cat">Kuah</span>
                        <span class="menu-card-price">Rp 20.000</span>
                    </div>
                    <h3 class="menu-card-name">Mie Prik Kuah Pedas</h3>
                    <p class="menu-card-desc">Kuah kaldu kental berpadu cabai asli, cocok dinikmati kapan saja terutama saat cuaca dingin.</p>
                    <a href="{{ route('menu.index') }}" class="btn menu-card-btn" style="display: block; text-align: center;">Lihat Semua Menu</a>
                </div>
            </div>
            @endforelse
        </div>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="{{ route('menu.index') }}" class="btn btn-outline" style="padding: 0.9rem 2.5rem;">Lihat Semua Menu &rarr;</a>
        </div>
    </div>
</section>



{{-- ── TENTANG KAMI ── --}}
<section class="section-padding">
    <div class="container">
        <div class="about-grid">
            <div class="about-img-wrap">
                <img src="../images/produk.png" alt="Dapur Mie Prik">
                 </div>
            <div class="about-content">
                <span class="about-content-eyebrow">Tentang Kami</span>
                <h2>Cerita di Balik<br><span class="text-primary">Mie Prik</span></h2>
                <p>Berawal dari sebuah kedai kecil dengan tekad besar, Mie Prik hadir untuk menjawab tantangan para pecinta pedas yang tidak pernah puas dengan rasa yang biasa-biasa saja.</p>
                <p>Kami meracik bumbu dari rempah-rempah pilihan Nusantara, dipadukan dengan teknik memasak modern yang mengunci cita rasa di setiap helaian mie. Setiap porsi bukan sekadar makanan itu sebuah pengalaman.</p>
                <div style="margin-top: 2.5rem;">
                    <a href="{{ route('kontak.index') }}" class="btn btn-outline" style="padding: 0.85rem 2rem;">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ── KONTAK ── --}}
<section class="section-padding">
    <div class="container">
        <div class="section-heading">
            <span class="section-eyebrow">Lokasi & Kontak</span>
            <h2>Hubungi <span class="text-primary">Kami</span></h2>
        </div>
        <div class="kontak-grid">
            <div>
                <div class="kontak-item">
                    <div class="kontak-icon">📍</div>
                    <div>
                        <h5>Alamat</h5>
                        <p>Politeknik Negeri Tanah Laut, Pelaihari, Kalimantan Selatan</p>
                    </div>
                </div>
                <div class="kontak-item">
                    <div class="kontak-icon">📞</div>
                    <div>
                        <h5>Telepon / WhatsApp</h5>
                        <p>+62 815 2846 8847</p>
                    </div>
                </div>
                <div class="kontak-item">
                    <div class="kontak-icon">🕒</div>
                    <div>
                        <h5>Jam Operasional</h5>
                        <p>Setiap Hari: 08.00 - 16.00 WITA</p>
                    </div>
                </div>
                <div class="kontak-item">
                    <div class="kontak-icon">✉️</div>
                    <div>
                        <h5>Email</h5>
                        <p>mieprik123@gmail.com</p>
                    </div>
                </div>
            </div>
            <div class="kontak-map" style="min-height: 380px;">
                <iframe src="https://maps.google.com/maps?q=Politeknik%20Negeri%20Tanah%20Laut&t=&z=15&ie=UTF8&iwloc=&output=embed"
                    width="100%" height="100%" style="border:0; min-height: 380px;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</section>

@endsection



