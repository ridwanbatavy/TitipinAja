@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1">Edit Produk</h4>
                        <p class="text-muted small mb-0">Perbarui harga, deskripsi, foto, atau tambah stok jika ingin menjual ulang.</p>
                    </div>
                    <a href="{{ route('profile.index') }}" class="btn btn-light btn-sm rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <ul class="mb-0">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Barang / Jasa</label>
                            <input type="text" name="title" class="form-control rounded-3" value="{{ old('title', $product->title) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="category_id" class="form-select rounded-3" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Harga (Rp)</label>
                            <input type="number" name="price" class="form-control rounded-3" value="{{ old('price', (int) $product->price) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Stok</label>
                            <input type="number" name="stock" class="form-control rounded-3" value="{{ old('stock', $product->stock) }}" min="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status Barang</label>
                            <select name="status" class="form-select rounded-3">
                                <option value="available" {{ $product->status === 'available' ? 'selected' : '' }}>Tersedia (Available)</option>
                                <option value="sold" {{ $product->status === 'sold' ? 'selected' : '' }}>Terjual (SOLD)</option>
                                <option value="archived" {{ $product->status === 'archived' ? 'selected' : '' }}>Arsipkan</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi & Kondisi Barang</label>
                            <textarea name="description" rows="4" class="form-control rounded-3" required>{{ old('description', $product->description) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Ganti Foto Produk <span class="text-muted fw-normal">(opsional)</span></label>
                            <input type="file" name="image" id="imageInput" accept="image/*" class="form-control rounded-3">
                            <div class="mt-3">
                                <img id="imagePreview"
                                     src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/400x300/e2e8f0/475569?text=No+Image' }}"
                                     alt="Preview" class="rounded-4 border" style="max-height: 200px; object-fit: cover;">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('profile.index') }}" class="btn btn-light rounded-3 px-4">Batal</a>
                        <button type="submit" class="btn btn-brand px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('imageInput').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = ev => document.getElementById('imagePreview').src = ev.target.result;
        reader.readAsDataURL(file);
    });
</script>
@endpush