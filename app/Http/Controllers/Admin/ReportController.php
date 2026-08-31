<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->query('period', 'weekly');

        // Summary stats
        $totalRevenue = Order::whereIn('status', ['Siap Diambil', 'Selesai'])->sum('total_price');
        $totalOrders  = Order::count();
        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        $bestItem = OrderItem::selectRaw('menu_id, SUM(quantity) as total_sold')
            ->groupBy('menu_id')->orderByDesc('total_sold')->with('menu')->first();

        // Chart data
        $chartData = [];
        if ($period === 'daily') {
            for ($i = 23; $i >= 0; $i--) {
                $hour = Carbon::now()->subHours($i);
                $chartData[] = [
                    'label'   => $hour->format('H:00'),
                    'orders'  => Order::whereBetween('created_at', [$hour->startOfHour()->copy(), $hour->copy()->endOfHour()])->count(),
                    'revenue' => Order::whereBetween('created_at', [$hour->startOfHour()->copy(), $hour->copy()->endOfHour()])->sum('total_price'),
                ];
            }
        } elseif ($period === 'monthly') {
            for ($i = 29; $i >= 0; $i--) {
                $day = Carbon::now()->subDays($i);
                $chartData[] = [
                    'label'   => $day->format('d M'),
                    'orders'  => Order::whereDate('created_at', $day)->count(),
                    'revenue' => Order::whereDate('created_at', $day)->sum('total_price'),
                ];
            }
        } else { // weekly
            for ($i = 6; $i >= 0; $i--) {
                $day = Carbon::now()->subDays($i);
                $chartData[] = [
                    'label'   => $day->format('D'),
                    'orders'  => Order::whereDate('created_at', $day)->count(),
                    'revenue' => Order::whereDate('created_at', $day)->sum('total_price'),
                ];
            }
        }

        // Top selling items
        $topItems = OrderItem::selectRaw('menu_id, SUM(quantity) as total_sold, SUM(quantity * price) as total_revenue')
            ->groupBy('menu_id')->orderByDesc('total_sold')->with('menu')->take(5)->get();

        $totalSold = $topItems->sum('total_sold') ?: 1;

        // Payment breakdown
        $qrisRevenue = Order::where('payment_method', 'qris')->sum('total_price');
        $cashRevenue = Order::where('payment_method', 'tunai')->sum('total_price');
        $qrisCount   = Order::where('payment_method', 'qris')->count();
        $cashCount   = Order::where('payment_method', 'tunai')->count();

        return view('admin.report', compact(
            'totalRevenue', 'totalOrders', 'avgOrderValue', 'bestItem',
            'chartData', 'period', 'topItems', 'totalSold',
            'qrisRevenue', 'cashRevenue', 'qrisCount', 'cashCount'
        ));
    }
}
