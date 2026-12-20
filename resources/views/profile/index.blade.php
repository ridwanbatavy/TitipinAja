@extends('layouts.app')

@section('content')
<div class="row g-4">
    {{-- Kolom Kiri: Kartu Profil & Edit Akun --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 text-center">
            <div class="avatar-circle mx-auto mb-3" style="width:72px;height:72px;font-size:1.8rem;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
            <p class="text-muted small mb-2">{{ $user->email }}</p>
            <div class="d-inline-flex align-items-center justify-content-center gap-1 bg-warning bg-opacity-10 text-dark px-3 py-1 rounded-pill small fw-semibold mx-auto">
                <i class="bi bi-star-fill text-warning"></i>
                <span>{{ $avgRating > 0 ? $avgRating : 'Baru' }}</span>
                <span class="text-muted">({{ $totalReviews }} ulasan)</span>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-person-gear me-2 text-primary"></i>Edit Profil & Keamanan</h6>
            @if ($errors->any())
                <div class="alert alert-danger small rounded-3">
                    <ul class="mb-0">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control rounded-3" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">No. WhatsApp / HP</label>
                    <input type="text" name="phone" class="form-control rounded-3" value="{{ old('phone', $user->phone) }}" placeholder="0812...">
                </div>
                <hr>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password Baru <span class="text-muted fw-normal">(kosongkan jika tidak ganti)</span></label>
                    <input type="password" name="password" class="form-control rounded-3" placeholder="Minimal 6 karakter">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control rounded-3">
                </div>
                <button type="submit" class="btn btn-brand w-100">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    {{-- Kolom Kanan: Daftar Lapak Barang Saya --}}
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0">Lapak Barang Saya</h4>
                <p class="text-muted small mb-0">Kelola harga, stok, atau aktifkan kembali barang yang sudah terjual.</p>
            </div>
            <a href="{{ route('products.create') }}" class="btn btn-brand btn-sm px-3">
                <i class="bi bi-plus-lg me-1"></i>Tambah Barang
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myProducts as $prod)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $prod->image ? asset('storage/' . $prod->image) : 'https://placehold.co/100x80/e2e8f0/475569?text=Item' }}"
                                             class="rounded-3" style="width:54px;height:44px;object-fit:cover;">
                                        <div>
                                            <a href="{{ route('products.show', $prod) }}" class="fw-bold text-dark text-decoration-none d-block">
                                                {{ $prod->title }}
                                            </a>
                                            <span class="badge bg-light text-muted border">{{ $prod->category->name }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-semibold text-success">Rp {{ number_format($prod->price, 0, ',', '.') }}</td>
                                <td>{{ $prod->stock }}</td>
                                <td>
                                    @if($prod->status === 'sold')
                                        <span class="badge bg-danger rounded-pill">SOLD</span>
                                    @elseif($prod->status === 'archived')
                                        <span class="badge bg-secondary rounded-pill">ARSIP</span>
                                    @else
                                        <span class="badge bg-success rounded-pill">TERSEDIA</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('products.edit', $prod) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                            <i class="bi bi-pencil-square me-1"></i>Edit
                                        </a>
                                        <form action="{{ route('products.destroy', $prod) }}" method="POST" onsubmit="return confirm('Yakin hapus produk ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm rounded-pill">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    Kamu belum memajang barang apapun. Klik <strong>+ Tambah Barang</strong> untuk mulai berjualan!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection