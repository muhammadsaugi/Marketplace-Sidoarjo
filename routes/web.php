<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SpkBuyerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ProfileController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\SpkSellerController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\CategoryController;

// =====================================
// AREA AUTENTIKASI (LOGIN & REGISTER)
// =====================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =====================================
// AREA PUBLIK (PENGUNJUNG - BEBAS)
// =====================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');

Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{id}', [ProductController::class, 'show'])->name('products.show');

Route::get('/rekomendasi', [SpkBuyerController::class, 'index'])->name('spk_buyer.index');
Route::post('/rekomendasi/hitung', [SpkBuyerController::class, 'calculate'])->name('spk_buyer.calculate');

Route::get('/testimoni', [TestimonialController::class, 'index'])->name('testimonials.index');

// Akses Cart (sebagian bebas sebagian login, asumsikan bisa lihat tapi checkout wajib login)
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'store'])->name('cart.store');
Route::post('/keranjang/beli-sekarang', [CartController::class, 'buyNow'])->name('cart.buy_now');
Route::patch('/keranjang/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/hapus/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('/keranjang/kosongkan', [CartController::class, 'clear'])->name('cart.clear');

// Ulasan produk — hanya bisa disubmit oleh pengguna yang login (validasi di Controller)


// =====================================
// AREA PEMBELI (MEMBER - LOGIN REQUIRED)
// =====================================
// Kita gunakan middleware auth (simulasi, nanti dilengkapi dengan Breeze/Socialite)
Route::middleware(['auth'])->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/proses', [CheckoutController::class, 'process'])->name('checkout.process');
    
    Route::get('/pembayaran/{id}', [PaymentController::class, 'show'])->name('payment.show');
    
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.history');
    Route::get('/pesanan/{id}', [OrderController::class, 'show'])->name('orders.detail');
    Route::get('/pesanan/{id}/sukses', [OrderController::class, 'success'])->name('orders.success');

    // Lacak Pesanan & Testimoni (Pindah dari area publik)
    Route::get('/lacak-pesanan', [OrderController::class, 'track'])->name('orders.track');
    Route::post('/testimoni', [TestimonialController::class, 'store'])->name('testimonials.store');
});

// Midtrans Webhook Callback (Bebas dari middleware CSRF/Auth)
Route::post('/pembayaran/callback', [PaymentController::class, 'callback'])->name('payment.callback');

// =====================================
// AREA DASHBOARD (OWNER - LOGIN REQUIRED)
// =====================================
// Route grup admin
// Role 'owner' required: Pembeli tidak bisa menjebol URL /dashboard
Route::prefix('dashboard')->name('admin.')->middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('produk', AdminProductController::class)->names('products');
    Route::resource('kategori', CategoryController::class)->names('categories');
    
    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/pesanan/{id}', [AdminOrderController::class, 'updateStatus'])->name('orders.update');
    
    Route::get('/spk', [SpkSellerController::class, 'index'])->name('spk.index');
    Route::post('/spk/hitung', [SpkSellerController::class, 'calculate'])->name('spk.calculate');
    
    Route::get('/testimoni', [AdminTestimonialController::class, 'index'])->name('testimonials.index');
    Route::post('/testimoni/sync', [AdminTestimonialController::class, 'sync'])->name('testimonials.sync');
    Route::patch('/testimoni/{id}/toggle', [AdminTestimonialController::class, 'toggleApproval'])->name('testimonials.toggle');
    
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
});

// =====================================
// AREA DRIVER (LOGIN REQUIRED)
// =====================================
Route::prefix('driver')->name('driver.')->middleware(['auth', 'role:driver'])->group(function () {
    Route::get('/pesanan', [\App\Http\Controllers\Driver\OrderController::class, 'index'])->name('dashboard');
    Route::get('/pesanan/{id}', [\App\Http\Controllers\Driver\OrderController::class, 'show'])->name('show');
    Route::post('/pesanan/{id}/lokasi', [\App\Http\Controllers\Driver\OrderController::class, 'updateLocation'])->name('update_location');
    Route::post('/pesanan/{id}/selesai', [\App\Http\Controllers\Driver\OrderController::class, 'complete'])->name('complete');
});
