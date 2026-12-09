
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Florist UMKM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f5f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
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
        <h5 class="fw-semibold">Selamat Datang</h5>
        <p class="text-muted small">Silakan masuk ke akun Anda</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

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
                autofocus
            >
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input
                type="password"
                name="password"
                id="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Login
        </button>
    </form>

    <p class="text-center text-muted small mt-4 mb-0">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-decoration-none">Daftar sekarang</a>
    </p>
</div>

</body>
</html>
