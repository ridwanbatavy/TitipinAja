@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-receipt-cutoff text-success me-2"></i>Transaksi Saya</h4>

<ul class="nav nav-pills mb-4 gap-2" id="trxTab" role="tablist">
    <li class="nav-item">
        <button class="nav-link active rounded-pill px-4" data-bs-toggle="tab" data-bs-target="#tab-beli">
            Pembelian Saya ({{ $purchases->count() }})
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link rounded-pill px-4" data-bs-toggle="tab" data-bs-target="#tab-jual">
            Penjualan Masuk ({{ $sales->count() }})
        </button>
    </li>
</ul>

<div class="tab-content">
    {{-- TAB PEMBELIAN --}}
    <div class="tab-pane fade show active" id="tab-beli">
        @forelse($purchases as $trx)
            <div class="card border-0 shadow-sm rounded-4 mb-3">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div>
                            <span class="badge bg-dark me-2">#TRX-{{ $trx->id }}</span>
                            <span class="fw-bold">{{ $trx->product->title }}</span>
                            <span class="text-muted small">• Penjual: {{ $trx->seller->name }}</span>
                        </div>
                        <span class="badge bg-info text-dark text-uppercase px-3 py-2 rounded-pill">{{ $trx->status }}</span>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-2">
                        <div class="fs-5 fw-bolder text-success">Rp {{ number_format($trx->agreed_price, 0, ',', '.') }}</div>
                        <span class="badge bg-light text-dark border px-3 py-2">
                            <i class="bi bi-credit-card me-1 text-primary"></i>{{ $trx->payment_method }}
                        </span>
                    </div>
                    <p class="small text-muted mb-3">{{ $trx->notes }}</p>

                    <div class="d-flex flex-wrap gap-2">
                        @if($trx->status === 'pending')
                            <form action="{{ route('transactions.pay', $trx) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 align-items-center">
                                @csrf
                                <select name="payment_method" class="form-select form-select-sm" style="max-width: 240px;">
                                    <option value="Transfer Bank (BCA / BRI / Mandiri)" {{ str_contains($trx->payment_method, 'Transfer') ? 'selected' : '' }}>Transfer Bank (BCA / BRI / Mandiri)</option>
                                    <option value="E-Wallet (DANA / GoPay / OVO / ShopeePay)" {{ str_contains($trx->payment_method, 'E-Wallet') ? 'selected' : '' }}>E-Wallet (DANA / GoPay / OVO / ShopeePay)</option>
                                    <option value="QRIS (All Payment)" {{ str_contains($trx->payment_method, 'QRIS') ? 'selected' : '' }}>QRIS (All Payment)</option>
                                    <option value="COD (Bayar di Tempat)" {{ str_contains($trx->payment_method, 'COD') ? 'selected' : '' }}>COD (Bayar di Tempat)</option>
                                </select>
                                <input type="file" name="payment_proof" accept="image/*" class="form-control form-control-sm" style="max-width:230px;">
                                <button class="btn btn-brand btn-sm px-3">Kirim Bukti / Konfirmasi COD</button>
                            </form>
                        @endif

                        @if($trx->status === 'shipped')
                    <form action="{{ route('transactions.complete', $trx) }}" method="POST">
                        @csrf
                        <button class="btn btn-success btn-sm rounded-pill px-4 fw-semibold">
                            <i class="bi bi-check-circle me-1"></i>Konfirmasi Barang Diterima
                        </button>
                    </form>
                @endif

                @if($trx->status === 'completed')
                    <div class="w-100 mt-3 pt-3 border-top">
                        @if($trx->review)
                            <div class="bg-light rounded-3 p-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small fw-bold text-success"><i class="bi bi-patch-check-fill me-1"></i>Ulasan Terkirim</span>
                                    <span class="text-warning small">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi {{ $i <= $trx->review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                        @endfor
                                    </span>
                                </div>
                                <p class="small text-muted mb-0">{{ $trx->review->comment ?: 'Tanpa komentar.' }}</p>
                            </div>
                        @else
                            <form action="{{ route('reviews.store', $trx) }}" method="POST" class="bg-light rounded-3 p-3">
                                @csrf
                                <div class="fw-bold small mb-2"><i class="bi bi-star-fill text-warning me-1"></i>Beri Rating & Ulasan untuk {{ $trx->seller->name }}</div>
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-3">
                                        <select name="rating" class="form-select form-select-sm" required>
                                            <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Puas)</option>
                                            <option value="4">⭐⭐⭐⭐ (4 - Puas)</option>
                                            <option value="3">⭐⭐⭐ (3 - Cukup)</option>
                                            <option value="2">⭐⭐ (2 - Kurang)</option>
                                            <option value="1">⭐ (1 - Kecewa)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="comment" class="form-control form-control-sm" placeholder="Tulis pengalaman transaksimu dengan penjual ini..." required>
                                    </div>
                                    <div class="col-md-3">
                                        <button type="submit" class="btn btn-brand btn-sm w-100">Kirim Ulasan</button>
                                    </div>
                                </div>
                            </form>
                        @endif
                    </div>
                @endif

                @if(in_array($trx->status, ['paid', 'shipped', 'disputed']))
                                        @endif

                        @if(in_array($trx->status, ['paid', 'shipped', 'disputed']))
                            <form action="{{ route('transactions.report', $trx) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <input type="text" name="reason" class="form-control form-control-sm" placeholder="Alasan kendala..." required>
                                <button class="btn btn-outline-danger btn-sm">Lapor Admin</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-4 p-5 text-center text-muted border">Belum ada riwayat pembelian.</div>
        @endforelse
    </div>

    {{-- TAB PENJUALAN --}}
    <div class="tab-pane fade" id="tab-jual">
        @forelse($sales as $trx)
            <div class="card border-0 shadow-sm rounded-4 mb-3">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div>
                            <span class="badge bg-dark me-2">#TRX-{{ $trx->id }}</span>
                            <span class="fw-bold">{{ $trx->product->title }}</span>
                            <span class="text-muted small">• Pembeli: {{ $trx->buyer->name }}</span>
                        </div>
                        <span class="badge bg-warning text-dark text-uppercase px-3 py-2 rounded-pill">{{ $trx->status }}</span>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-2">
                        <div class="fs-5 fw-bolder text-success">Rp {{ number_format($trx->agreed_price, 0, ',', '.') }}</div>
                        <span class="badge bg-light text-dark border px-3 py-2">
                            <i class="bi bi-credit-card me-1 text-primary"></i>{{ $trx->payment_method }}
                        </span>
                    </div>
                    <p class="small text-muted mb-3">{{ $trx->notes }}</p>

                    @if($trx->payment_proof)
                        <div class="mb-3">
                            <a href="{{ asset('storage/' . $trx->payment_proof) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill">
                                <i class="bi bi-image me-1"></i>Lihat Bukti Pembayaran Pembeli
                            </a>
                        </div>
                    @endif

                    @if($trx->status === 'paid')
                        <form action="{{ route('transactions.ship', $trx) }}" method="POST" class="d-flex flex-wrap gap-2">
                            @csrf
                            <input type="text" name="notes" class="form-control form-control-sm" style="max-width: 320px;" placeholder="Masukkan No. Resi atau Jadwal/Lokasi COD" required>
                            <button class="btn btn-brand btn-sm px-3">Kirim Barang / Konfirmasi COD</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-4 p-5 text-center text-muted border">Belum ada pesanan masuk.</div>
        @endforelse
    </div>
</div>
@endsection