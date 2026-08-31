@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Orders</h1>
        <p>{{ $counts['all'] }} total orders
            @if($counts['Menunggu'] > 0)
            · <span style="color: var(--admin-primary);">{{ $counts['Menunggu'] }} pending</span>
            @endif
        </p>
    </div>
    <form method="GET" action="{{ route('admin.orders.index') }}">
        <input type="text" name="search" class="search-bar" placeholder="🔍 Search orders..." value="{{ request('search') }}">
    </form>
</div>

{{-- Status Tabs --}}
<div class="tabs">
    <a href="{{ route('admin.orders.index') }}" class="tab-btn {{ $status === 'all' ? 'active' : '' }}">
        All <span style="background:rgba(0,0,0,0.2);padding:0.1rem 0.5rem;border-radius:10px;font-size:0.75rem;margin-left:0.3rem;">{{ $counts['all'] }}</span>
    </a>
    <a href="{{ route('admin.orders.index', ['status' => 'Menunggu']) }}" class="tab-btn {{ $status === 'Menunggu' ? 'active' : '' }}">
        Menunggu <span style="background:rgba(255,255,255,0.1);padding:0.1rem 0.5rem;border-radius:10px;font-size:0.75rem;margin-left:0.3rem;">{{ $counts['Menunggu'] }}</span>
    </a>
    <a href="{{ route('admin.orders.index', ['status' => 'Diproses']) }}" class="tab-btn {{ $status === 'Diproses' ? 'active' : '' }}">
        Diproses <span style="background:rgba(255,255,255,0.1);padding:0.1rem 0.5rem;border-radius:10px;font-size:0.75rem;margin-left:0.3rem;">{{ $counts['Diproses'] }}</span>
    </a>
    <a href="{{ route('admin.orders.index', ['status' => 'Siap Diambil']) }}" class="tab-btn {{ $status === 'Siap Diambil' ? 'active' : '' }}">
        Siap Diambil <span style="background:rgba(255,255,255,0.1);padding:0.1rem 0.5rem;border-radius:10px;font-size:0.75rem;margin-left:0.3rem;">{{ $counts['Siap Diambil'] }}</span>
    </a>
    <a href="{{ route('admin.orders.index', ['status' => 'Selesai']) }}" class="tab-btn {{ $status === 'Selesai' ? 'active' : '' }}">
        Selesai <span style="background:rgba(255,255,255,0.1);padding:0.1rem 0.5rem;border-radius:10px;font-size:0.75rem;margin-left:0.3rem;">{{ $counts['Selesai'] }}</span>
    </a>
</div>

<div class="panel" style="padding: 0;">
    @if($orders->count() > 0)
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Queue</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Time</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                @php
                    $pillClass = match($order->status) {
                        'Menunggu'     => 'status-pending',
                        'Diproses'     => 'status-cooking',
                        'Siap Diambil' => 'status-ready',
                        'Selesai'      => 'status-completed',
                        default        => 'status-pending',
                    };
                @endphp
                <tr>
                    <td>
                        <span class="order-id">{{ $order->queue_number }}</span>
                    </td>
                    <td>
                        <strong>{{ $order->customer_name }}</strong><br>
                        <span style="color: var(--admin-text-muted); font-size: 0.85rem;">{{ $order->phone ?? '-' }}</span>
                    </td>
                    <td>
                        <span style="color: var(--admin-primary);">
                            {{ $order->items->count() }} item
                            @if($order->items->count() > 0)
                            <span style="font-size: 0.8rem; color: var(--admin-text-muted);">
                                ({{ $order->items->map(fn($i) => ($i->quantity.'x '.($i->menu->name ?? '?')))->implode(', ') }})
                            </span>
                            @endif
                        </span>
                    </td>
                    <td><strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></td>
                    <td>
                        @if($order->payment_method === 'qris')
                            <span style="color: #60a5fa;">📱 QRIS</span>
                        @else
                            <span style="color: #34d399;">💵 Tunai</span>
                        @endif
                    </td>
                    <td><span class="status-pill {{ $pillClass }}">{{ $order->status }}</span></td>
                    <td><span style="color: var(--admin-text-muted); font-size: 0.85rem;">{{ $order->created_at->format('d M, H:i') }}</span></td>
                    <td>
                        {{-- Update Status Form --}}
                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                            @csrf
                            <select name="status" style="background: var(--admin-bg-dark); border: 1px solid var(--admin-border); color: var(--admin-text-light); padding: 0.4rem 0.6rem; border-radius: 8px; font-size: 0.85rem; outline: none; cursor: pointer;">
                                @foreach(['Menunggu','Diproses','Siap Diambil','Selesai'] as $s)
                                <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                            <button type="submit" style="background: var(--admin-primary); color: #000; border: none; padding: 0.4rem 0.8rem; border-radius: 8px; font-size: 0.85rem; font-weight: 700; cursor: pointer;">✓</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div style="text-align: center; padding: 5rem; color: var(--admin-text-muted);">
        <div style="font-size: 3rem; margin-bottom: 1rem;">📭</div>
        <h3 style="margin-bottom: 0.5rem;">Tidak ada pesanan</h3>
        <p style="font-size: 0.9rem;">Belum ada pesanan dengan status ini.</p>
    </div>
    @endif
</div>
@endsection


