@extends('layouts.customer')

@section('content')
<div class="container page-content">
    <h2>Checkout Pesanan</h2>
    
    <div style="display: flex; gap: 2rem; margin-top: 2rem; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 300px;">
            <div class="card" style="padding: 2rem;">
                <h3 class="mb-4">Data Pemesan</h3>
                <form action="{{ route('checkout.process') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="customer_name">Nama Pemesan</label>
                        <input type="text" name="customer_name" id="customer_name" class="form-control" required placeholder="Masukkan nama Anda">
                    </div>
                    <div class="form-group">
                        <label for="phone">Nomor Telepon (Opsional)</label>
                        <input type="text" name="phone" id="phone" class="form-control" placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="form-group">
                        <label>Metode Pembayaran</label>
                        <div class="payment-options">
                            <label class="payment-card">
                                <input type="radio" name="payment_method" value="tunai" checked>
                                <div class="payment-card-content">
                                    <span class="icon">💵</span>
                                    <span>Tunai (Bayar di Kasir)</span>
                                </div>
                            </label>
                            <label class="payment-card">
                                <input type="radio" name="payment_method" value="qris">
                                <div class="payment-card-content">
                                    <span class="icon">📱</span>
                                    <span>QRIS (Bayar Sekarang)</span>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <!-- QRIS Placeholder (hidden by default) -->
                    <div id="qris-container" style="display: none; text-align: center; margin: 1rem 0; padding: 1rem; background: var(--bg-darker); border-radius: 8px;">
                        <p class="mb-2 text-muted">Scan QR Code di bawah untuk membayar</p>
                        <img src="{{ asset('images/Qris.jpg') }}" alt="QRIS Mie Prik" style="width: 280px; height: auto; background: white; padding: 10px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.3);">
                    </div>

                    <button type="submit" class="btn mt-4" style="width: 100%; font-size: 1.1rem;">Selesaikan Pesanan</button>
                </form>
            </div>
        </div>
        
        <div style="flex: 1; min-width: 300px;">
            <div class="card" style="padding: 2rem;">
                <h3 class="mb-4">Ringkasan Pesanan</h3>
                @php $total = 0; @endphp
                @foreach($cart as $item)
                @php $total += $item['price'] * $item['quantity']; @endphp
                <div class="d-flex justify-between mb-2">
                    <span>{{ $item['quantity'] }}x {{ $item['name'] }}</span>
                    <span>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                </div>
                @endforeach
                <hr style="border-color: var(--border-color); margin: 1rem 0;">
                <div class="d-flex justify-between">
                    <strong>Total Pembayaran</strong>
                    <strong style="color: var(--primary-red); font-size: 1.2rem;">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
    paymentRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if(this.value === 'qris') {
                document.getElementById('qris-container').style.display = 'block';
            } else {
                document.getElementById('qris-container').style.display = 'none';
            }
        });
    });
</script>
@endsection



