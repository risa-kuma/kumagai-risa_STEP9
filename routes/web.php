<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MypageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\InquiryController;
use Illuminate\Support\Facades\Route;

// 1. 認証ルートの読み込み（先に読み込むことでログイン関連のルートを優先確保）
require __DIR__.'/auth.php';

// トップページ
Route::get('/', function () {
    return auth()->check() ? redirect()->route('products.index') : redirect()->route('login');
});

// 認証済みルート
Route::middleware(['auth', 'verified'])->group(function () { // 'verified' を追加して安定化
    
    // お問い合わせ（認証済みユーザー限定にしてセッションを安定化）
    Route::controller(InquiryController::class)->group(function () {
        Route::get('/inquiry', 'index')->name('inquiry.index');
        Route::post('/inquiry', 'store')->name('inquiry.store');
    });

    // マイページ
    Route::resource('mypage', MypageController::class)->except(['create', 'store']);
    Route::get('/mypage/sales', [PurchaseController::class, 'mypage'])->name('mypage.purchases');
    
    // 商品関連
    Route::resource('products', ProductController::class);
    Route::post('/products/{product}/like', [ProductController::class, 'like'])->name('products.like');

    // カート
    Route::prefix('cart')->name('cart.')->controller(CartController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/add', 'add')->name('add');
        Route::post('/update', 'update')->name('update');
        Route::post('/clear', 'clear')->name('clear');
    });
    
    // 購入
    Route::prefix('sale')->name('purchase.')->controller(PurchaseController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/complete', 'complete')->name('complete');
        Route::get('/completed', fn() => view('purchase.completed'))->name('completed');
    });

    // プロフィール
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
    
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
});