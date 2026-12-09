
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan | Florist UMKM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f9;
            color: #444;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #fff;
            border-bottom: 1px solid #e7e7e7;
        }

        .brand {
            color: #696cff;
            font-weight: 700;
        }

        .content-card, .stat-card {
            background: #fff;
            border: 1px solid #e7e7e7;
            border-radius: 12px;
            padding: 24px;
        }

        .stat-card {
            height: 100%;
        }

        .stat-label {
            color: #8592a3;
            font-size: 14px;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 700;
            margin-top: 8px;
        }

        .menu-link {
            display: block;
            color: #444;
            text-decoration: none;
            border: 1px solid #e7e7e7;
            border-radius: 10px;
            padding: 18px;
            height: 100%;
        }

        .menu-link:hover {
            border-color: #696cff;
            color: #696cff;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand brand" href="{{ route('dashboard') }}">
            Florist UMKM
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="small text-muted">{{ auth()->user()->name }}</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger btn-sm" type="submit">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<main class="container py-4">

    <div class="content-card mb-4">
        <h4 class="fw-bold mb-2">
            Halo, {{ auth()->user()->name }}!
        </h4>

        <p class="text-muted mb-3">
            Temukan rangkaian bunga dan hadiah spesial untuk orang tersayang.
        </p>

        <span class="badge bg-info text-dark">CUSTOMER</span>
    </div>

    <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>

    <div class="row g-3 mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="stat-card">
                <div class="stat-label">Total Pesanan</div>
                <div class="stat-value">0</div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="stat-card">
                <div class="stat-label">Menunggu Pembayaran</div>
                <div class="stat-value">0</div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="stat-card">
                <div class="stat-label">Pesanan Selesai</div>
                <div class="stat-value">0</div>
            </div>
        </div>
    </div>

    <div class="content-card">
        <h5 class="fw-bold mb-3">Menu Pelanggan</h5>

        <div class="row g-3">

            <div class="col-md-4">
                <a href="#" class="menu-link">
                    <h6 class="fw-bold">Katalog Produk</h6>
                    <p class="text-muted small mb-0">
                        Jelajahi koleksi buket bunga dan paket hadiah yang tersedia.
                    </p>
                </a>
            </div>

            <div class="col-md-4">
                <a href="#" class="menu-link">
                    <h6 class="fw-bold">Keranjang Belanja</h6>
                    <p class="text-muted small mb-0">
                        Periksa produk pilihan sebelum melanjutkan checkout.
                    </p>
                </a>
            </div>

            <div class="col-md-4">
                <a href="#" class="menu-link">
                    <h6 class="fw-bold">Riwayat Pesanan</h6>
                    <p class="text-muted small mb-0">
                        Pantau status pesanan dan riwayat pembayaran.
                    </p>
                </a>
            </div>

        </div>
    </div>

</main>

</body>
</html>
