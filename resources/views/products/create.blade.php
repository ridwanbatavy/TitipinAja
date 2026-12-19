@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <h4 class="fw-bold mb-1">Jual Barang / Buka Titipan</h4>
                <p class="text-muted small mb-4">Lengkapi detail barang agar pembeli tertarik dan mudah bernegosiasi.</p>

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <ul class="mb-0">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Barang / Jasa</label>
                            <input type="text" name="title" class="form-control rounded-3" placeholder="Contoh: Laptop ASUS VivoBook / Jastip Mie Gacoan" value="{{ old('title') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="category_id" class="form-select rounded-3" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Harga (Rp)</label>
                            <input type="number" name="price" class="form-control rounded-3" placeholder="50000" value="{{ old('price') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Stok Tersedia</label>
                            <input type="number" name="stock" class="form-control rounded-3" value="{{ old('stock', 1) }}" min="1" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi & Kondisi Barang</label>
                            <textarea name="description" rows="4" class="form-control rounded-3" placeholder="Jelaskan kondisi barang, lokasi COD, atau ketentuan nego..." required>{{ old('description') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Foto Produk</label>
                            <input type="file" name="image" id="imageInput" accept="image/*" class="form-control rounded-3">
                            <div class="mt-3 d-none" id="previewBox">
                                <img id="imagePreview" src="" alt="Preview" class="rounded-4 border" style="max-height: 220px; object-fit: cover;">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('home') }}" class="btn btn-light rounded-3 px-4">Batal</a>
                        <button type="submit" class="btn btn-brand px-4">Tayangkan Produk</button>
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
        reader.onload = ev => {
            document.getElementById('imagePreview').src = ev.target.result;
            document.getElementById('previewBox').classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush