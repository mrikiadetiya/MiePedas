@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Sales Report</h1>
        <p>Analyze your sales performance</p>
    </div>
    <div style="display: flex; gap: 1rem;">
        <a href="{{ route('admin.reports.index') }}?print=pdf" style="display:inline-flex;align-items:center;gap:0.6rem;background:var(--admin-bg-card);border:1px solid var(--admin-border);padding:0.7rem 1.4rem;border-radius:12px;font-size:0.95rem;color:var(--admin-text-light);text-decoration:none;">📄 Export PDF</a>
        <a href="{{ route('admin.reports.index') }}?print=excel" style="display:inline-flex;align-items:center;gap:0.6rem;background:var(--admin-bg-card);border:1px solid var(--admin-border);padding:0.7rem 1.4rem;border-radius:12px;font-size:0.95rem;color:var(--admin-text-light);text-decoration:none;">📊 Export Excel</a>
    </div>
</div>

{{-- Summary Cards --}}
<div class="stats-grid" style="margin-bottom: 2rem;">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16,185,129,0.1); color: #10b981;">💰</div>
        <p class="stat-title">Total Revenue</p>
        <p class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(255,193,7,0.1); color: var(--admin-primary);">🧾</div>
        <p class="stat-title">Total Orders</p>
        <p class="stat-value">{{ $totalOrders }}</p>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(96,165,250,0.1); color: #60a5fa;">📈</div>
        <p class="stat-title">Avg Order Value</p>
        <p class="stat-value">Rp {{ number_format($avgOrderValue, 0, ',', '.') }}</p>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(244,63,94,0.1); color: #f43f5e;">🔥</div>
        <p class="stat-title">Best Item</p>
        <p class="stat-value" style="font-size: 1.3rem;">{{ $bestItem && $bestItem->menu ? $bestItem->menu->name : 'Belum ada data' }}</p>
    </div>
</div>

{{-- Revenue Chart --}}
<div class="panel" style="margin-bottom: 2rem;">
    <div class="panel-header">
        <div>
            <h3 class="panel-title">Revenue Overview</h3>
            <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Sales and order trends</p>
        </div>
        <div class="filter-group">
            <a href="{{ route('admin.reports.index', ['period'=>'daily']) }}" class="filter-btn {{ $period === 'daily' ? 'active' : '' }}">Daily</a>
            <a href="{{ route('admin.reports.index', ['period'=>'weekly']) }}" class="filter-btn {{ $period === 'weekly' ? 'active' : '' }}">Weekly</a>
            <a href="{{ route('admin.reports.index', ['period'=>'monthly']) }}" class="filter-btn {{ $period === 'monthly' ? 'active' : '' }}">Monthly</a>
        </div>
    </div>

    @php $maxOrders = max(array_column($chartData, 'orders')) ?: 1; @endphp
    <div style="display: flex; align-items: flex-end; gap: {{ count($chartData) > 10 ? '0.3rem' : '1rem' }}; height: 200px; padding-bottom: 1rem; border-bottom: 1px solid var(--admin-border); overflow-x: auto;">
        @foreach($chartData as $d)
        @php $barH = ($d['orders'] / $maxOrders) * 100; @endphp
        <div style="min-width: {{ count($chartData) > 10 ? '20px' : '100%' }}; flex: 1; display: flex; flex-direction: column; align-items: center; gap: 0.4rem; height: 100%; justify-content: flex-end;">
            @if($d['orders'] > 0)
            <span style="color: var(--admin-text-muted); font-size: 0.7rem; white-space: nowrap;">{{ $d['orders'] }}</span>
            @endif
            <div style="width: 100%; height: {{ max($barH, 3) }}%; background: {{ $d['orders'] > 0 ? 'var(--admin-primary)' : 'var(--admin-border)' }}; border-radius: 6px 6px 0 0;"></div>
        </div>
        @endforeach
    </div>
    <div style="display: flex; justify-content: space-around; padding-top: 1rem; color: var(--admin-text-muted); font-size: 0.82rem; overflow: hidden;">
        @foreach($chartData as $d)
        <span style="text-align: center;">{{ $d['label'] }}</span>
        @endforeach
    </div>
</div>

{{-- Top Selling Items --}}
<div class="panel" style="margin-bottom: 2rem;">
    <div class="panel-header">
        <div>
            <h3 class="panel-title">Top Selling Items</h3>
            <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Highest revenue generators</p>
        </div>
    </div>
    @if($topItems->count() > 0)
    <table class="admin-table">
        <thead>
            <tr>
                <th>Item</th>
                <th>Orders</th>
                <th>Revenue</th>
                <th style="width: 35%;">Share</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topItems as $item)
            @php $share = $totalSold > 0 ? round(($item->total_sold / $totalSold) * 100) : 0; @endphp
            <tr>
                <td><strong>{{ $item->menu->name ?? 'Menu Dihapus' }}</strong></td>
                <td>{{ $item->total_sold }}</td>
                <td><strong>Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</strong></td>
                <td>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="flex: 1; background: var(--admin-border); border-radius: 4px; height: 8px;">
                            <div style="width: {{ $share }}%; background: var(--admin-primary); border-radius: 4px; height: 100%;"></div>
                        </div>
                        <span style="color: var(--admin-text-muted); font-size: 0.85rem; min-width: 35px;">{{ $share }}%</span>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div style="text-align: center; padding: 3rem; color: var(--admin-text-muted);">
        <div style="font-size: 2rem; margin-bottom: 0.5rem;">📊</div>
        <p>Belum ada data penjualan</p>
    </div>
    @endif
</div>

{{-- Payment Breakdown --}}
<div class="panel">
    <div class="panel-header">
        <h3 class="panel-title">Payment Method Breakdown</h3>
    </div>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <div style="background: var(--admin-bg-dark); border: 1px solid var(--admin-border); border-radius: 16px; padding: 2rem; display: flex; align-items: center; gap: 1.5rem;">
            <div style="width: 55px; height: 55px; background: rgba(96,165,250,0.1); color: #60a5fa; border-radius: 12px; display: flex; justify-content: center; align-items: center; font-size: 1.5rem; flex-shrink: 0;">📱</div>
            <div>
                <h4 style="margin-bottom: 0.3rem;">QRIS</h4>
                <p style="color: var(--admin-text-muted); font-size: 0.9rem; margin-bottom: 0.5rem;">{{ $totalOrders > 0 ? round(($qrisCount / $totalOrders) * 100) : 0 }}% of orders ({{ $qrisCount }} pesanan)</p>
                <p style="font-size: 1.5rem; font-weight: 700;">Rp {{ number_format($qrisRevenue, 0, ',', '.') }}</p>
            </div>
        </div>
        <div style="background: var(--admin-bg-dark); border: 1px solid var(--admin-border); border-radius: 16px; padding: 2rem; display: flex; align-items: center; gap: 1.5rem;">
            <div style="width: 55px; height: 55px; background: rgba(16,185,129,0.1); color: #10b981; border-radius: 12px; display: flex; justify-content: center; align-items: center; font-size: 1.5rem; flex-shrink: 0;">💵</div>
            <div>
                <h4 style="margin-bottom: 0.3rem;">Tunai (Cash)</h4>
                <p style="color: var(--admin-text-muted); font-size: 0.9rem; margin-bottom: 0.5rem;">{{ $totalOrders > 0 ? round(($cashCount / $totalOrders) * 100) : 0 }}% of orders ({{ $cashCount }} pesanan)</p>
                <p style="font-size: 1.5rem; font-weight: 700;">Rp {{ number_format($cashRevenue, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection


