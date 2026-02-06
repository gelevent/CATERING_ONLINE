<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Kurir\DeliveryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing Page (Tampil pertama kali)
Route::get('/', function () {
    if (auth()->check()) {
        // Jika sudah login, redirect ke dashboard
        return redirect()->route('dashboard');
    }
    return view('landing');
})->name('landing');

// Guest routes (Login & Register)
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.post')
    ->middleware('guest');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->name('register')
    ->middleware('guest');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.post')
    ->middleware('guest');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// Protected routes (require authentication)
Route::middleware(['auth'])->group(function () {
    // ... routes protected lainnya tetap sama ...
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Admin routes
    Route::middleware(['role:admin,owner'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('paket', PackageController::class);
        Route::patch('paket/{paket}/toggle-status', [PackageController::class, 'toggleStatus'])->name('paket.toggle-status');
        Route::get('order', [AdminOrderController::class, 'index'])->name('order.index');
        Route::get('order/{pemesanan}', [AdminOrderController::class, 'show'])->name('order.show');
        Route::post('order/{pemesanan}/validate-payment', [AdminOrderController::class, 'validatePayment'])->name('order.validate-payment');
        Route::post('order/{pengiriman}/assign-kurir', [AdminOrderController::class, 'assignKurir'])->name('order.assign-kurir');
        Route::get('payment', [PaymentMethodController::class, 'index'])->name('payment.index');
        Route::post('payment', [PaymentMethodController::class, 'store'])->name('payment.store');
        Route::put('payment/{jenisPembayaran}', [PaymentMethodController::class, 'update'])->name('payment.update');
        Route::post('payment/detail', [PaymentMethodController::class, 'storeDetail'])->name('payment.detail.store');
        Route::put('payment/detail/{detail}', [PaymentMethodController::class, 'updateDetail'])->name('payment.detail.update');
        Route::delete('payment/detail/{detail}', [PaymentMethodController::class, 'destroyDetail'])->name('payment.detail.destroy');
    });

    // Customer routes
    Route::middleware(['role:pelanggan'])->prefix('customer')->name('customer.')->group(function () {
        Route::get('order', [CustomerOrderController::class, 'index'])->name('order.index');
        Route::post('order/{paket}/add-to-cart', [CustomerOrderController::class, 'addToCart'])->name('order.add-to-cart');
        Route::get('order/checkout', [CustomerOrderController::class, 'checkout'])->name('order.checkout');
        Route::delete('order/cart/{paketId}', [CustomerOrderController::class, 'removeFromCart'])->name('order.remove-from-cart');
        Route::post('order', [CustomerOrderController::class, 'store'])->name('order.store');
        Route::get('order/history', [CustomerOrderController::class, 'history'])->name('order.history');
        Route::get('order/{pemesanan}', [CustomerOrderController::class, 'show'])->name('order.show');
        Route::post('order/{pemesanan}/upload-payment-proof', [CustomerOrderController::class, 'uploadPaymentProof'])->name('order.upload-payment-proof');
    });

    // Kurir routes
    Route::middleware(['role:kurir'])->prefix('kurir')->name('kurir.')->group(function () {
        Route::get('delivery', [DeliveryController::class, 'index'])->name('delivery.index');
        Route::get('delivery/{pengiriman}', [DeliveryController::class, 'show'])->name('delivery.show');
        Route::put('delivery/{pengiriman}/update-status', [DeliveryController::class, 'updateStatus'])->name('delivery.update-status');
        Route::get('delivery/all', [DeliveryController::class, 'allDeliveries'])->name('delivery.all');
    });
});