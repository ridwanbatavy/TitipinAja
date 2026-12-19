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

        // Tampilkan barang 'available' di atas, dan barang 'sold' tetap terlihat dengan label TERJUAL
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

        return view('home', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load(['seller', 'category']);
        return view('products.show', compact('product'));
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