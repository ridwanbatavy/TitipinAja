@extends('layouts.app')

@push('styles')
<style>
    .chat-box {
        height: 430px;
        overflow-y: auto;
        background: #f8fafc;
        padding: 1.25rem;
    }
    .bubble {
        max-width: 76%;
        padding: 0.7rem 1rem;
        border-radius: 16px;
        font-size: 0.92rem;
    }
    .bubble-mine {
        background: #0d9488;
        color: #fff;
        border-bottom-right-radius: 4px;
        margin-left: auto;
    }
    .bubble-other {
        background: #fff;
        color: #0f172a;
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 4px;
    }
    .bubble-admin {
        background: #fef3c7;
        color: #78350f;
        border: 1.5px solid #f59e0b;
        border-radius: 14px;
        max-width: 85%;
    }
</style>
@endpush

@section('content')
@php
    $isAdmin = auth()->user()->role === 'admin';
    $isBuyer = $conversation->buyer_id === auth()->id();
    $lawan = $isBuyer ? $conversation->seller : $conversation->buyer;
@endphp

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            {{-- Header Chat --}}
            <div class="bg-white p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ $isAdmin ? route('admin.dashboard') : route('chat.index') }}" class="btn btn-light btn-sm rounded-circle">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                    <div class="avatar-circle">{{ strtoupper(substr($lawan->name, 0, 1)) }}</div>
                    <div>
                        @if($isAdmin)
                            <div class="fw-bold">
                                Mediasi: {{ $conversation->buyer->name }} <span class="text-muted">↔</span> {{ $conversation->seller->name }}
                            </div>
                        @else
                            <div class="fw-bold">
                                {{ $lawan->name }}
                                <span class="badge bg-light text-dark border">{{ $isBuyer ? 'Penjual' : 'Pembeli' }}</span>
                            </div>
                        @endif
                        <a href="{{ route('products.show', $conversation->product) }}" class="small text-decoration-none fw-semibold text-primary">
                            {{ $conversation->product->title }} — Rp {{ number_format($conversation->product->price, 0, ',', '.') }}
                            @if($conversation->product->status === 'sold')
                                <span class="badge bg-danger ms-1">SOLD</span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>

            @if($isAdmin)
                <div class="bg-warning bg-opacity-25 px-3 py-2 border-bottom small fw-semibold text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-shield-fill-exclamation text-warning fs-5"></i>
                    <span>Mode Mediasi Admin: Pesan Anda akan tampil dengan label <strong>Admin Mediator</strong> kepada pembeli dan penjual.</span>
                </div>
            @endif

            {{-- Area Pesan --}}
            <div class="chat-box d-flex flex-column gap-3" id="chatBox">
                @foreach($conversation->messages as $msg)
                    @php
                        $mine = $msg->sender_id === auth()->id();
                        $fromAdmin = $msg->sender->role === 'admin';
                    @endphp
                    <div class="d-flex flex-column {{ $fromAdmin ? 'align-items-center' : ($mine ? 'align-items-end' : 'align-items-start') }}" data-msg-id="{{ $msg->id }}">
                        <div class="bubble {{ $fromAdmin ? 'bubble-admin' : ($mine ? 'bubble-mine' : 'bubble-other') }} shadow-sm">
                            @if($fromAdmin)
                                <div class="small fw-bold mb-1"><i class="bi bi-shield-check me-1"></i>Admin Mediator ({{ $msg->sender->name }})</div>
                            @endif
                            @if($msg->offer_price)
                                <div class="p-2 mb-2 rounded-3 {{ $mine ? 'bg-white bg-opacity-25' : 'bg-warning bg-opacity-10 border border-warning' }}">
                                    <div class="small fw-bold"><i class="bi bi-tag-fill me-1"></i>Penawaran Harga:</div>
                                    <div class="fs-5 fw-bolder">Rp {{ number_format($msg->offer_price, 0, ',', '.') }}</div>
                                    @if(!$isBuyer && !$isAdmin && !$mine && $conversation->product->status !== 'sold')
                                        <form action="{{ route('chat.acceptOffer', $msg) }}" method="POST" class="mt-2">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                                                <i class="bi bi-check2-circle me-1"></i>Terima Tawaran & Checkout (SOLD)
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endif
                            <div>{{ $msg->body }}</div>
                        </div>
                        <small class="text-muted mt-1" style="font-size: 0.7rem;">{{ $msg->created_at->format('H:i') }}</small>
                    </div>
                @endforeach
            </div>

            {{-- Panel Input Pesan --}}
            <div class="bg-white p-3 border-top">
                @if($isBuyer && !$isAdmin && $conversation->product->status !== 'sold')
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="small text-muted fw-semibold"><i class="bi bi-lightning-fill text-warning"></i>Tawar Cepat:</span>
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill quick-offer" data-discount="0.05">-5%</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill quick-offer" data-discount="0.10">-10%</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill quick-offer" data-discount="0.15">-15%</button>
                        <div class="input-group input-group-sm ms-auto" style="max-width: 210px;">
                            <span class="input-group-text">Rp</span>
                            <input type="number" id="offerInput" class="form-control" placeholder="Harga tawaran (opsional)">
                        </div>
                    </div>
                @endif

                <form id="chatForm" class="d-flex gap-2">
                    <input type="text" id="bodyInput" class="form-control rounded-pill px-3"
                           placeholder="{{ $isAdmin ? 'Tulis arahan atau solusi mediasi sebagai Admin...' : 'Tulis pesan atau alasan nego...' }}" required>
                    <button type="submit" class="btn btn-brand rounded-pill px-4">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const chatBox = document.getElementById('chatBox');
    const chatForm = document.getElementById('chatForm');
    const bodyInput = document.getElementById('bodyInput');
    const offerInput = document.getElementById('offerInput');
    const basePrice = {{ (int) $conversation->product->price }};
    const sendUrl = "{{ route('chat.send', $conversation) }}";
    const fetchUrl = "{{ route('chat.fetch', $conversation) }}";
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    chatBox.scrollTop = chatBox.scrollHeight;

    document.querySelectorAll('.quick-offer').forEach(btn => {
        btn.addEventListener('click', () => {
            const disc = parseFloat(btn.dataset.discount);
            const negoPrice = Math.round((basePrice * (1 - disc)) / 1000) * 1000;
            offerInput.value = negoPrice;
            if (!bodyInput.value) {
                bodyInput.value = `Halo kak, boleh nego di harga Rp ${negoPrice.toLocaleString('id-ID')}?`;
            }
        });
    });

    function appendMessage(msg) {
        if (document.querySelector(`[data-msg-id="${msg.id}"]`)) return;

        const fromAdmin = msg.sender_role === 'admin';
        let alignClass = msg.is_mine ? 'align-items-end' : 'align-items-start';
        let bubbleClass = msg.is_mine ? 'bubble-mine' : 'bubble-other';
        let adminHeader = '';

        if (fromAdmin) {
            alignClass = 'align-items-center';
            bubbleClass = 'bubble-admin';
            adminHeader = `<div class="small fw-bold mb-1"><i class="bi bi-shield-check me-1"></i>Admin Mediator (${msg.sender_name})</div>`;
        }

        let offerHtml = '';
        if (msg.offer_price) {
            const boxClass = msg.is_mine ? 'bg-white bg-opacity-25' : 'bg-warning bg-opacity-10 border border-warning';
            const acceptBtn = msg.can_accept ? `
                <form action="${msg.accept_url}" method="POST" class="mt-2">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">Terima Tawaran & Checkout (SOLD)</button>
                </form>` : '';
            offerHtml = `<div class="p-2 mb-2 rounded-3 ${boxClass}">
                <div class="small fw-bold">Penawaran Harga:</div>
                <div class="fs-5 fw-bolder">${msg.offer_formatted}</div>${acceptBtn}
            </div>`;
        }

        const wrapper = document.createElement('div');
        wrapper.className = `d-flex flex-column ${alignClass}`;
        wrapper.dataset.msgId = msg.id;
        wrapper.innerHTML = `
            <div class="bubble ${bubbleClass} shadow-sm">
                ${adminHeader}
                ${offerHtml}
                <div>${msg.body}</div>
            </div>
            <small class="text-muted mt-1" style="font-size:0.7rem;">${msg.time}</small>
        `;
        chatBox.appendChild(wrapper);
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const body = bodyInput.value.trim();
        if (!body) return;

        const payload = {
            body: body,
            offer_price: offerInput ? offerInput.value : null
        };

        bodyInput.value = '';
        if (offerInput) offerInput.value = '';

        const res = await fetch(sendUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(payload)
        });

        if (res.ok) {
            const data = await res.json();
            appendMessage(data.message);
        }
    });

    setInterval(async () => {
        const items = chatBox.querySelectorAll('[data-msg-id]');
        const lastId = items.length ? items[items.length - 1].dataset.msgId : 0;
        const res = await fetch(`${fetchUrl}?after_id=${lastId}`);
        if (res.ok) {
            const data = await res.json();
            data.messages.forEach(appendMessage);
        }
    }, 3000);
</script>
@endpush