<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TitipinAja — Marketplace & Nego Langsung')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: #0d9488;
            --brand-dark: #0f766e;
            --surface: #f1f5f9;
            --ink: #0f172a;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--surface);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-glass {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        }
        .brand-logo {
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #0d9488, #0284c7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-brand {
            background-color: var(--brand);
            border-color: var(--brand);
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.2s ease;
        }
        .btn-brand:hover {
            background-color: var(--brand-dark);
            border-color: var(--brand-dark);
            color: #fff;
            transform: translateY(-1px);
        }
        .product-card {
            border: 1px solid rgba(15, 23, 42, 0.06);
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
            background: #fff;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.09);
        }
        .product-thumb {
            aspect-ratio: 4 / 3;
            object-fit: cover;
            width: 100%;
            background-color: #e2e8f0;
        }
        .sold-overlay {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.58);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sold-stamp {
            border: 3px solid #ef4444;
            background: rgba(220, 38, 38, 0.92);
            color: #fff;
            font-weight: 800;
            letter-spacing: 2px;
            padding: 0.35rem 1.1rem;
            border-radius: 8px;
            transform: rotate(-8deg);
            font-size: 1rem;
        }
        .hero-banner {
            background: linear-gradient(135deg, #0f172a 0%, #134e4a 60%, #0d9488 100%);
            border-radius: 22px;
            color: #fff;
        }
        .cat-pill {
            border-radius: 999px;
            padding: 0.45rem 1.05rem;
            font-weight: 600;
            font-size: 0.875rem;
            white-space: nowrap;
            transition: all 0.2s;
        }
        .avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0d9488, #0ea5e9);
            color: #fff;
            font-weight: 700;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        main { flex: 1; }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-glass sticky-top py-2">
        <div class="container">
            <a class="navbar-brand fs-4 brand-logo d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-bag-heart-fill" style="-webkit-text-fill-color: #0d9488;"></i>
                TitipinAja
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse gap-3" id="mainNav">
                <form action="{{ route('home') }}" method="GET" class="d-flex flex-grow-1 my-2 my-lg-0 mx-lg-3">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control bg-light border-start-0 rounded-end-pill" placeholder="Cari barang, gadget, atau jasa titip...">
                    </div>
                </form>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-sm fw-bold rounded-pill px-3">
                                <i class="bi bi-shield-check me-1"></i>Panel Admin
                            </a>
                        @else
                            <a href="{{ route('products.create') }}" class="btn btn-brand btn-sm px-3">
                                <i class="bi bi-plus-lg me-1"></i>Jual Barang
                            </a>
                            <a href="{{ route('chat.index') }}" class="btn btn-light btn-sm rounded-pill px-3 position-relative border">
                                <i class="bi bi-chat-dots-fill text-primary"></i> Chat
                                <span id="chatUnreadBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">0</span>
                            </a>
                            <a href="{{ route('transactions.index') }}" class="btn btn-light btn-sm rounded-pill px-3 border">
                                <i class="bi bi-receipt text-success"></i> Transaksi
                            </a>
                        @endif

                        <div class="dropdown ms-1">
                            <button class="btn btn-light btn-sm rounded-pill d-flex align-items-center gap-2 border pe-3" data-bs-toggle="dropdown">
                                <span class="avatar-circle" style="width:26px;height:26px;font-size:0.75rem;">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="fw-semibold">{{ Str::words(auth()->user()->name, 1, '') }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2">
                                    <li class="px-3 py-2 border-bottom">
                                        <div class="fw-bold small">{{ auth()->user()->name }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()->email }}</div>
                                    </li>
                                    @if(auth()->user()->role === 'user')
                                        <li>
                                            <a href="{{ route('profile.index') }}" class="dropdown-item py-2">
                                                <i class="bi bi-shop me-2 text-primary"></i>Profil & Lapak Saya
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('wishlist.index') }}" class="dropdown-item py-2">
                                                <i class="bi bi-heart-fill me-2 text-danger"></i>Barang Favorit
                                            </a>
                                        </li>
                                    @endif
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger py-2">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-brand btn-sm rounded-pill px-3">Daftar Gratis</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 auto-dismiss" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm border-0 auto-dismiss" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Toast Notifikasi Chat Masuk --}}
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
        <div id="chatToast" class="toast border-0 shadow-lg rounded-4" role="alert">
            <div class="toast-header bg-dark text-white rounded-top-4">
                <i class="bi bi-chat-dots-fill text-info me-2"></i>
                <strong class="me-auto" id="chatToastSender">Pesan Baru</strong>
                <small>Baru saja</small>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body bg-white rounded-bottom-4">
                <p class="mb-2 small text-dark" id="chatToastBody"></p>
                <a href="#" id="chatToastLink" class="btn btn-brand btn-sm w-100">Buka Chat Sekarang</a>
            </div>
        </div>
    </div>

    <footer class="bg-white border-top py-4 mt-5">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-muted">
            <div>
                <strong class="text-dark">TitipinAja</strong> — Platform Jual Beli & Nego Langsung Antar Pengguna
            </div>
            <div class="d-flex align-items-center flex-wrap gap-3">
                <a href="{{ route('guide') }}" class="text-decoration-none fw-semibold text-primary">
                    <i class="bi bi-info-circle me-1"></i>Panduan Transaksi Aman
                </a>
                <span>Transaksi Langsung Penjual & Pembeli • Dipantau Admin</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(() => {
            document.querySelectorAll('.auto-dismiss').forEach(el => {
                bootstrap.Alert.getOrCreateInstance(el).close();
            });
        }, 4000);

        @auth
        @if(auth()->user()->role === 'user')
        async function checkUnreadChat() {
            try {
                const res = await fetch("{{ route('chat.unreadCount') }}");
                if (!res.ok) return;
                const data = await res.json();
                const badge = document.getElementById('chatUnreadBadge');

                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.classList.remove('d-none');

                    if (data.latest) {
                        const lastNotified = localStorage.getItem('lastNotifiedMsgId');
                        const isCurrentlyInThatChat = window.location.href === data.latest.url;
                        if (String(data.latest.id) !== lastNotified && !isCurrentlyInThatChat) {
                            localStorage.setItem('lastNotifiedMsgId', data.latest.id);
                            document.getElementById('chatToastSender').textContent = data.latest.sender_name;
                            document.getElementById('chatToastBody').textContent = data.latest.body;
                            document.getElementById('chatToastLink').href = data.latest.url;
                            bootstrap.Toast.getOrCreateInstance(document.getElementById('chatToast')).show();
                        }
                    }
                } else {
                    badge.classList.add('d-none');
                }
            } catch (e) {}
        }
        checkUnreadChat();
        setInterval(checkUnreadChat, 4000);
        @endif
        @endauth
    </script>
    @stack('scripts')
</body>
</html>