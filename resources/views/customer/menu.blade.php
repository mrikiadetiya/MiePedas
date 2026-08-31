@extends('layouts.customer')

@section('content')

{{-- Page Hero --}}
<section style="padding-top: 60px; padding-bottom: 0.3rem; border-bottom: 1px solid var(--border-color);">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.8rem;">
            <div>
                <h1 style="font-size: clamp(1.4rem, 3vw, 1.8rem); font-weight: 800; letter-spacing: -0.5px;">Daftar Menu Kami</h1>
                <p style="color: var(--text-muted); margin-top: 0.2rem; font-size: 0.82rem;">Temukan cita rasa pedas yang bikin nagih setiap suapan</p>
            </div>
        </div>
    </div>
</section>

{{-- Menu Grid --}}
<section style="padding: 0.8rem 0 3rem;">
    <div class="container">

        @if($menus->isEmpty())
        <div style="text-align: center; padding: 5rem 0;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">🍽️</div>
            <h3 style="font-weight: 700; margin-bottom: 0.5rem;">Menu tidak ditemukan</h3>
            <p style="color: var(--text-muted);">Belum ada menu dalam kategori ini. Coba kategori lainnya.</p>
            <a href="{{ route('menu.index') }}" class="btn" style="margin-top: 1.5rem; display: inline-block;">Lihat Semua Menu</a>
        </div>
        @else

        {{-- Stats bar --}}
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <p style="color: var(--text-muted); font-size: 0.9rem;">
                Menampilkan <strong style="color: var(--text-light);">{{ $menus->count() }}</strong> menu
            </p>
            <div style="width: 40px; height: 2px; background: linear-gradient(to right, var(--primary), transparent); border-radius: 2px;"></div>
        </div>

        <div class="menu-grid">
            @foreach($menus as $menu)
            <div class="menu-card" style="display: flex; flex-direction: column; background: rgba(30, 30, 30, 0.3); backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; padding: 0.6rem; transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;" onmouseover="this.style.borderColor='rgba(255,193,7,0.3)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,0.4)';" onmouseout="this.style.borderColor='rgba(255,255,255,0.05)'; this.style.boxShadow='none';">
                
                {{-- Gambar --}}
                <div style="position: relative; overflow: hidden; border-radius: 20px; flex-shrink: 0; background: #111;">
                    <img
                        src="{{ $menu->image ?? asset('images/produk.png') }}"
                        alt="{{ $menu->name }}"
                        class="menu-card-img"
                        style="width: 100%; height: 160px; object-fit: cover;"
                        onerror="this.src='{{ asset('images/produk.png') }}'"
                    >

                    {{-- Badge kategori --}}
                    @if($menu->category)
                    <div style="position: absolute; top: 12px; left: 12px; background: rgba(20,20,20,0.6); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.1); color: #fff; font-size: 0.7rem; font-weight: 600; padding: 0.4rem 0.8rem; border-radius: 50px; letter-spacing: 0.5px; text-transform: uppercase;">
                        {{ $menu->category->name }}
                    </div>
                    @endif
                </div>

                {{-- Body --}}
                <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between; padding: 0.8rem 0.5rem 0.3rem;">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.5rem; margin-bottom: 0.3rem;">
                            <h3 style="font-size: 0.95rem; font-weight: 700; color: #fff; line-height: 1.3; margin: 0;">{{ $menu->name }}</h3>
                            <div style="color: var(--primary); font-weight: 800; font-size: 0.92rem; white-space: nowrap;">
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </div>
                        </div>
                        
                        <p style="color: #999; font-size: 0.78rem; line-height: 1.4; margin-bottom: 0.8rem;">
                            @if($menu->description)
                            {{ Str::limit($menu->description, 75) }}
                            @else
                            Menu lezat dengan cita rasa otentik khas Mie Prik yang bikin nagih.
                            @endif
                        </p>
                    </div>

                    {{-- Tombol Tambah ke Keranjang --}}
                    <div>
                        <button type="button" onclick="openCartModal({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }})" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 0.4rem; background: transparent; color: var(--text-light); border: 1px solid rgba(255,255,255,0.15); padding: 0.55rem; border-radius: 10px; font-weight: 600; font-size: 0.8rem; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.background='var(--primary)'; this.style.color='#000'; this.style.borderColor='var(--primary)';" onmouseout="this.style.background='transparent'; this.style.color='var(--text-light)'; this.style.borderColor='rgba(255,255,255,0.15)';">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                            <span>Tambah Keranjang</span>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

    </div>
</section>

@endsection
