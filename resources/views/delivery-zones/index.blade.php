<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zona Pengiriman | Florist UMKM</title>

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

        .zone-name {
            font-weight: 600;
            color: #333;
        }

        .zone-description {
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
            <h4 class="fw-bold mb-1">Zona Pengiriman</h4>
            <p class="text-muted mb-0">
                Kelola wilayah dan biaya pengiriman florist.
            </p>
        </div>

        <a href="{{ route('delivery-zones.create') }}" class="btn btn-primary">
            Tambah Zona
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
                        <th>Nama Zona</th>
                        <th>Biaya Pengiriman</th>
                        <th>Estimasi</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($deliveryZones as $deliveryZone)
                        <tr>
                            <td>
                                {{ $deliveryZones->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="zone-name">
                                    {{ $deliveryZone->name }}
                                </div>

                                <div class="zone-description">
                                    {{ $deliveryZone->description ?: 'Tidak ada deskripsi' }}
                                </div>
                            </td>

                            <td class="text-nowrap">
                                Rp {{ number_format($deliveryZone->shipping_fee, 0, ',', '.') }}
                            </td>

                            <td>
                                @if ($deliveryZone->estimated_minutes)
                                    {{ $deliveryZone->estimated_minutes }} menit
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if ($deliveryZone->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex justify-content-end gap-2">

                                    <a
                                        href="{{ route('delivery-zones.show', $deliveryZone) }}"
                                        class="btn btn-sm btn-outline-secondary"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('delivery-zones.edit', $deliveryZone) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('delivery-zones.destroy', $deliveryZone) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus zona pengiriman ini?')"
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
                            <td colspan="6" class="text-center py-5 text-muted">
                                Belum ada zona pengiriman yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $deliveryZones->links() }}
        </div>

    </div>

    <div class="mt-3 d-flex gap-3">
        <a href="{{ route('dashboard') }}" class="text-decoration-none">
            Kembali ke Dashboard
        </a>

        <a href="{{ route('products.index') }}" class="text-decoration-none">
            Kelola Produk
        </a>
    </div>

</main>

</body>
</html>