<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Zona Pengiriman | Florist UMKM</title>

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

        .detail-label {
            color: #8592a3;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .detail-value {
            font-weight: 600;
            color: #444;
            margin-bottom: 20px;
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

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Zona Pengiriman</h4>
            <p class="text-muted mb-0">Informasi lengkap zona pengiriman.</p>
        </div>

        <a
            href="{{ route('delivery-zones.edit', $deliveryZone) }}"
            class="btn btn-primary"
        >
            Edit Zona
        </a>
    </div>

    <div class="content-card">

        <div class="row">
            <div class="col-md-6">
                <div class="detail-label">Nama Zona</div>
                <div class="detail-value">{{ $deliveryZone->name }}</div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Status</div>
                <div class="detail-value">
                    @if ($deliveryZone->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Tidak Aktif</span>
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Biaya Pengiriman</div>
                <div class="detail-value">
                    Rp {{ number_format($deliveryZone->shipping_fee, 0, ',', '.') }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Estimasi Pengiriman</div>
                <div class="detail-value">
                    @if ($deliveryZone->estimated_minutes)
                        {{ $deliveryZone->estimated_minutes }} menit
                    @else
                        Belum ditentukan
                    @endif
                </div>
            </div>

            <div class="col-12">
                <div class="detail-label">Deskripsi Wilayah</div>
                <div class="detail-value">
                    {{ $deliveryZone->description ?: 'Tidak ada deskripsi.' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Dibuat Pada</div>
                <div class="detail-value">
                    {{ $deliveryZone->created_at?->format('d M Y, H:i') ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Terakhir Diperbarui</div>
                <div class="detail-value">
                    {{ $deliveryZone->updated_at?->format('d M Y, H:i') ?? '-' }}
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a
                href="{{ route('delivery-zones.index') }}"
                class="btn btn-outline-secondary"
            >
                Kembali
            </a>

            <a
                href="{{ route('delivery-zones.edit', $deliveryZone) }}"
                class="btn btn-primary"
            >
                Edit Zona
            </a>
        </div>

    </div>

</main>

</body>
</html>