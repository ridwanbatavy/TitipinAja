<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Transaction $transaction)
    {
        if ($transaction->buyer_id !== Auth::id()) {
            abort(403);
        }

        if ($transaction->status !== 'completed') {
            return back()->with('error', 'Ulasan hanya bisa diberikan setelah transaksi selesai.');
        }

        if ($transaction->review) {
            return back()->with('error', 'Kamu sudah memberikan ulasan untuk transaksi ini.');
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        Review::create([
            'transaction_id' => $transaction->id,
            'product_id' => $transaction->product_id,
            'reviewer_id' => Auth::id(),
            'seller_id' => $transaction->seller_id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        return back()->with('success', 'Terima kasih! Rating & ulasan untuk penjual berhasil dikirim.');
    }
}