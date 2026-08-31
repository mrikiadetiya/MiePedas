<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Promo;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $promos = Promo::where('is_active', true)->get();
        // Only fetch a few menus for the home page highlight
        $menus = Menu::with('category')->where('is_available', true)->take(3)->get();
        return view('customer.home', compact('promos', 'menus'));
    }

    public function menu(Request $request)
    {
        $query = Menu::with('category')->where('is_available', true);
        
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }
        
        $menus = $query->get();
        $categories = Category::all();
        return view('customer.menu', compact('menus', 'categories'));
    }

    public function promo()
    {
        $promos = Promo::where('is_active', true)->get();
        return view('customer.promo', compact('promos'));
    }

    public function leaderboard()
    {
        $topSpicers = \DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->select('orders.customer_name', \DB::raw('MAX(order_items.spice_level) as max_spice_level'))
            ->whereNotNull('order_items.spice_level')
            ->where('order_items.spice_level', '>', 0)
            ->groupBy('orders.customer_name')
            ->orderByDesc('max_spice_level')
            ->take(15)
            ->get();

        return view('customer.leaderboard', compact('topSpicers'));
    }

    public function galeri()
    {
        return view('customer.galeri');
    }

    public function kontak()
    {
        return view('customer.kontak');
    }

    public function show($id)
    {
        $menu = Menu::findOrFail($id);
        return view('customer.detail-menu', compact('menu'));
    }
}
