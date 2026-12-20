<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Report;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $purchases = Transaction::with(['product', 'seller', 'review'])
            ->where('buyer_id', $userId)
            ->latest()
            ->get();

        $sales = Transaction::with(['product', 'buyer'])
            ->where('seller_id', $userId)
            ->latest()
            ->get();

        return view('transactions.index', compact('purchases', 'sales'));
    }

    public function storeDirect(Request $request, Product $product)
    {
        if ($product->user_id === Auth::id() || $product->status === 'sold' || $product->stock < 1) {
            return back()->with('error', 'Barang ini sudah terjual atau tidak tersedia.');
        }

        $data = $request->validate([
            'payment_method' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        Transaction::create([
            'product_id' => $product->id,
            'buyer_id' => Auth::id(),
            'seller_id' => $product->user_id,
            'agreed_price' => $product->price,
            'payment_method' => $data['payment_method'],
            'status' => 'pending',
            'notes' => $data['notes'] ?: 'Checkout langsung sesuai harga katalog.',
        ]);

        // Langsung kurangi stok & ubah status barang menjadi SOLD jika stok 0
        $newStock = max(0, $product->stock - 1);
        $product->update([
            'stock' => $newStock,
            'status' => $newStock === 0 ? 'sold' : 'available',
        ]);

        return redirect()->route('transactions.index')->with('success', 'Checkout berhasil! Barang ditandai SOLD, silakan selesaikan pembayaran.');
    }

    public function uploadProof(Request $request, Transaction $transaction)
    {
        if ($transaction->buyer_id !== Auth::id()) {
            abort(403);
        }

        $isCod = str_contains(strtolower($transaction->payment_method), 'cod');

        $request->validate([
            'payment_method' => ['nullable', 'string', 'max:100'],
            'payment_proof' => [$isCod ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $method = $request->payment_method ?: $transaction->payment_method;
        $isCodNow = str_contains(strtolower($method), 'cod');

        $path = $transaction->payment_proof;
        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('proofs', 'public');
        }

        $transaction->update([
            'payment_method' => $method,
            'payment_proof' => $path,
            'status' => 'paid',
            'notes' => $request->notes ?: ($isCodNow ? 'Konfirmasi pesanan COD (Bayar di Tempat).' : $transaction->notes),
        ]);

        return back()->with('success', $isCodNow ? 'Pesanan COD dikonfirmasi ke penjual!' : 'Bukti pembayaran berhasil dikirim ke penjual.');
    }

    public function ship(Request $request, Transaction $transaction)
    {
        if ($transaction->seller_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'notes' => ['required', 'string', 'max:500'],
        ]);

        $transaction->update([
            'status' => 'shipped',
            'notes' => 'Info Pengiriman/COD: ' . $request->notes,
        ]);

        return back()->with('success', 'Status diubah menjadi Dikirim / Siap COD.');
    }

    public function complete(Transaction $transaction)
    {
        if ($transaction->buyer_id !== Auth::id()) {
            abort(403);
        }

        $transaction->update(['status' => 'completed']);

        return back()->with('success', 'Transaksi selesai! Terima kasih sudah bertransaksi di TitipinAja.');
    }

    public function report(Request $request, Transaction $transaction)
    {
        if (!in_array(Auth::id(), [$transaction->buyer_id, $transaction->seller_id])) {
            abort(403);
        }

        $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        Report::create([
            'transaction_id' => $transaction->id,
            'reporter_id' => Auth::id(),
            'reason' => $request->reason,
            'status' => 'open',
        ]);

        $transaction->update(['status' => 'disputed']);

        return back()->with('success', 'Laporan sengketa dikirim ke Admin. Admin dapat masuk ke room chat untuk membantu mediasi.');
    }
}