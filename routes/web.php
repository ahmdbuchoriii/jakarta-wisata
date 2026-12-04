<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ETicketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rute Publik (Guest & Pengunjung)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/wisata', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/wisata/{slug}', [DestinationController::class, 'show'])->name('destinations.show');

// Rute Dashboard Pengguna
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute Pembeli (auth)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Pemesanan tiket
    Route::get('/wisata/{slug}/pesan', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/wisata/{slug}/pesan', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Checkout (Phase 9)
    Route::get('/checkout/{order}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{order}', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/{order}/berhasil', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/{order}/pembayaran', [CheckoutController::class, 'paymentInfo'])->name('checkout.payment-info');

    // Pembayaran (Phase 10 & 11)
    Route::get('/pembayaran/{order}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/pembayaran/{order}/upload', [PaymentController::class, 'upload'])->name('payment.upload');

    // E-Tiket (Phase 12)
    Route::get('/etiket/{order}', [ETicketController::class, 'show'])->name('eticket.show');
});

// Rute Admin (auth + admin middleware)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Modul CRUD Phase 5
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::resource('destinations', AdminDestinationController::class);
    Route::resource('tickets', AdminTicketController::class)->except(['show']);

    // Pesanan (Phase 8 & 9)
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::patch('/orders/{order}/approve', [AdminOrderController::class, 'approve'])->name('orders.approve');
    Route::patch('/orders/{order}/reject', [AdminOrderController::class, 'reject'])->name('orders.reject');

    // Pembayaran (Phase 10 & 11)
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
    Route::patch('/payments/{payment}/approve', [AdminPaymentController::class, 'approve'])->name('payments.approve');
    Route::patch('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');
});

require __DIR__.'/auth.php';
