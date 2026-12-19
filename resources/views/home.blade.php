@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">Katalog TitipinAja</h3>
</div>

<div class="row">
    @forelse($products as $product)
        <div class="col-md-4 mb-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <span class="badge bg-secondary mb-2">{{ $product->category->name }}</span>
                    <h5 class="card-title">{{ $product->title }}</h5>
                    <p class="text-primary fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <p class="card-text text-muted small">{{ Str::limit($product->description, 80) }}</p>
                    <small class="text-muted">Penjual: {{ $product->seller->name }}</small>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">Belum ada barang yang dijual. Silakan lanjutkan fitur CRUD Produk!</div>
        </div>
    @endforelse
</div>
@endsection