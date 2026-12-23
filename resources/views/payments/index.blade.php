<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pembayaran | Florist UMKM</title>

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

        .payment-reference {
            font-size: 12px;
            color: #8592a3;
        }

        .table th {
            white-space: nowrap;
            font-size: 13px;
            color: #697a8d;
        }

        .table td {
            vertical-align: middle;
        }

        .payment-amount {
            font-weight: 600;
            white-space: nowrap;
            color: #333;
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
        <h4 class="fw-bold mb-1">Manajemen Pembayaran</h4>
        <p class="text-muted mb-0">
            Pantau seluruh transaksi dan verifikasi pembayaran pelanggan.
        </p>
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

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">Riwayat Transaksi</h5>
                <p class="text-muted small mb-0">
                    Menampilkan daftar pembayaran terbaru.
                </p>
            </div>

            <span class="badge bg-primary">
                {{ $payments->total() }} Transaksi
            </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Jenis Pembayaran</th>
                        <th>Nominal</th>
                        <th>Metode</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Verifikator</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>
                                {{ $payments->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $payment->order->order_number ?? '-' }}
                                </div>

                                <div class="payment-reference">
                                    {{ $payment->reference_number ?? 'Tanpa referensi' }}
                                </div>
                            </td>

                            <td>
                                {{ $payment->order->customer->user->name ?? '-' }}
                            </td>

                            <td>
                                @php
                                    $typeLabel = match ($payment->payment_type) {
                                        'DP' => 'Uang Muka (DP)',
                                        'PELUNASAN' => 'Pelunasan',
                                        'FULL' => 'Pembayaran Penuh',
                                        default => $payment->payment_type,
                                    };
                                @endphp

                                {{ $typeLabel }}
                            </td>

                            <td class="payment-amount">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ str_replace('_', ' ', $payment->payment_method ?? '-') }}
                            </td>

                            <td class="text-nowrap">
                                {{ $payment->payment_date
                                    ? $payment->payment_date->format('d-m-Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                @php
                                    $statusClass = match ($payment->payment_status) {
                                        'PENDING' => 'bg-warning text-dark',
                                        'VERIFIED' => 'bg-success',
                                        'REJECTED' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };

                                    $statusLabel = match ($payment->payment_status) {
                                        'PENDING' => 'Menunggu',
                                        'VERIFIED' => 'Terverifikasi',
                                        'REJECTED' => 'Ditolak',
                                        default => $payment->payment_status,
                                    };
                                @endphp

                                <span class="badge {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td>
                                {{ $payment->verifier->name ?? '-' }}
                            </td>

                            <td>
                                <div class="d-flex justify-content-end">
                                    @if ($payment->order)
                                        <a
                                            href="{{ route('orders.show', $payment->order) }}"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            Detail
                                        </a>
                                    @else
                                        <span class="text-muted small">
                                            Tidak tersedia
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <h6 class="fw-semibold">Belum ada transaksi pembayaran</h6>
                                <p class="mb-0">
                                    Transaksi pembayaran yang dicatat akan muncul di halaman ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $payments->links() }}
        </div>

    </div>

    <div class="mt-3">
        <a href="{{ route('dashboard') }}" class="text-decoration-none">
            Kembali ke Dashboard
        </a>
    </div>

</main>

</body>
</html>