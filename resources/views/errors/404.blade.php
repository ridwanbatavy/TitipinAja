<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak | TitipinAja</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100" style="font-family: 'Plus Jakarta Sans', sans-serif;">
    <div class="container text-center py-5">
        <div class="bg-white rounded-4 shadow-sm p-5 mx-auto" style="max-width: 500px;">
            <div class="text-danger mb-3"><i class="bi bi-shield-lock-fill" style="font-size: 4rem;"></i></div>
            <h1 class="fw-bolder display-5 mb-1">403</h1>
            <h5 class="fw-bold mb-2">Akses Halaman Ditolak</h5>
            <p class="text-muted small mb-4">Maaf, akun Anda tidak memiliki izin untuk membuka halaman atau melakukan tindakan ini.</p>
            <a href="{{ url('/') }}" class="btn text-white fw-semibold px-4 rounded-pill" style="background:#0d9488;">Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>