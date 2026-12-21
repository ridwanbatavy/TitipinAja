@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-heart-fill text-danger me-2"></i>Barang Favorit Saya</h4>
        <p class="text-muted small mb-0">Simpan barang incaranmu sebelum checkout atau mengajukan nego harga.</p>
    </div>
    <a href="{{ route('home') }}" class="btn btn-light btn-sm rounded-pill px-3 border">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog
    </a>
</div>

<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">
    @forelse($wishlists as $item)
        @php
            $product = $item->product;
            $isSold = $product->status === 'sold' || $product->stock < 1;
        @endphp
        <div class="col">
            <div class="card product-card h-100 position-relative {{ $isSold ? 'opacity-75' : '' }}">
                <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="position-absolute top-0 end-0 m-2" style="z-index: 5;">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm rounded-circle shadow-sm" title="Hapus dari Favorit">
                        <i class="bi bi-heart-fill text-danger"></i>
                    </button>
                </form>

                <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark d-flex flex-column h-100">
                    <div class="position-relative">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/600x450/e2e8f0/475569?text=' . urlencode($product->title) }}"
                             alt="{{ $product->title }}" class="product-thumb">
                        <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-2 rounded-pill">
                            {{ $product->category->name }}
                        </span>
                        @if($isSold)
                            <div class="sold-overlay">
                                <span class="sold-stamp">SOLD / TERJUAL</span>
                            </div>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-bold mb-1 text-truncate">{{ $product->title }}</h6>
                        <div class="fs-5 fw-extrabold {{ $isSold ? 'text-muted text-decoration-line-through' : 'text-success' }} mb-2">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>
                        <p class="text-muted small mb-3 flex-grow-1">{{ Str::limit($product->description, 65) }}</p>
                        <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                            <span class="small text-muted">Penjual: {{ Str::words($product->seller->name, 1, '') }}</span>
                            @if($isSold)
                                <span class="badge bg-danger">TERJUAL</span>
                            @else
                                <span class="badge bg-light text-dark border">Stok: {{ $product->stock }}</span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="bg-white rounded-4 p-5 text-center border">
                <i class="bi bi-heart display-4 text-muted"></i>
                <h5 class="fw-bold mt-3">Daftar favorit masih kosong</h5>
                <p class="text-muted">Klik ikon hati pada produk di katalog untuk menyimpannya di sini.</p>
                <a href="{{ route('home') }}" class="btn btn-brand px-4">Jelajahi Katalog</a>
            </div>
        </div>
    @endforelse
</div>
@endsection