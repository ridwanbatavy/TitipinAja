<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with(['product.seller', 'product.category'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('wishlists.index', compact('wishlists'));
    }

    public function toggle(Product $product)
    {
        if ($product->user_id === Auth::id()) {
            return back()->with('error', 'Kamu tidak bisa menyimpan barang milikmu sendiri ke favorit.');
        }

        $existing = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Barang dihapus dari daftar favorit.');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Barang disimpan ke daftar favorit!');
    }
}