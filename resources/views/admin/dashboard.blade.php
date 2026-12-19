@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-4">Dashboard Monitoring Admin</h3>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-bg-primary">
            <div class="card-body">
                <h6>Total Pengguna</h6>
                <h3>{{ $stats['users'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success">
            <div class="card-body">
                <h6>Total Produk</h6>
                <h3>{{ $stats['products'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-info">
            <div class="card-body">
                <h6>Total Transaksi</h6>
                <h3>{{ $stats['transactions'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-danger">
            <div class="card-body">
                <h6>Laporan Sengketa</h6>
                <h3>{{ $stats['reports'] }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header fw-bold">Pantauan Semua Transaksi</div>
    <div class="card-body">
        <table class="table table-bordered mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Barang</th>
                    <th>Pembeli</th>
                    <th>Penjual</th>
                    <th>Harga Deal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                    <tr>
                        <td>#{{ $trx->id }}</td>
                        <td>{{ $trx->product->title }}</td>
                        <td>{{ $trx->buyer->name }}</td>
                        <td>{{ $trx->seller->name }}</td>
                        <td>Rp {{ number_format($trx->agreed_price, 0, ',', '.') }}</td>
                        <td><span class="badge bg-secondary">{{ $trx->status }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada transaksi berjalan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection