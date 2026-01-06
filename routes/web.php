<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Category;
use App\Models\Book;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\SeriesController;

// =============================
// TRANG CHỦ
// =============================
Route::get('/', function () {
    $categories = Category::all();
    $books = Book::all();
    return view('home', compact('categories', 'books'));
})->name('home');

// =============================
// TRANG GIỎ HÀNG
// =============================
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// =============================
// TÌM KIẾM
// =============================
Route::get('/search', [BookController::class, 'search'])->name('search');

// =============================
// TRANG GIỚI THIỆU & LIÊN HỆ
// =============================
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/contact', fn() => view('contact'))->name('contact');

// =============================
// TRANG DANH MỤC + CHI TIẾT SÁCH
// =============================
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/book/{slug}', [BookController::class, 'detail'])->name('book.detail');

// =============================
// TÀI KHOẢN NGƯỜI DÙNG
// =============================
Route::middleware('auth')->group(function () {

    // Hồ sơ
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // =============================
    // THANH TOÁN
    // FLOW ĐÚNG:
    // checkout → process → confirm → confirmPost → success
    // =============================

    // 1. Xem trang checkout
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');

    // 2. Xử lý thanh toán (tạo đơn)
    Route::post('/checkout/process', [CartController::class, 'processCheckout'])
        ->name('checkout.process');

    // 3. Trang QR BANK confirm
    Route::get('/checkout/confirm', [CheckoutController::class, 'confirm'])
        ->name('checkout.confirm');

    // 4. Xác nhận "Tôi đã chuyển khoản"
    Route::post('/checkout/confirm', [CheckoutController::class, 'confirmPost'])
        ->name('checkout.confirm.post');

    
    // LỊCH SỬ ĐƠN HÀNG
    
    Route::get('/orders/history', [OrderController::class, 'history'])
        ->name('orders.history');
});


// ĐĂNG NHẬP / ĐĂNG KÝ

require __DIR__.'/auth.php';

