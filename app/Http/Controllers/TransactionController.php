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

        $adminFee = Transaction::calculateAdminFee($product->price);

        Transaction::create([
            'product_id' => $product->id,
            'buyer_id' => Auth::id(),
            'seller_id' => $product->user_id,
            'agreed_price' => $product->price,
            'admin_fee' => $adminFee,
            'payment_method' => $data['payment_method'],
            'status' => 'pending',
            'notes' => $data['notes'] ?: 'Checkout langsung via Rekber Admin TitipinAja.',
        ]);

        $newStock = max(0, $product->stock - 1);
        $product->update([
            'stock' => $newStock,
            'status' => $newStock === 0 ? 'sold' : 'available',
        ]);

        return redirect()->route('transactions.index')->with('success', 'Checkout berhasil! Silakan transfer ke Rekening Rekber Admin dan upload bukti pembayaran.');
    }

    public function uploadProof(Request $request, Transaction $transaction)
    {
        if ($transaction->buyer_id !== Auth::id() || $transaction->status !== 'pending') {
            abort(403);
        }

        $request->validate([
            'payment_method' => ['nullable', 'string', 'max:100'],
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $path = $request->file('payment_proof')->store('proofs', 'public');

        $transaction->update([
            'payment_method' => $request->payment_method ?: $transaction->payment_method,
            'payment_proof' => $path,
            'status' => 'verifying',
            'notes' => $request->notes ?: $transaction->notes,
        ]);

        return back()->with('success', 'Bukti transfer ke Admin berhasil dikirim! Menunggu verifikasi dana masuk oleh Admin.');
    }

    public function ship(Request $request, Transaction $transaction)
    {
        if ($transaction->seller_id !== Auth::id() || $transaction->status !== 'secured') {
            abort(403, 'Dana belum diverifikasi oleh Admin.');
        }

        $request->validate([
            'notes' => ['required', 'string', 'max:500'],
        ]);

        $transaction->update([
            'status' => 'shipped',
            'notes' => 'Info Pengiriman / Resi: ' . $request->notes,
        ]);

        return back()->with('success', 'Status diubah menjadi Dikirim. Dana tetap aman di Admin sampai pembeli menerima barang.');
    }

    public function complete(Transaction $transaction)
    {
        if ($transaction->buyer_id !== Auth::id() || $transaction->status !== 'shipped') {
            abort(403);
        }

        $transaction->update([
            'status' => 'completed',
            'notes' => 'Selesai: Barang diterima pembeli. Dana Rp ' . number_format($transaction->agreed_price, 0, ',', '.') . ' diteruskan Admin ke penjual.',
        ]);

        return back()->with('success', 'Transaksi selesai! Dana telah diteruskan Admin ke penjual. Silakan beri ulasan.');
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

        return back()->with('success', 'Laporan sengketa dikirim! Dana dibekukan sementara oleh Admin dan Admin akan masuk ke room chat.');
    }
}