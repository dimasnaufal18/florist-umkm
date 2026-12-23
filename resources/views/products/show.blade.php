<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk | Florist UMKM</title>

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

        .content-card {
            background: #fff;
            border: 1px solid #e7e7e7;
            border-radius: 12px;
            padding: 28px;
        }

        .product-image {
            width: 100%;
            max-width: 350px;
            height: 350px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e7e7e7;
        }

        .detail-label {
            color: #888;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .detail-value {
            font-weight: 600;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('dashboard') }}">
            Florist UMKM
        </a>
    </div>
</nav>

<main class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Produk</h4>
            <p class="text-muted mb-0">Informasi lengkap produk katalog florist.</p>
        </div>

        <a href="{{ route('products.index') }}" class="btn btn-light border">
            Kembali
        </a>
    </div>

    <div class="content-card">
        <div class="row g-4">

            <div class="col-md-5 text-center">
                @if ($product->image)
                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        class="product-image"
                    >
                @else
                    <div class="product-image d-flex align-items-center justify-content-center mx-auto bg-light text-muted">
                        Tidak ada gambar
                    </div>
                @endif
            </div>

            <div class="col-md-7">

                <div class="mb-3">
                    <span class="badge bg-light text-dark border">
                        {{ $product->category->name }}
                    </span>

                    @if ($product->is_available)
                        <span class="badge bg-success">Tersedia</span>
                    @else
                        <span class="badge bg-secondary">Tidak Tersedia</span>
                    @endif
                </div>

                <h3 class="fw-bold mb-2">{{ $product->name }}</h3>

                <h4 class="text-primary fw-bold mb-4">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </h4>

                <div class="row">
                    <div class="col-sm-6">
                        <p class="detail-label">SKU Produk</p>
                        <p class="detail-value">{{ $product->sku }}</p>
                    </div>

                    <div class="col-sm-6">
                        <p class="detail-label">Stok Produk</p>
                        <p class="detail-value">{{ number_format($product->stock) }}</p>
                    </div>
                </div>

                <div>
                    <p class="detail-label">Deskripsi Produk</p>
                    <div class="mb-4">
                        @if ($product->description)
                            {{ $product->description }}
                        @else
                            <span class="text-muted">Tidak ada deskripsi produk.</span>
                        @endif
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-sm-6">
                        <p class="detail-label">Dibuat Pada</p>
                        <p class="detail-value">
                            {{ $product->created_at->format('d-m-Y H:i') }}
                        </p>
                    </div>

                    <div class="col-sm-6">
                        <p class="detail-label">Terakhir Diperbarui</p>
                        <p class="detail-value">
                            {{ $product->updated_at->format('d-m-Y H:i') }}
                        </p>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">
                        Edit Produk
                    </a>

                    <a href="{{ route('products.index') }}" class="btn btn-light border">
                        Kembali ke Daftar
                    </a>
                </div>

            </div>
        </div>
    </div>

</main>

</body>
</html>