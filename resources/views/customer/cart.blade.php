@extends('layouts.customer')

@section('content')
<div class="container page-content" style="max-width: 600px; margin: 0 auto;">
    
    @if(empty($cart))
        <h2 class="mb-4">Keranjang Belanja</h2>
        <div class="alert alert-success" style="margin-top: 2rem;">Keranjang Anda masih kosong. <a href="{{ route('menu.index') }}" style="color: #fff; text-decoration: underline;">Yuk pesan sekarang!</a></div>
    @else
        @php 
            $total = 0; 
            $itemCount = 0;
            foreach($cart as $item) {
                $itemCount += $item['quantity'];
            }
        @endphp

        <div class="cart-header">
            <h3>Item yang dipesan ({{ $itemCount }})</h3>
            <a href="{{ route('menu.index') }}" class="cart-add-btn"><span>+</span> Tambah Item</a>
        </div>

        <div class="cart-items">
            @foreach($cart as $id => $item)
            @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
            <div class="cart-item-card">
                <div class="cart-item-title">
                    {{ strtoupper($item['name']) }}
                    <form action="{{ route('cart.remove', $id) }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" style="background: none; border: 1px solid var(--border-color); color: var(--text-muted); border-radius: 50px; padding: 0.2rem 0.8rem; font-size: 0.75rem; cursor: pointer; transition: 0.2s;">
                            🗑️ Hapus
                        </button>
                    </form>
                </div>
                <!-- <div class="cart-item-subtitle">x LEVEL 3</div> -->
                <div class="cart-item-note">
                    📝 <span>Belum menambah catatan</span>
                </div>
                <div class="cart-item-bottom">
                    <div class="cart-item-price">Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                    <div class="cart-item-qty">
                        <!-- visual only decrement since no update route exists yet -->
                        <span class="qty-btn" style="opacity: 0.5;">-</span>
                        <span style="font-weight: 700; font-size: 0.95rem; min-width: 1rem; text-align: center;">{{ $item['quantity'] }}</span>
                        <span class="qty-btn" style="opacity: 0.5;">+</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="cart-item-note" style="margin-top: 1rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); cursor: pointer;">
            📝 <span style="font-style: italic;">Tambah catatan lainnya</span>
        </div>

        <div class="cart-summary-card">
            <div class="cart-summary-title">Rincian Pembayaran</div>
            <div class="summary-row">
                <span style="color: var(--text-muted);">Subtotal ({{ $itemCount }} menu)</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row total">
                <span>Total</span>
                <span class="total-price">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>

        <div style="margin-top: 2rem; position: sticky; bottom: 1rem; z-index: 100;">
            <a href="{{ route('checkout') }}" class="btn" style="width: 100%; text-align: center; font-size: 1.1rem; padding: 1rem; box-shadow: 0 10px 30px rgba(255,193,7,0.3);">Lanjutkan ke Pembayaran</a>
        </div>
    @endif
</div>
@endsection
