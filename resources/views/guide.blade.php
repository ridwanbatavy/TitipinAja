@extends('layouts.app')

@section('content')
<div class="hero-banner p-4 p-md-5 mb-4 shadow-sm text-center">
    <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-2 fw-bold">PANDUAN PENGGUNA</span>
    <h2 class="fw-bolder mb-2">Cara Aman Jual Beli & Nego di TitipinAja</h2>
    <p class="text-white-50 mb-0 mx-auto" style="max-width: 640px;">
        Ikuti 4 langkah mudah berikut agar transaksi jual beli maupun jasa titip berjalan lancar dan terlindungi mediasi Admin.
    </p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-inline-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px;">
                <i class="bi bi-search-heart fs-4"></i>
            </div>
            <h6 class="fw-bold">1. Cari & Cek Reputasi</h6>
            <p class="text-muted small mb-0">
                Pilih barang atau jasa titip di katalog, simpan ke <strong>Favorit</strong>, dan periksa rating serta ulasan pembeli sebelumnya pada profil penjual.
            </p>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="bg-info bg-opacity-10 text-info rounded-4 d-inline-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px;">
                <i class="bi bi-chat-dots-fill fs-4"></i>
            </div>
            <h6 class="fw-bold">2. Chat & Nego Resmi</h6>
            <p class="text-muted small mb-0">
                Gunakan fitur <strong>Chat & Nego Harga</strong> di dalam aplikasi. Semua riwayat tawaran tercatat otomatis sebagai bukti kesepakatan jika terjadi kendala.
            </p>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="bg-success bg-opacity-10 text-success rounded-4 d-inline-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px;">
                <i class="bi bi-credit-card-2-front-fill fs-4"></i>
            </div>
            <h6 class="fw-bold">3. Checkout & Bukti Bayar</h6>
            <p class="text-muted small mb-0">
                Setelah checkout atau tawaran disetujui, status barang otomatis berubah menjadi <strong>SOLD</strong>. Upload bukti transfer/QRIS/E-Wallet atau pilih COD.
            </p>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="bg-warning bg-opacity-10 text-warning rounded-4 d-inline-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px;">
                <i class="bi bi-shield-check fs-4"></i>
            </div>
            <h6 class="fw-bold">4. Selesai & Mediasi Admin</h6>
            <p class="text-muted small mb-0">
                Klik <strong>Barang Diterima</strong> dan beri ulasan penjual. Jika ada selisih paham, gunakan tombol <strong>Lapor Admin</strong> agar Admin masuk ke room chat untuk mediasi.
            </p>
        </div>
    </div>
</div>

<div class="text-center">
    <a href="{{ route('home') }}" class="btn btn-brand px-4 py-2">Mulai Jelajahi Katalog</a>
</div>
@endsection