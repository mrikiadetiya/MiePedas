<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuAdminController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\ReportController;

// Customer Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu.index');
Route::get('/promo', [HomeController::class, 'promo'])->name('promo.index');
Route::get('/leaderboard', [HomeController::class, 'leaderboard'])->name('leaderboard.index');
Route::get('/galeri', [HomeController::class, 'galeri'])->name('galeri.index');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak.index');

Route::get('/menu/{id}', [HomeController::class, 'show'])->name('menu.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
Route::post('/checkout/process', [CartController::class, 'process'])->name('checkout.process');
Route::get('/success', [CartController::class, 'success'])->name('success');

Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');
Route::post('/tracking', [TrackingController::class, 'track'])->name('tracking.track');

// Admin Auth Routes
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Protected Routes (Auth bypassed temporarily for design review)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('categories', CategoryController::class);
    Route::resource('menus', MenuAdminController::class);
    Route::resource('promos', PromoController::class);
    
    Route::get('/orders', [OrderAdminController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderAdminController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status', [OrderAdminController::class, 'updateStatus'])->name('orders.status');
    
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/settings', function () { return view('admin.setting'); })->name('settings');

    // Notification API
    Route::get('/notifications', function () {
        $newOrders = \App\Models\Order::where('status', 'Menunggu')
            ->orderBy('created_at', 'desc')
            ->take(15)
            ->get(['id', 'queue_number', 'customer_name', 'total_price', 'payment_method', 'created_at']);
        $count = $newOrders->count();
        return response()->json(['count' => $count, 'orders' => $newOrders]);
    })->name('notifications');
});
