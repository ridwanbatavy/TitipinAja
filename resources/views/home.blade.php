@extends('layouts.app')

@section('content')
<div class="hero-banner p-4 p-md-5 mb-4 shadow-sm position-relative overflow-hidden">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <span class="badge bg-white text-dark rounded-pill px-3 py-2 mb-3 fw-semibold">
                <i class="bi bi-lightning-charge-fill text-warning me-1"></i>Nego Harga Langsung di Chat
            </span>
            <h1 class="fw-bolder display-6 mb-2">Titip, Tawar, dan Transaksi Tanpa Ribet.</h1>
            <p class="text-white-50 mb-4">
                Hubungi penjual langsung, ajukan harga deal terbaikmu, dan selesaikan transaksi dengan aman di bawah pemantauan Admin.
            </p>
            <div class="d-flex flex-wrap gap-2">
                @auth
                    @if(auth()->user()->role === 'user')
                        <a href="{{ route('products.create') }}" class="btn btn-light fw-bold rounded-pill px-4 py-2">
                            <i class="bi bi-camera me-1"></i>Mulai Jual Barang
                        </a>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="btn btn-light fw-bold rounded-pill px-4 py-2">Gabung Sekarang</a>
                @endauth
                <a href="#katalog" class="btn btn-outline-light rounded-pill px-4 py-2">Jelajahi Katalog</a>
            </div>
        </div>
        <div class="col-lg-4 d-none d-lg-block text-end">
            <i class="bi bi-shop-window" style="font-size: 7rem; opacity: 0.22;"></i>
        </div>
    </div>
</div>

<div id="katalog" class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div class="d-flex gap-2 overflow-auto pb-1">
        <a href="{{ route('home', ['q' => request('q')]) }}"
           class="btn cat-pill {{ !request('category') ? 'btn-dark' : 'btn-white bg-white border' }}">
            Semua
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('home', ['category' => $cat->slug, 'q' => request('q')]) }}"
               class="btn cat-pill {{ request('category') === $cat->slug ? 'btn-dark' : 'btn-white bg-white border' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('home') }}" class="d-flex gap-2">
        <input type="hidden" name="category" value="{{ request('category') }}">
        <input type="hidden" name="q" value="{{ request('q') }}">
        <select name="sort" onchange="this.form.submit()" class="form-select form-select-sm rounded-pill bg-white px-3">
            <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Terbaru</option>
            <option value="cheapest" {{ request('sort') === 'cheapest' ? 'selected' : '' }}>Harga Termurah</option>
            <option value="expensive" {{ request('sort') === 'expensive' ? 'selected' : '' }}>Harga Termahal</option>
        </select>
    </form>
</div>

<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">
    @forelse($products as $product)
        @php
            $isSold = $product->status === 'sold' || $product->stock < 1;
            $isFav = in_array($product->id, $wishlistedIds ?? []);
        @endphp
        <div class="col">
            <div class="card product-card h-100 position-relative {{ $isSold ? 'opacity-75' : '' }}">
                @auth
                    @if(auth()->user()->role === 'user' && auth()->id() !== $product->user_id)
                        <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="position-absolute top-0 end-0 m-2" style="z-index: 5;">
                            @csrf
                            <button type="submit" class="btn btn-light btn-sm rounded-circle shadow-sm" title="{{ $isFav ? 'Hapus Favorit' : 'Simpan Favorit' }}">
                                <i class="bi {{ $isFav ? 'bi-heart-fill text-danger' : 'bi-heart text-dark' }}"></i>
                            </button>
                        </form>
                    @endif
                @endauth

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
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar-circle" style="width:26px;height:26px;font-size:0.7rem;">
                                    {{ strtoupper(substr($product->seller->name, 0, 1)) }}
                                </span>
                                <span class="small text-muted fw-medium">{{ Str::words($product->seller->name, 1, '') }}</span>
                            </div>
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
                <i class="bi bi-box-seam display-4 text-muted"></i>
                <h5 class="fw-bold mt-3">Belum ada barang ditemukan</h5>
                <p class="text-muted">Jadilah yang pertama memajang barang atau jasa titipmu di sini!</p>
                @auth
                    <a href="{{ route('products.create') }}" class="btn btn-brand px-4">+ Tambah Produk Pertama</a>
                @endauth
            </div>
        </div>
    @endforelse
</div>
@endsection