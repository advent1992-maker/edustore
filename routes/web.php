<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CoursePortalController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Halaman Pembeli (Tanpa Login)
Route::get('/', [StoreController::class, 'index'])->name('store.index');
Route::get('/produk/{slug}', [StoreController::class, 'show'])->name('store.show');
Route::match(['get', 'post'], '/cek-pesanan', [StoreController::class, 'trackOrder'])->name('store.track');

// Checkout & Akses Pesanan via Magic Token
Route::get('/checkout/{slug}', [CheckoutController::class, 'form'])->name('checkout.form');
Route::post('/checkout/{slug}', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/pesanan/{invoice}', [CheckoutController::class, 'showOrder'])->name('order.show');
Route::post('/pesanan/{invoice}/simulasi-bayar', [CheckoutController::class, 'simulatePay'])->name('order.simulate');
Route::get('/pesanan/{invoice}/unduh', [CheckoutController::class, 'downloadFile'])->name('order.download');
Route::post('/midtrans/notification', [CheckoutController::class, 'midtransNotification'])->name('midtrans.notification');

// Halaman Khusus Ruang Belajar Peserta (Video & Web Tryout Berbatas Waktu)
Route::prefix('ruang-belajar')->name('course.')->group(function () {
    Route::get('/login', [CoursePortalController::class, 'showLogin'])->name('login');
    Route::post('/login', [CoursePortalController::class, 'login'])->name('login.submit');
    Route::get('/', [CoursePortalController::class, 'classroom'])->name('classroom');
    Route::get('/tryout/{lesson}', [CoursePortalController::class, 'showTryout'])->name('tryout');
    Route::post('/logout', [CoursePortalController::class, 'logout'])->name('logout');
});

// Login & Dasbor Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::post('products/{product}/lessons', [AdminProductController::class, 'storeLesson'])->name('products.lessons.store');
        Route::delete('lessons/{lesson}', [AdminProductController::class, 'destroyLesson'])->name('lessons.destroy');
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::patch('orders/{order}/mark-paid', [AdminOrderController::class, 'markPaid'])->name('orders.markPaid');
    });
});
