@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Dashboard</h1>
        <p>Overview of your food stall performance</p>
    </div>
    <div class="filter-group">
        <button class="filter-btn active">Weekly</button>
    </div>
</div>

{{-- Stat Cards --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16,185,129,0.1); color: #10b981;">💰</div>
        <p class="stat-title">Today's Revenue</p>
        <p class="stat-value">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(255,193,7,0.1); color: var(--admin-primary);">🛍️</div>
        <p class="stat-title">Total Orders Today</p>
        <p class="stat-value">{{ $totalOrdersToday }}</p>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(244,63,94,0.1); color: #f43f5e;">🔥</div>
        @if($bestSeller && $bestSeller->menu)
        <div class="stat-badge badge-danger">{{ $bestSeller->total_sold }}x sold</div>
        <p class="stat-title">Best Seller</p>
        <p class="stat-value" style="font-size: 1.3rem;">{{ $bestSeller->menu->name }}</p>
        @else
        <p class="stat-title">Best Seller</p>
        <p class="stat-value" style="font-size: 1.3rem; color: var(--admin-text-muted);">Belum ada data</p>
        @endif
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(255,193,7,0.1); color: var(--admin-primary);">⏱️</div>
        <p class="stat-title">Pending Orders</p>
        <p class="stat-value">{{ $pendingOrders }}</p>
        @if($pendingOrders > 0)
        <p style="color: var(--admin-primary); font-size: 0.85rem; margin-top: 0.5rem;">⚠️ Needs attention</p>
        @endif
    </div>
</div>

{{-- Chart + Recent Orders --}}
<div class="dashboard-grid">
    <div class="panel">
        <div class="panel-header">
            <h3 class="panel-title">Sales Analytics</h3>
            <p style="color: var(--admin-text-muted); font-size: 0.85rem;">Revenue overview – 7 hari terakhir</p>
        </div>
        @php $maxOrders = max(array_column($weeklyData, 'orders')) ?: 1; @endphp
        <div style="display: flex; align-items: flex-end; gap: 1rem; height: 200px; padding-bottom: 1rem; border-bottom: 1px solid var(--admin-border);">
            @foreach($weeklyData as $day)
            @php $barH = $maxOrders > 0 ? ($day['orders'] / $maxOrders) * 100 : 5; @endphp
            <div style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 0.4rem; height: 100%; justify-content: flex-end;">
                <span style="color: var(--admin-text-muted); font-size: 0.75rem;">{{ $day['orders'] }}</span>
                <div style="width: 100%; height: {{ max($barH, 4) }}%; background: var(--admin-primary); border-radius: 6px 6px 0 0; opacity: {{ $day['orders'] > 0 ? 1 : 0.2 }};"></div>
            </div>
            @endforeach
        </div>
        <div style="display: flex; justify-content: space-around; margin-top: 1rem; color: var(--admin-text-muted); font-size: 0.85rem;">
            @foreach($weeklyData as $day)
            <span>{{ $day['label'] }}</span>
            @endforeach
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Recent Orders</h3>
                <p style="color: var(--admin-text-muted); font-size: 0.85rem;">Latest 5 transactions</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" style="color: var(--admin-primary); font-size: 0.9rem; font-weight: 600;">View All</a>
        </div>

        @if($recentOrders->count() > 0)
        <div class="recent-orders-list">
            @foreach($recentOrders as $order)
            <div class="recent-order-item">
                <div class="order-left">
                    <div class="order-id">{{ $order->queue_number }}</div>
                    <div class="order-info">
                        <h5>{{ $order->customer_name }}</h5>
                        <p>{{ $order->items->count() }} item · {{ strtoupper($order->payment_method) }}</p>
                    </div>
                </div>
                <div class="order-right">
                    <div class="order-price">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                    @php
                        $pill = match($order->status) {
                            'Menunggu'     => 'status-pending',
                            'Diproses'     => 'status-cooking',
                            'Siap Diambil' => 'status-ready',
                            'Selesai'      => 'status-completed',
                            default        => 'status-pending',
                        };
                    @endphp
                    <span class="status-pill {{ $pill }}" style="font-size: 0.75rem; padding: 0.2rem 0.7rem;">{{ $order->status }}</span>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div style="text-align: center; padding: 3rem; color: var(--admin-text-muted);">
            <div style="font-size: 2.5rem; margin-bottom: 1rem;">📭</div>
            <p>Belum ada pesanan masuk</p>
        </div>
        @endif
    </div>
</div>
@endsection


