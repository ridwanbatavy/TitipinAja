@extends('layouts.app')

@section('content')
{{-- Header Banner Admin --}}
<div class="hero-banner p-4 mb-4 shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <span class="badge bg-warning text-dark rounded-pill px-3 py-1 mb-2 fw-bold">
            <i class="bi bi-shield-lock-fill me-1"></i>ESCROW & ADMINISTRATOR CENTER
        </span>
        <h3 class="fw-bolder mb-1">Dashboard Rekber & Monitoring Admin</h3>
        <p class="text-white-50 small mb-0">Verifikasi pembayaran masuk, amankan dana transaksi, kelola pendapatan fee, dan mediasi sengketa.</p>
    </div>
    <div class="text-md-end">
        <div class="small text-white-50">Total Pendapatan Fee Admin</div>
        <div class="fs-2 fw-bolder text-warning">Rp {{ number_format($stats['admin_revenue'], 0, ',', '.') }}</div>
    </div>
</div>

{{-- Kartu Statistik Rekber & Keuangan --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Pendapatan Fee Admin</div>
                    <div class="fs-4 fw-bolder text-success">Rp {{ number_format($stats['admin_revenue'], 0, ',', '.') }}</div>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-4 p-3">
                    <i class="bi bi-cash-stack fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Dana Rekber Tertahan</div>
                    <div class="fs-4 fw-bolder text-primary">Rp {{ number_format($stats['escrow_held'], 0, ',', '.') }}</div>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-4 p-3">
                    <i class="bi bi-safe2-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100 {{ $stats['pending_verifications'] > 0 ? 'border border-warning' : '' }}">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Perlu Verifikasi Bayar</div>
                    <div class="fs-3 fw-bolder text-warning">{{ $stats['pending_verifications'] }}</div>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning rounded-4 p-3">
                    <i class="bi bi-patch-check-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100 {{ $stats['reports'] > 0 ? 'border border-danger' : '' }}">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Sengketa / User</div>
                    <div class="fs-3 fw-bolder text-danger">{{ $stats['reports'] }} <span class="fs-6 text-muted">/ {{ $stats['users'] }} user</span></div>
                </div>
                <div class="bg-danger bg-opacity-10 text-danger rounded-4 p-3">
                    <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Grafik Analitik --}}
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Status Transaksi Rekber</h6>
            <div style="max-height: 240px;" class="d-flex justify-content-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart-fill text-success me-2"></i>Sebaran Produk per Kategori</h6>
            <div style="max-height: 240px;">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Navigasi Tab Admin --}}
<ul class="nav nav-pills mb-3 gap-2" role="tablist">
    <li class="nav-item">
        <button class="nav-link active rounded-pill px-4" data-bs-toggle="tab" data-bs-target="#tab-transactions">
            <i class="bi bi-arrow-left-right me-1"></i>Verifikasi & Transaksi
            @if($stats['pending_verifications'] > 0)
                <span class="badge bg-warning text-dark ms-1">{{ $stats['pending_verifications'] }}</span>
            @endif
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link rounded-pill px-4" data-bs-toggle="tab" data-bs-target="#tab-reports">
            <i class="bi bi-flag-fill me-1"></i>Laporan & Mediasi
            @if($stats['reports'] > 0)
                <span class="badge bg-danger ms-1">{{ $stats['reports'] }}</span>
            @endif
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link rounded-pill px-4" data-bs-toggle="tab" data-bs-target="#tab-products">
            <i class="bi bi-grid-fill me-1"></i>Kelola Produk ({{ $products->count() }})
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link rounded-pill px-4" data-bs-toggle="tab" data-bs-target="#tab-users">
            <i class="bi bi-person-lines-fill me-1"></i>Data Pengguna ({{ $users->count() }})
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link rounded-pill px-4" data-bs-toggle="tab" data-bs-target="#tab-categories">
            <i class="bi bi-tags-fill me-1"></i>Kelola Kategori ({{ $categories->count() }})
        </button>
    </li>
</ul>

<div class="tab-content">
    {{-- TAB 1: VERIFIKASI REKBER & SEMUA TRANSAKSI --}}
    <div class="tab-pane fade show active" id="tab-transactions">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="fw-bold">Riwayat & Verifikasi Dana Rekber</span>
                <input type="text" id="trxSearch" class="form-control form-control-sm rounded-pill" style="max-width: 260px;" placeholder="Cari barang, pembeli, penjual...">
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="trxTable">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Barang</th>
                            <th>Pembeli → Penjual</th>
                            <th>Rincian Dana & Fee</th>
                            <th>Status Rekber</th>
                            <th>Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                            <tr>
                                <td class="fw-bold">#{{ $trx->id }}</td>
                                <td class="fw-semibold">{{ $trx->product->title }}</td>
                                <td class="small">
                                    <div>{{ $trx->buyer->name }} → {{ $trx->seller->name }}</div>
                                    <div class="text-muted">{{ $trx->payment_method }}</div>
                                </td>
                                <td class="small">
                                    <div>Harga: <strong>Rp {{ number_format($trx->agreed_price, 0, ',', '.') }}</strong></div>
                                    <div class="text-primary">Fee Admin: <strong>+ Rp {{ number_format($trx->admin_fee, 0, ',', '.') }}</strong></div>
                                    <div class="text-success fw-bold">Total: Rp {{ number_format($trx->total_payable, 0, ',', '.') }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $trx->status === 'verifying' ? 'warning text-dark' : ($trx->status === 'completed' ? 'success' : ($trx->status === 'disputed' ? 'danger' : 'secondary')) }} rounded-pill text-uppercase">
                                        {{ $trx->status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @if($trx->payment_proof)
                                            <a href="{{ asset('storage/' . $trx->payment_proof) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill">
                                                <i class="bi bi-image me-1"></i>Bukti
                                            </a>
                                        @endif

                                        @if($trx->status === 'verifying')
                                            <form action="{{ route('admin.transactions.verify', $trx) }}" method="POST">
                                                @csrf
                                                <button class="btn btn-success btn-sm rounded-pill fw-semibold">
                                                    <i class="bi bi-check2-circle me-1"></i>Verifikasi Dana
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('admin.transactions.chat', $trx) }}" class="btn btn-outline-dark btn-sm rounded-pill">
                                            <i class="bi bi-chat-text me-1"></i>Chat
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TAB 2: LAPORAN & MEDIASI CHAT --}}
    <div class="tab-pane fade" id="tab-reports">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white fw-bold py-3">Daftar Laporan Sengketa (Dana Dibekukan Admin)</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Transaksi & Barang</th>
                            <th>Pihak Terlibat</th>
                            <th>Pelapor & Alasan</th>
                            <th>Status</th>
                            <th>Tindakan Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $rep)
                            <tr>
                                <td>
                                    <div class="fw-bold">#TRX-{{ $rep->transaction_id }}</div>
                                    <div class="small text-primary">{{ $rep->transaction->product->title }}</div>
                                </td>
                                <td class="small">
                                    <div><strong>Pembeli:</strong> {{ $rep->transaction->buyer->name }}</div>
                                    <div><strong>Penjual:</strong> {{ $rep->transaction->seller->name }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border mb-1">Oleh: {{ $rep->reporter->name }}</span>
                                    <div class="small text-danger fw-medium">{{ $rep->reason }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $rep->status === 'open' ? 'danger' : 'success' }} rounded-pill">
                                        {{ $rep->status === 'open' ? 'Perlu Mediasi' : 'Selesai' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('admin.transactions.chat', $rep->transaction) }}" class="btn btn-warning btn-sm fw-bold rounded-pill px-3">
                                            <i class="bi bi-chat-dots-fill me-1"></i>Masuk Room Chat
                                        </a>
                                        @if($rep->status === 'open')
                                            <form action="{{ route('admin.reports.resolve', $rep) }}" method="POST" class="d-flex gap-1">
                                                @csrf
                                                <button name="decision" value="continue" class="btn btn-outline-success btn-sm rounded-pill">Lanjutkan</button>
                                                <button name="decision" value="cancel" class="btn btn-outline-danger btn-sm rounded-pill">Refund Pembeli</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada laporan kendala transaksi saat ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TAB 3: KELOLA PRODUK --}}
    <div class="tab-pane fade" id="tab-products">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Penjual</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $prod)
                            <tr>
                                <td class="fw-semibold">{{ $prod->title }}</td>
                                <td>{{ $prod->category->name }}</td>
                                <td>{{ $prod->seller->name }}</td>
                                <td>Rp {{ number_format($prod->price, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge bg-{{ $prod->status === 'sold' ? 'danger' : 'success' }} rounded-pill text-uppercase">
                                        {{ $prod->status }}
                                    </span>
                                </td>
                                <td>
                                    <form action="{{ route('products.destroy', $prod) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm rounded-pill">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TAB 4: DATA PENGGUNA --}}
    <div class="tab-pane fade" id="tab-users">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>WhatsApp</th>
                            <th>Produk Dijual</th>
                            <th>Beli / Jual</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                            <tr>
                                <td class="fw-bold">{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                <td>{{ $u->phone ?? '-' }}</td>
                                <td>{{ $u->products_count }} barang</td>
                                <td>{{ $u->purchases_count }} beli / {{ $u->sales_count }} jual</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TAB 5: KELOLA KATEGORI --}}
    <div class="tab-pane fade" id="tab-categories">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle text-primary me-1"></i>Tambah Kategori Baru</h6>
                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Kategori</label>
                            <input type="text" name="name" class="form-control rounded-3" placeholder="Contoh: Otomotif / Hobi" required>
                        </div>
                        <button type="submit" class="btn btn-brand w-100">Simpan Kategori</button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Kategori</th>
                                    <th>Slug</th>
                                    <th>Jumlah Produk</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $cat)
                                    <tr>
                                        <td>
                                            <form action="{{ route('admin.categories.update', $cat) }}" method="POST" class="d-flex gap-2">
                                                @csrf @method('PUT')
                                                <input type="text" name="name" value="{{ $cat->name }}" class="form-control form-control-sm" required>
                                                <button class="btn btn-outline-primary btn-sm">Update</button>
                                            </form>
                                        </td>
                                        <td class="small text-muted">{{ $cat->slug }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $cat->products_count }} produk</span></td>
                                        <td>
                                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-outline-danger btn-sm rounded-pill">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Verifying', 'Secured', 'Shipped', 'Completed', 'Disputed', 'Cancelled'],
            datasets: [{
                data: @json($statusCounts),
                backgroundColor: ['#94a3b8', '#f59e0b', '#0ea5e9', '#3b82f6', '#10b981', '#ef4444', '#64748b'],
                borderWidth: 0
            }]
        },
        options: { plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('categoryChart'), {
        type: 'bar',
        data: {
            labels: @json($categoryLabels),
            datasets: [{
                label: 'Jumlah Barang',
                data: @json($categoryCounts),
                backgroundColor: '#0d9488',
                borderRadius: 8
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    document.getElementById('trxSearch').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('#trxTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });
</script>
@endpush