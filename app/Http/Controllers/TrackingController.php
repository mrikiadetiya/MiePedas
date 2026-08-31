<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class TrackingController extends Controller
{
    public function index()
    {
        return view('customer.tracking');
    }

    public function track(Request $request)
    {
        $request->validate([
            'queue_number' => 'required|string'
        ]);

        $order = Order::where('queue_number', $request->queue_number)->first();
        
        if(!$order) {
            return back()->with('error', 'Nomor antrean tidak ditemukan.');
        }

        return view('customer.tracking', compact('order'));
    }
}
