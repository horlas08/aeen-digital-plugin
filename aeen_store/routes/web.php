<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Storefront\ProductList;
use App\Livewire\Storefront\ProductDetail;
use App\Livewire\Storefront\Cart;
use App\Livewire\Storefront\Checkout;
use App\Livewire\Storefront\CustomerDashboard;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;

// ── Guest-only Auth Routes ────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    Login::class)->name('login');
    Route::get('/auth/login', function() { return redirect()->route('login'); })->name('store.login');
    Route::get('/register', Register::class)->name('store.register');
});

// Logout
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('store.index');
})->middleware('auth')->name('store.logout');

// ── Public Storefront Routes ──────────────────────────────────────────────────
Route::get('/', ProductList::class)->name('store.index');
Route::get('/product/{slug}', ProductDetail::class)->name('store.product');
Route::get('/cart', Cart::class)->name('store.cart');
Route::get('/track/{uuid?}', App\Livewire\Storefront\OrderTracking::class)->name('store.track');
Route::get('/compare', \App\Livewire\Storefront\ProductCompare::class)->name('store.compare');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', App\Livewire\Storefront\Checkout::class)->name('store.checkout');
    Route::get('/dashboard', App\Livewire\Storefront\UserDashboard::class)->name('store.dashboard');
    Route::get('/orders', function() { return redirect()->route('store.dashboard'); })->name('store.dashboard.orders');
    Route::get('/invoice/{id}', [App\Http\Controllers\InvoiceController::class, 'show'])->name('store.invoice');
});
