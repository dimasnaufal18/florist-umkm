<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk | Florist UMKM</title>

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
            padding: 24px;
        }

        .product-image,
        .empty-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
        }

        .empty-image {
            background: #f0f0f5;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #8592a3;
            font-size: 10px;
        }

        .product-name {
            font-weight: 600;
            color: #333;
        }

        .product-sku {
            font-size: 12px;
            color: #8592a3;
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

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Produk</h4>
            <p class="text-muted mb-0">
                Kelola katalog produk florist.
            </p>
        </div>

        <a href="{{ route('products.create') }}" class="btn btn-primary">
            Tambah Produk
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="content-card">

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Gambar</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                {{ $products->firstItem() + $loop->index }}
                            </td>

                            <td>
                                @if ($product->image)
                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="product-image"
                                    >
                                @else
                                    <div class="empty-image">
                                        No Image
                                    </div>
                                @endif
                            </td>

                            <td>
                                <div class="product-name">
                                    {{ $product->name }}
                                </div>
                                <div class="product-sku">
                                    SKU: {{ $product->sku }}
                                </div>
                            </td>

                            <td>
                                {{ $product->category->name ?? '-' }}
                            </td>

                            <td class="text-nowrap">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ number_format($product->stock, 0, ',', '.') }}
                            </td>

                            <td>
                                @if ($product->is_available)
                                    <span class="badge bg-success">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Tidak Tersedia
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex justify-content-end gap-2">

                                    <a
                                        href="{{ route('products.show', $product) }}"
                                        class="btn btn-sm btn-outline-secondary"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('products.edit', $product) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('products.destroy', $product) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                Belum ada produk yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $products->links() }}
        </div>

    </div>

    <div class="mt-3 d-flex gap-3">
        <a href="{{ route('dashboard') }}" class="text-decoration-none">
            Kembali ke Dashboard
        </a>

        <a href="{{ route('categories.index') }}" class="text-decoration-none">
            Kelola Kategori
        </a>
    </div>

</main>

</body>
</html>