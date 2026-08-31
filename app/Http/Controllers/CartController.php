<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('customer.cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $menu = Menu::findOrFail($request->menu_id);
        $cart = session()->get('cart', []);

        $quantity = $request->quantity ?? 1;
        $spice_level = $request->spice_level ?? null;
        $extra_telor = $request->has('extra_telor') && $request->extra_telor;
        $extra_max   = $request->input('extra_max', '0') === '1'
                       || (is_numeric($spice_level) && (int)$spice_level >= 9);

        $cartKey = $menu->id;
        if ($spice_level !== null) {
            $cartKey .= '-' . $spice_level;
        }
        if ($extra_telor) {
            $cartKey .= '-egg';
        }

        if(isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $itemName = $menu->name . ($spice_level !== null ? ' (Level ' . $spice_level . ')' : '');
            if ($extra_telor) {
                $itemName .= ' + Extra Telor';
            }
            
            $itemPrice = $menu->price;
            if ($extra_telor) {
                $itemPrice += 3000;
            }
            if ($extra_max) {
                $itemPrice += 1000;
            }

            $cart[$cartKey] = [
                "menu_id"      => $menu->id,
                "name"         => $itemName,
                "quantity"     => $quantity,
                "price"        => $itemPrice,
                "image"        => $menu->image,
                "spice_level"  => $spice_level,
                "extra_telor"  => $extra_telor,
                "extra_max"    => $extra_max,
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Menu ditambahkan ke keranjang!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart');
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Menu dihapus dari keranjang!');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        if(empty($cart)) {
            return redirect()->route('menu.index');
        }
        return view('customer.checkout', compact('cart'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'payment_method' => 'required|in:tunai,qris'
        ]);

        $cart = session()->get('cart');
        if(empty($cart)) {
            return redirect()->route('menu.index');
        }

        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Generate Queue Number (e.g., Q-001)
        $latestOrder = Order::latest()->first();
        $queueNumber = 'Q-' . str_pad($latestOrder ? $latestOrder->id + 1 : 1, 3, '0', STR_PAD_LEFT);

        $order = Order::create([
            'queue_number' => $queueNumber,
            'customer_name' => $request->customer_name,
            'phone' => $request->phone,
            'payment_method' => $request->payment_method,
            'total_price' => $total,
            'status' => 'Menunggu'
        ]);

        foreach($cart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $item['menu_id'] ?? $id,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'spice_level' => $item['spice_level'] ?? null
            ]);
        }

        session()->forget('cart');

        return redirect()->route('success')->with([
            'queue_number' => $queueNumber,
            'order' => $order
        ]);
    }

    public function success()
    {
        if(!session()->has('queue_number')) {
            return redirect()->route('home');
        }
        return view('customer.success');
    }
}
