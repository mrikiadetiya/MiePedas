@extends('layouts.customer')

@section('content')
<div class="container page-content">
    <div style="max-width: 600px; margin: 0 auto;">
        <h2 class="text-center mb-4">Lacak Pesanan</h2>
        
        <form action="{{ route('tracking.track') }}" method="POST" class="mb-4">
            @csrf
            <div class="d-flex" style="gap: 1rem;">
                <input type="text" name="queue_number" class="form-control" placeholder="Masukkan Nomor Antrean (contoh: Q-001)" required value="{{ $order->queue_number ?? '' }}">
                <button type="submit" class="btn">Cari</button>
            </div>
        </form>

        @if(isset($order))
        <div class="card" style="padding: 2rem;">
            <h3>Status Pesanan: <span style="color: var(--primary-red)">{{ $order->queue_number }}</span></h3>
            <p class="text-muted mt-2">Atas Nama: {{ $order->customer_name }}</p>
            
            <div class="timeline">
                @php
                    $statuses = ['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai'];
                    $currentIndex = array_search($order->status, $statuses);
                @endphp
                
                @foreach($statuses as $index => $status)
                <div class="timeline-item {{ $index <= $currentIndex ? 'active' : '' }}">
                    <h4 style="{{ $index <= $currentIndex ? 'color: var(--text-light);' : 'color: var(--text-muted);' }}">{{ $status }}</h4>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">
                        @if($index == 0) Pesanan telah diterima dan menunggu konfirmasi.
                        @elseif($index == 1) Pesanan sedang disiapkan oleh dapur.
                        @elseif($index == 2) Pesanan siap diambil di kasir/pickup point.
                        @else Pesanan telah selesai dan diserahkan kepada pemesan.
                        @endif
                    </p>
                </div>
                @endforeach
            </div>

            <div class="mt-4 pt-4" style="border-top: 1px solid var(--border-color);">
                <h4>Ringkasan Pesanan</h4>
                @foreach($order->items as $item)
                <div class="d-flex justify-between mt-2">
                    <span class="text-muted">{{ $item->quantity }}x {{ $item->menu->name ?? 'Menu Dihapus' }}</span>
                    <span>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                </div>
                @endforeach
                <div class="d-flex justify-between mt-2 pt-2" style="border-top: 1px dashed var(--border-color);">
                    <strong>Total Pembayaran</strong>
                    <strong style="color: var(--primary-red);">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection



