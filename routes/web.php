<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Models\Category;
use App\Models\Product;
use App\Models\Report;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\WishlistController;

// Katalog & Detail Produk
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show')->whereNumber('product');
Route::view('/panduan', 'guide')->name('guide');

// Guest
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// User & Admin Login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Produk
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Chat & Notifikasi
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/unread-count', [ChatController::class, 'unreadCount'])->name('chat.unreadCount');
    Route::post('/chat/start/{product}', [ChatController::class, 'start'])->name('chat.start');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/send', [ChatController::class, 'send'])->name('chat.send');
    Route::get('/chat/{conversation}/fetch', [ChatController::class, 'fetch'])->name('chat.fetch');
    Route::post('/chat/offer/{message}/accept', [ChatController::class, 'acceptOffer'])->name('chat.acceptOffer');

    // Transaksi
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions/buy/{product}', [TransactionController::class, 'storeDirect'])->name('transactions.buy');
    Route::post('/transactions/{transaction}/pay', [TransactionController::class, 'uploadProof'])->name('transactions.pay');
    Route::post('/transactions/{transaction}/ship', [TransactionController::class, 'ship'])->name('transactions.ship');
    Route::post('/transactions/{transaction}/complete', [TransactionController::class, 'complete'])->name('transactions.complete');
    Route::post('/transactions/{transaction}/report', [TransactionController::class, 'report'])->name('transactions.report');

    // Profil & Lapak Saya + Edit Produk
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');

    // Rating & Ulasan Penjual
    Route::post('/transactions/{transaction}/review', [ReviewController::class, 'store'])->name('reviews.store');

    // Wishlist / Barang Favorit
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

});

// Dashboard & Mediasi Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $stats = [
            'users' => User::where('role', 'user')->count(),
            'products' => Product::count(),
            'sold_products' => Product::where('status', 'sold')->count(),
            'transactions' => Transaction::count(),
            'volume' => Transaction::whereIn('status', ['paid', 'shipped', 'completed'])->sum('agreed_price'),
            'reports' => Report::where('status', 'open')->count(),
        ];

        $transactions = Transaction::with(['product', 'buyer', 'seller'])->latest()->get();
        $reports = Report::with(['transaction.product', 'transaction.buyer', 'transaction.seller', 'reporter'])->latest()->get();
        $products = Product::with(['seller', 'category'])->latest()->get();
        $users = User::where('role', 'user')->withCount(['products', 'purchases', 'sales'])->latest()->get();

        $statusCounts = [
            Transaction::where('status', 'pending')->count(),
            Transaction::where('status', 'paid')->count(),
            Transaction::where('status', 'shipped')->count(),
            Transaction::where('status', 'completed')->count(),
            Transaction::where('status', 'disputed')->count(),
            Transaction::where('status', 'cancelled')->count(),
        ];

        $categories = Category::withCount('products')->get();
        $categoryLabels = $categories->pluck('name');
        $categoryCounts = $categories->pluck('products_count');

        return view('admin.dashboard', compact(
            'stats',
            'transactions',
            'reports',
            'products',
            'users',
            'statusCounts',
            'categoryLabels',
            'categoryCounts',
            'categories'
        ));
    })->name('dashboard');

    // Kelola Kategori Admin
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Admin masuk ke room chat antara pembeli & penjual
    Route::get('/transactions/{transaction}/chat', [ChatController::class, 'adminJoin'])->name('transactions.chat');

    // Admin selesaikan sengketa
    Route::post('/reports/{report}/resolve', function (Request $request, Report $report) {
        $decision = $request->input('decision', 'cancel');
        $report->update(['status' => 'resolved']);

        if ($decision === 'continue') {
            $report->transaction->update([
                'status' => 'paid',
                'notes' => 'Sengketa diselesaikan Admin: Transaksi dilanjutkan.',
            ]);
        } else {
            $report->transaction->update([
                'status' => 'cancelled',
                'notes' => 'Sengketa diselesaikan Admin: Transaksi dibatalkan.',
            ]);
            // Kembalikan stok barang menjadi available jika dibatalkan
            $product = $report->transaction->product;
            $product->update([
                'stock' => $product->stock + 1,
                'status' => 'available',
            ]);
        }

        return back()->with('success', 'Laporan sengketa berhasil diselesaikan oleh Admin.');
    })->name('reports.resolve');
});