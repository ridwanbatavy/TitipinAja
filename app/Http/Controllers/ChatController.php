<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $conversations = Conversation::with([
                'product',
                'buyer',
                'seller',
                'messages' => fn($q) => $q->latest(),
            ])
            ->withCount(['messages as unread_count' => function ($q) use ($userId) {
                $q->where('is_read', false)->where('sender_id', '!=', $userId);
            }])
            ->where('buyer_id', $userId)
            ->orWhere('seller_id', $userId)
            ->latest('updated_at')
            ->get();

        return view('chat.index', compact('conversations'));
    }

    public function unreadCount()
    {
        $userId = Auth::id();

        $unreadQuery = Message::with('sender')
            ->where('is_read', false)
            ->where('sender_id', '!=', $userId)
            ->whereHas('conversation', function ($q) use ($userId) {
                $q->where('buyer_id', $userId)->orWhere('seller_id', $userId);
            });

        $count = $unreadQuery->count();
        $latest = $unreadQuery->latest('id')->first();

        return response()->json([
            'count' => $count,
            'latest' => $latest ? [
                'id' => $latest->id,
                'sender_name' => $latest->sender->name,
                'body' => $latest->body,
                'url' => route('chat.show', $latest->conversation_id),
            ] : null,
        ]);
    }

    public function start(Product $product)
    {
        if ($product->user_id === Auth::id()) {
            return back()->with('error', 'Kamu tidak bisa chat dengan barang milikmu sendiri.');
        }

        if ($product->status === 'sold' || $product->stock < 1) {
            return back()->with('error', 'Barang ini sudah terjual (SOLD).');
        }

        $conversation = Conversation::firstOrCreate([
            'product_id' => $product->id,
            'buyer_id' => Auth::id(),
            'seller_id' => $product->user_id,
        ]);

        return redirect()->route('chat.show', $conversation);
    }

    public function adminJoin(Transaction $transaction)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $conversation = Conversation::firstOrCreate([
            'product_id' => $transaction->product_id,
            'buyer_id' => $transaction->buyer_id,
            'seller_id' => $transaction->seller_id,
        ]);

        return redirect()->route('chat.show', $conversation);
    }

    public function show(Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);

        $conversation->load(['product', 'buyer', 'seller', 'messages.sender']);

        // Hanya tandai dibaca jika bukan admin yang sedang memantau
        if (Auth::user()->role !== 'admin') {
            Message::where('conversation_id', $conversation->id)
                ->where('sender_id', '!=', Auth::id())
                ->update(['is_read' => true]);
        }

        return view('chat.show', compact('conversation'));
    }

    public function send(Request $request, Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
            'offer_price' => ['nullable', 'numeric', 'min:1000'],
        ]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'body' => $data['body'],
            'offer_price' => Auth::user()->role === 'admin' ? null : ($data['offer_price'] ?? null),
        ]);

        $conversation->touch();
        $message->load('sender');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->formatMessage($message, $conversation),
            ]);
        }

        return back();
    }

    public function fetch(Request $request, Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);

        $afterId = (int) $request->query('after_id', 0);

        if (Auth::user()->role !== 'admin') {
            Message::where('conversation_id', $conversation->id)
                ->where('sender_id', '!=', Auth::id())
                ->where('id', '>', $afterId)
                ->update(['is_read' => true]);
        }

        $messages = Message::with('sender')
            ->where('conversation_id', $conversation->id)
            ->where('id', '>', $afterId)
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn($msg) => $this->formatMessage($msg, $conversation));

        return response()->json(['messages' => $messages]);
    }

    public function acceptOffer(Message $message)
    {
        $conversation = $message->conversation;
        $product = $conversation->product;

        if ($conversation->seller_id !== Auth::id() || !$message->offer_price) {
            abort(403);
        }

        if ($product->status === 'sold' || $product->stock < 1) {
            return back()->with('error', 'Barang ini sudah terjual sebelumnya.');
        }

        $adminFee = Transaction::calculateAdminFee($message->offer_price);
        $totalPayable = $message->offer_price + $adminFee;

        Transaction::create([
            'product_id' => $product->id,
            'buyer_id' => $conversation->buyer_id,
            'seller_id' => $conversation->seller_id,
            'agreed_price' => $message->offer_price,
            'admin_fee' => $adminFee,
            'payment_method' => 'Transfer Bank Rekber Admin (BCA / BRI / Mandiri)',
            'status' => 'pending',
            'notes' => 'Deal harga nego melalui chat (via Rekber Admin).',
        ]);

        $newStock = max(0, $product->stock - 1);
        $product->update([
            'stock' => $newStock,
            'status' => $newStock === 0 ? 'sold' : 'available',
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'body' => '✅ Penawaran Rp ' . number_format($message->offer_price, 0, ',', '.') . ' diterima! Total bayar ke Rekber Admin: Rp ' . number_format($totalPayable, 0, ',', '.') . ' (termasuk Fee Admin Rp ' . number_format($adminFee, 0, ',', '.') . '). Silakan selesaikan pembayaran di menu Transaksi.',
        ]);

        return redirect()->route('transactions.index')->with('success', 'Tawaran disetujui! Menunggu pembeli transfer ke Rekening Rekber Admin.');
    }

    private function authorizeParticipant(Conversation $conversation): void
    {
        if (Auth::user()->role === 'admin') {
            return;
        }

        if (!in_array(Auth::id(), [$conversation->buyer_id, $conversation->seller_id])) {
            abort(403);
        }
    }

    private function formatMessage(Message $msg, Conversation $conversation): array
    {
        return [
            'id' => $msg->id,
            'sender_id' => $msg->sender_id,
            'sender_name' => $msg->sender->name,
            'sender_role' => $msg->sender->role,
            'body' => $msg->body,
            'offer_price' => $msg->offer_price,
            'offer_formatted' => $msg->offer_price ? 'Rp ' . number_format($msg->offer_price, 0, ',', '.') : null,
            'time' => $msg->created_at->format('H:i'),
            'is_mine' => $msg->sender_id === Auth::id(),
            'can_accept' => $msg->offer_price && $conversation->seller_id === Auth::id() && $msg->sender_id !== Auth::id(),
            'accept_url' => route('chat.acceptOffer', $msg->id),
        ];
    }
}