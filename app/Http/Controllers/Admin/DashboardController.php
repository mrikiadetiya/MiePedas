<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Menu;
use App\Models\OrderItem;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Today's revenue
        $todayRevenue = Order::whereDate('created_at', Carbon::today())
            ->whereIn('status', ['Diproses', 'Siap Diambil', 'Selesai'])
            ->sum('total_price');

        // Total orders today
        $totalOrdersToday = Order::whereDate('created_at', Carbon::today())->count();

        // Total all orders
        $totalOrders = Order::count();

        // Pending orders (Menunggu)
        $pendingOrders = Order::where('status', 'Menunggu')->count();

        // Best seller menu (most items sold)
        $bestSeller = OrderItem::selectRaw('menu_id, SUM(quantity) as total_sold')
            ->groupBy('menu_id')
            ->orderByDesc('total_sold')
            ->with('menu')
            ->first();

        // Recent orders
        $recentOrders = Order::with('items.menu')
            ->latest()
            ->take(5)
            ->get();

        // Weekly revenue for chart (last 7 days)
        $weeklyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $weeklyData[] = [
                'label' => $date->format('D'),
                'revenue' => Order::whereDate('created_at', $date)->sum('total_price'),
                'orders'  => Order::whereDate('created_at', $date)->count(),
            ];
        }

        return view('admin.dashboard', compact(
            'todayRevenue', 'totalOrdersToday', 'totalOrders',
            'pendingOrders', 'bestSeller', 'recentOrders', 'weeklyData'
        ));
    }
}
