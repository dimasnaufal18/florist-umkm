
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi | Florist UMKM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f5f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 12px;
            font-family: Arial, sans-serif;
        }

        .auth-card {
            width: 100%;
            max-width: 460px;
            background: #fff;
            border: 1px solid #e7e7e7;
            border-radius: 12px;
            padding: 32px;
        }

        .brand {
            color: #696cff;
            font-weight: 700;
        }

        .form-control {
            padding: 11px 14px;
        }

        .btn-primary {
            background: #696cff;
            border-color: #696cff;
            padding: 11px;
        }

        .btn-primary:hover {
            background: #5f61e6;
            border-color: #5f61e6;
        }
    </style>
</head>
<body>

<div class="auth-card">
    <div class="text-center mb-4">
        <h3 class="brand mb-2">Florist UMKM</h3>
        <h5 class="fw-semibold">Buat Akun Baru</h5>
        <p class="text-muted small">Daftar untuk mulai melakukan pemesanan</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input
                type="text"
                name="name"
                id="name"
                class="form-control"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap"
                required
            >
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
                type="email"
                name="email"
                id="email"
                class="form-control"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                required
            >
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Nomor Telepon</label>
            <input
                type="tel"
                name="phone"
                id="phone"
                class="form-control"
                value="{{ old('phone') }}"
                placeholder="08xxxxxxxxxx"
                required
            >
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input
                type="password"
                name="password"
                id="password"
                class="form-control"
                placeholder="Minimal 8 karakter"
                required
            >
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                class="form-control"
                placeholder="Ulangi password"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Daftar Sekarang
        </button>
    </form>

    <p class="text-center text-muted small mt-4 mb-0">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-decoration-none">Login di sini</a>
    </p>
</div>

</body>
</html>
