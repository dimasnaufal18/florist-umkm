
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Florist UMKM</title>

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

        .welcome-card {
            background: #fff;
            border: 1px solid #e7e7e7;
            border-radius: 12px;
            padding: 28px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e7e7e7;
            border-radius: 12px;
            padding: 22px;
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
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('dashboard') }}">
            Florist UMKM
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="small text-muted">
                {{ auth()->user()->name }}
            </span>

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

    <div class="welcome-card mb-4">
        <h4 class="fw-bold mb-2">
            Selamat Datang, {{ auth()->user()->name }}!
        </h4>

        <p class="text-muted mb-3">
            Selamat bekerja. Berikut ringkasan pengelolaan Florist UMKM.
        </p>

        <span class="badge bg-primary">ADMIN</span>
    </div>

    <h5 class="fw-bold mb-3">Ringkasan Operasional</h5>

    <div class="row g-3">

        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-label">Total Pesanan</div>
                <div class="stat-value">0</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-label">Pesanan Pending</div>
                <div class="stat-value">0</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-label">Total Produk</div>
                <div class="stat-value">0</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-label">Total Pelanggan</div>
                <div class="stat-value">0</div>
            </div>
        </div>

    </div>

    <div class="welcome-card mt-4">
        <h5 class="fw-bold mb-3">Menu Administrasi</h5>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <h6 class="fw-bold">Data Master</h6>
                    <p class="text-muted small mb-3">
                        Kelola kategori dan katalog produk florist.
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('categories.index') }}"
                           class="btn btn-outline-primary btn-sm">
                            Kelola Kategori
                        </a>

                        <a href="{{ route('products.index') }}"
                           class="btn btn-primary btn-sm">
                            Kelola Produk
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
    <div class="border rounded p-3 h-100">
        <h6 class="fw-bold">Manajemen Pesanan</h6>
        <p class="text-muted small mb-3">
            Kelola pesanan pelanggan dan pantau seluruh transaksi pembayaran.
        </p>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('orders.index') }}"
               class="btn btn-outline-primary btn-sm">
                Kelola Pesanan
            </a>

            <a href="{{ route('payments.index') }}"
               class="btn btn-primary btn-sm">
                Kelola Pembayaran
            </a>
        </div>
    </div>
</div>

            <div class="col-md-4">
                <div class="border rounded p-3">
                    <h6 class="fw-bold">Laporan</h6>
                    <p class="text-muted small mb-0">
                        Pantau penjualan, pembayaran, dan piutang pelanggan.
                    </p>
                </div>
            </div>
        </div>
    </div>

</main>

</body>
</html>
