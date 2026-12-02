<?php

use App\Http\Controllers\AdminSalesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\VotingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [VotingController::class, 'index'])->name('home');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Cast Vote from Saldo Suara
Route::post('/vote', [VotingController::class, 'vote'])->middleware('auth')->name('vote.cast');
Route::post('/redeem-token', [VotingController::class, 'redeem'])->name('token.redeem');

// Top-up Checkout & Simulated QRIS Invoice
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('auth')->name('checkout.store');
Route::get('/invoice/{invoice_code}', [CheckoutController::class, 'show'])->name('invoice.show');
Route::post('/invoice/{invoice_code}/pay', [CheckoutController::class, 'pay'])->name('invoice.pay');

// Demo Sales & Analytics Dashboard
Route::get('/admin/sales', [AdminSalesController::class, 'index'])->name('admin.sales');
Route::post('/admin/candidates', [AdminSalesController::class, 'storeCandidate'])->name('admin.candidates.store');
Route::put('/admin/candidates/{candidate}', [AdminSalesController::class, 'updateCandidate'])->name('admin.candidates.update');
Route::delete('/admin/candidates/{candidate}', [AdminSalesController::class, 'destroyCandidate'])->name('admin.candidates.destroy');
Route::post('/admin/products', [AdminSalesController::class, 'storeProduct'])->name('admin.products.store');
Route::put('/admin/products/{product}', [AdminSalesController::class, 'updateProduct'])->name('admin.products.update');
Route::delete('/admin/products/{product}', [AdminSalesController::class, 'destroyProduct'])->name('admin.products.destroy');
