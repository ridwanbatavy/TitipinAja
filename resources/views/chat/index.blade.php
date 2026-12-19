@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h4 class="fw-bold mb-3"><i class="bi bi-chat-square-text-fill text-primary me-2"></i>Kotak Masuk & Nego</h4>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="list-group list-group-flush">
                @forelse($conversations as $conv)
                    @php
                        $lawan = $conv->buyer_id === auth()->id() ? $conv->seller : $conv->buyer;
                        $lastMsg = $conv->messages->first();
                    @endphp
                    <a href="{{ route('chat.show', $conv) }}" class="list-group-item list-group-item-action p-3 d-flex align-items-center gap-3 {{ $conv->unread_count > 0 ? 'bg-info bg-opacity-10' : '' }}">
                        <div class="avatar-circle flex-shrink-0">{{ strtoupper(substr($lawan->name, 0, 1)) }}</div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">{{ $lawan->name }}</span>
                                <small class="text-muted">{{ $conv->updated_at->diffForHumans() }}</small>
                            </div>
                            <div class="small text-primary fw-semibold text-truncate">{{ $conv->product->title }}</div>
                            <div class="small text-muted text-truncate">
                                {{ $lastMsg ? $lastMsg->body : 'Mulai obrolan...' }}
                            </div>
                        </div>
                        <div class="d-flex flex-column align-items-end gap-1">
                            <span class="badge bg-light text-dark border">Rp {{ number_format($conv->product->price, 0, ',', '.') }}</span>
                            @if($conv->unread_count > 0)
                                <span class="badge rounded-pill bg-danger">{{ $conv->unread_count }} baru</span>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-chat-dots display-5"></i>
                        <p class="mt-2 mb-0">Belum ada percakapan. Klik "Chat & Nego Harga" di halaman produk untuk mulai menawar!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection