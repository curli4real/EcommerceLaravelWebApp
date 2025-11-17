<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public shop page
Route::get('/shop', [ProductController::class, 'shop'])->name('shop.index');

// Cart routes (public)
Route::post('/cart/add', [CartController::class, 'store'])->name('cart.store');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
// Remove a single item by rowId (DELETE)
Route::delete('/cart/remove/{rowId}', [CartController::class, 'destroy'])->name('cart.destroy');
// Clear the entire cart (DELETE)
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Regular User Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $orders = \App\Models\Order::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get();
        $ordersToProcess = auth()->user()->is_admin 
            ? \App\Models\Order::with('user')->where('status', 'pending')->latest()->limit(10)->get()
            : collect();
        return view('dashboard', compact('orders', 'ordersToProcess'));
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Checkout routes stay here (any logged-in user can check out)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Cancel order route
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

// === ADMIN ROUTES ===
// We group all admin routes under 'auth' and our new 'admin' middleware.
// We also add a prefix '/admin' to all their URLs.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Admin Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Product Management
    // URL will be /admin/products
    Route::resource('products', ProductController::class);

    // Category Management
    // URL will be /admin/categories
    Route::resource('categories', CategoryController::class);

    // Order Management
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{order}', [AdminController::class, 'showOrder'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.updateStatus');
});

require __DIR__.'/auth.php';
