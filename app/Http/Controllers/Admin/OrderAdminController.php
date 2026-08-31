<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    protected $statuses = ['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai'];

    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $query = Order::with('items.menu')->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $orders = $query->get();

        // Count per status for tabs
        $counts = [
            'all'          => Order::count(),
            'Menunggu'     => Order::where('status', 'Menunggu')->count(),
            'Diproses'     => Order::where('status', 'Diproses')->count(),
            'Siap Diambil' => Order::where('status', 'Siap Diambil')->count(),
            'Selesai'      => Order::where('status', 'Selesai')->count(),
        ];

        return view('admin.order', compact('orders', 'counts', 'status'));
    }

    public function show($id)
    {
        $order = Order::with('items.menu')->findOrFail($id);
        return view('admin.order-detail', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $request->validate(['status' => 'required|in:Menunggu,Diproses,Siap Diambil,Selesai']);
        $order->update(['status' => $request->status]);

        return back()->with('success', "Status pesanan #{$order->queue_number} berhasil diperbarui.");
    }
}
