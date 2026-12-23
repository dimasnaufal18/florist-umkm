<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Zona Pengiriman | Florist UMKM</title>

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

        .form-label {
            font-weight: 600;
            color: #444;
        }

        .form-text {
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

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Zona Pengiriman</h4>
        <p class="text-muted mb-0">
            Perbarui informasi zona {{ $deliveryZone->name }}.
        </p>
    </div>

    <div class="content-card">

        <form
            action="{{ route('delivery-zones.update', $deliveryZone) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">
                    Nama Zona Pengiriman
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $deliveryZone->name) }}"
                    maxlength="100"
                    required
                >

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">
                    Deskripsi Wilayah
                </label>

                <textarea
                    name="description"
                    id="description"
                    rows="3"
                    class="form-control @error('description') is-invalid @enderror"
                >{{ old('description', $deliveryZone->description) }}</textarea>

                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="shipping_fee" class="form-label">
                        Biaya Pengiriman (Rp)
                    </label>

                    <input
                        type="number"
                        name="shipping_fee"
                        id="shipping_fee"
                        class="form-control @error('shipping_fee') is-invalid @enderror"
                        value="{{ old('shipping_fee', $deliveryZone->shipping_fee) }}"
                        min="0"
                        step="1"
                        required
                    >

                    @error('shipping_fee')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="estimated_minutes" class="form-label">
                        Estimasi Pengiriman (Menit)
                    </label>

                    <input
                        type="number"
                        name="estimated_minutes"
                        id="estimated_minutes"
                        class="form-control @error('estimated_minutes') is-invalid @enderror"
                        value="{{ old('estimated_minutes', $deliveryZone->estimated_minutes) }}"
                        min="1"
                        max="65535"
                        step="1"
                    >

                    <div class="form-text">
                        Kosongkan jika estimasi belum ditentukan.
                    </div>

                    @error('estimated_minutes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <input type="hidden" name="is_active" value="0">

                <div class="form-check">
                    <input
                        type="checkbox"
                        name="is_active"
                        id="is_active"
                        value="1"
                        class="form-check-input"
                        {{ old('is_active', $deliveryZone->is_active ? '1' : '0') == '1' ? 'checked' : '' }}
                    >

                    <label for="is_active" class="form-check-label">
                        Aktifkan zona pengiriman
                    </label>
                </div>

                @error('is_active')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('delivery-zones.index') }}"
                    class="btn btn-outline-secondary"
                >
                    Batal
                </a>
            </div>

        </form>

    </div>

</main>

</body>
</html>