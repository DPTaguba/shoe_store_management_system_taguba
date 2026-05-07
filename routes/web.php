<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShoeProductController;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ShoeProduct;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'productCount' => ShoeProduct::count(),
        'orderCount' => Order::count(),
        'paymentCount' => Payment::count(),
        'lowStockProducts' => ShoeProduct::where('stock_quantity', '<=', 5)->orderBy('stock_quantity')->get(),
        'recentOrders' => Order::with(['customer', 'items.shoeProduct', 'payments'])->latest('order_date')->take(5)->get(),
        'recentPayments' => Payment::with(['order.customer'])->latest('paid_at')->take(5)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('shoe-products', ShoeProductController::class)->except('show');
    Route::resource('orders', OrderController::class);
    Route::resource('payments', PaymentController::class)->except('show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
