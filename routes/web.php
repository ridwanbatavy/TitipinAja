<?php

use App\Http\Controllers\AuthController;
use App\Models\Product;
use App\Models\Report;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Halaman Utama (Katalog)
Route::get('/', function () {
    $products = Product::with(['seller', 'category'])->where('status', 'available')->latest()->get();
    return view('home', compact('products'));
})->name('home');

// Guest (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Halaman Monitoring Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $stats = [
            'users' => User::where('role', 'user')->count(),
            'products' => Product::count(),
            'transactions' => Transaction::count(),
            'reports' => Report::where('status', 'open')->count(),
        ];
        $transactions = Transaction::with(['product', 'buyer', 'seller'])->latest()->get();
        return view('admin.dashboard', compact('stats', 'transactions'));
    })->name('dashboard');
});