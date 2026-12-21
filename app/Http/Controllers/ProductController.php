<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('products')->get();

        $query = Product::with(['seller', 'category'])
            ->whereIn('status', ['available', 'sold'])
            ->orderByRaw("CASE WHEN status = 'available' THEN 0 ELSE 1 END");

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        match ($request->sort) {
            'cheapest' => $query->orderBy('price', 'asc'),
            'expensive' => $query->orderBy('price', 'desc'),
            default => $query->latest(),
        };

        $products = $query->get();

        $wishlistedIds = Auth::check()
            ? Auth::user()->wishlists()->pluck('product_id')->toArray()
            : [];

        return view('home', compact('products', 'categories', 'wishlistedIds'));
    }

    public function show(Product $product)
    {
        $product->load(['seller.reviewsReceived.reviewer', 'seller.reviewsReceived.product', 'category']);

        $sellerReviews = $product->seller->reviewsReceived()->with(['reviewer', 'product'])->latest()->get();
        $avgRating = round($sellerReviews->avg('rating') ?? 0, 1);

        $isWishlisted = Auth::check()
            ? Auth::user()->wishlists()->where('product_id', $product->id)->exists()
            : false;

        return view('products.show', compact('product', 'sellerReviews', 'avgRating', 'isWishlisted'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:1000'],
            'stock' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['user_id'] = Auth::id();
        $data['status'] = 'available';

        Product::create($data);

        return redirect()->route('home')->with('success', 'Barang berhasil dipajang di katalog!');
    }

    public function edit(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403);
        }

        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:1000'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:available,sold,archived'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Otomatis kembalikan ke available jika stok ditambah > 0 dan status sebelumnya sold
        if ($data['stock'] > 0 && $product->status === 'sold' && $data['status'] === 'sold') {
            $data['status'] = 'available';
        } elseif ($data['stock'] === 0) {
            $data['status'] = 'sold';
        }

        $product->update($data);

        return redirect()->route('profile.index')->with('success', 'Data produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        if ($product->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403);
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }
}