@extends('layouts.app')

@section('content')
@php $isSold = $product->status === 'sold' || $product->stock < 1; @endphp

<div class="mb-3">
    <a href="{{ route('home') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative">
            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/800x600/e2e8f0/475569?text=' . urlencode($product->title) }}"
                 alt="{{ $product->title }}" class="w-100" style="max-height: 460px; object-fit: cover;">
            @if($isSold)
                <div class="sold-overlay">
                    <span class="sold-stamp fs-3 px-4 py-2">SOLD / TERJUAL</span>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-semibold">
                    {{ $product->category->name }}
                </span>
                @if($isSold)
                    <span class="badge bg-danger rounded-pill px-3 py-2">SOLD / TERJUAL</span>
                @else
                    <span class="text-muted small">Stok: <strong>{{ $product->stock }}</strong></span>
                @endif
            </div>

            <h3 class="fw-bold mb-2">{{ $product->title }}</h3>
            <h2 class="fw-bolder {{ $isSold ? 'text-muted text-decoration-line-through' : 'text-success' }} mb-3">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </h2>

            {{-- Info Penjual (Sudah Rapi 1 Blok) --}}
            <div class="p-3 bg-light rounded-4 d-flex align-items-center gap-3 mb-4">
                <div class="avatar-circle flex-shrink-0" style="width:44px;height:44px;font-size:1.1rem;">
                    {{ strtoupper(substr($product->seller->name, 0, 1)) }}
                </div>
                <div>
                    <div class="fw-bold">{{ $product->seller->name }}</div>
                    <div class="text-muted small">
                        <i class="bi bi-whatsapp text-success me-1"></i>{{ $product->seller->phone ?? 'Chat via TitipinAja' }}
                    </div>
                    <div class="small mt-1">
                        <i class="bi bi-star-fill text-warning"></i>
                        <strong>{{ $avgRating > 0 ? $avgRating : 'Belum ada rating' }}</strong>
                        @if($sellerReviews->count())
                            <span class="text-muted">({{ $sellerReviews->count() }} ulasan pembeli)</span>
                        @endif
                    </div>
                </div>
            </div>

            <h6 class="fw-bold">Deskripsi Produk</h6>
            <p class="text-muted mb-4" style="white-space: pre-line;">{{ $product->description }}</p>

            @auth
                @if(auth()->id() === $product->user_id)
                    <div class="d-grid gap-2">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary w-100 rounded-3 fw-semibold">
                            <i class="bi bi-pencil-square me-1"></i>Edit Barang / Restock
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger w-100 rounded-3">
                                <i class="bi bi-trash me-1"></i>Hapus Barang Saya
                            </button>
                        </form>
                    </div>
                @elseif($isSold)
                    <div class="alert alert-danger rounded-4 mb-0 text-center fw-semibold">
                        <i class="bi bi-bag-x-fill me-1"></i>Barang ini sudah terjual (SOLD) dan tidak dapat dibeli lagi.
                    </div>
                @elseif(auth()->user()->role === 'user')
                    <div class="d-grid gap-2">
                        <form action="{{ route('chat.start', $product) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-brand w-100 py-2 fs-6">
                                <i class="bi bi-chat-dots-fill me-2"></i>Chat & Nego Harga
                            </button>
                        </form>
                        <button type="button" class="btn btn-outline-dark w-100 py-2 fw-semibold rounded-3" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                            <i class="bi bi-bag-check me-2"></i>Checkout Sekarang
                        </button>
                        <form action="{{ route('wishlist.toggle', $product) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn {{ $isWishlisted ? 'btn-danger' : 'btn-outline-danger' }} w-100 py-2 rounded-3 fw-semibold">
                                <i class="bi {{ $isWishlisted ? 'bi-heart-fill' : 'bi-heart' }} me-2"></i>
                                {{ $isWishlisted ? 'Tersimpan di Favorit' : 'Simpan ke Favorit' }}
                            </button>
                        </form>
                    </div>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-brand w-100 py-2">Login untuk Chat & Beli</a>
            @endauth
        </div>
    </div>
</div>

{{-- Kartu Daftar Ulasan Pembeli untuk Penjual --}}
<div class="card border-0 shadow-sm rounded-4 p-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-star-half text-warning me-2"></i>Ulasan untuk {{ $product->seller->name }}</h5>
        <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
            ★ {{ $avgRating > 0 ? $avgRating . ' / 5.0' : 'Belum ada ulasan' }}
        </span>
    </div>

    @forelse($sellerReviews as $rev)
        <div class="border-bottom py-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <div class="fw-bold small">
                    {{ $rev->reviewer->name }}
                    <span class="text-muted fw-normal">• membeli {{ $rev->product->title }}</span>
                </div>
                <div class="text-warning small">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="bi {{ $i <= $rev->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                    @endfor
                </div>
            </div>
            <p class="text-muted small mb-0">{{ $rev->comment ?: 'Pembeli memberikan rating tanpa komentar.' }}</p>
        </div>
    @empty
        <p class="text-muted small mb-0">Belum ada ulasan untuk penjual ini.</p>
    @endforelse
</div>

{{-- Modal Pilihan Metode Pembayaran --}}
@auth
@if(!$isSold && auth()->user()->role === 'user' && auth()->id() !== $product->user_id)
<div class="modal fade" id="checkoutModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('transactions.buy', $product) }}" method="POST" class="modal-content border-0 shadow rounded-4">
            @csrf
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Checkout & Pilih Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="p-3 bg-light rounded-3 mb-3 d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">{{ $product->title }}</span>
                    <span class="fw-bold text-success">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>

                <label class="form-label fw-semibold">Metode Pembayaran</label>
                <div class="d-grid gap-2 mb-3">
                    <label class="border rounded-3 p-2 d-flex align-items-center gap-2">
                        <input type="radio" name="payment_method" value="Transfer Bank (BCA / BRI / Mandiri)" checked>
                        <i class="bi bi-bank text-primary fs-5"></i>
                        <div>
                            <div class="fw-semibold small">Transfer Bank (BCA / BRI / Mandiri)</div>
                            <div class="text-muted" style="font-size:0.75rem;">Upload bukti transfer setelah checkout</div>
                        </div>
                    </label>
                    <label class="border rounded-3 p-2 d-flex align-items-center gap-2">
                        <input type="radio" name="payment_method" value="E-Wallet (DANA / GoPay / OVO / ShopeePay)">
                        <i class="bi bi-wallet2 text-info fs-5"></i>
                        <div>
                            <div class="fw-semibold small">E-Wallet (DANA / GoPay / OVO / ShopeePay)</div>
                            <div class="text-muted" style="font-size:0.75rem;">Transfer instan ke nomor e-wallet penjual</div>
                        </div>
                    </label>
                    <label class="border rounded-3 p-2 d-flex align-items-center gap-2">
                        <input type="radio" name="payment_method" value="QRIS (All Payment)">
                        <i class="bi bi-qr-code-scan text-dark fs-5"></i>
                        <div>
                            <div class="fw-semibold small">QRIS (Semua Aplikasi Pembayaran)</div>
                            <div class="text-muted" style="font-size:0.75rem;">Scan QR penjual & upload bukti bayar</div>
                        </div>
                    </label>
                    <label class="border rounded-3 p-2 d-flex align-items-center gap-2">
                        <input type="radio" name="payment_method" value="COD (Bayar di Tempat)">
                        <i class="bi bi-cash-coin text-success fs-5"></i>
                        <div>
                            <div class="fw-semibold small">COD (Bayar di Tempat)</div>
                            <div class="text-muted" style="font-size:0.75rem;">Ketemuan langsung & bayar tunai saat barang diterima</div>
                        </div>
                    </label>
                </div>

                <label class="form-label fw-semibold small">Catatan Alamat / Lokasi COD (Opsional)</label>
                <textarea name="notes" rows="2" class="form-control rounded-3" placeholder="Contoh: COD di gerbang kampus jam 4 sore..."></textarea>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-brand px-4">Konfirmasi Checkout</button>
            </div>
        </form>
    </div>
</div>
@endif
@endauth
@endsection