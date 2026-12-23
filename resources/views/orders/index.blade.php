<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pesanan | Florist UMKM</title>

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

        .order-number {
            font-weight: 600;
            color: #333;
        }

        .order-customer {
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
            <h4 class="fw-bold mb-1">Manajemen Pesanan</h4>
            <p class="text-muted mb-0">
                Kelola transaksi dan proses pesanan pelanggan.
            </p>
        </div>

        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            Buat Pesanan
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

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Pengiriman</th>
                        <th>Zona</th>
                        <th>Total</th>
                        <th>Status Pesanan</th>
                        <th>Status Pembayaran</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>
                                {{ $orders->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="order-number">
                                    {{ $order->order_number }}
                                </div>
                                <div class="order-customer">
                                    {{ $order->created_at->format('d-m-Y H:i') }}
                                </div>
                            </td>

                            <td>
                                {{ $order->customer->user->name ?? '-' }}
                            </td>

                            <td class="text-nowrap">
                                {{ $order->delivery_date->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ $order->deliveryZone->name ?? '-' }}
                            </td>

                            <td class="text-nowrap fw-semibold">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>

                            <td>
                                @php
                                    $statusClass = match ($order->order_status) {
                                        'PENDING' => 'bg-warning text-dark',
                                        'CONFIRMED' => 'bg-info text-dark',
                                        'PROCESSING' => 'bg-primary',
                                        'READY' => 'bg-info text-dark',
                                        'ON_DELIVERY' => 'bg-primary',
                                        'DELIVERED' => 'bg-success',
                                        'CANCELLED' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };

                                    $statusLabel = match ($order->order_status) {
                                        'PENDING' => 'Menunggu',
                                        'CONFIRMED' => 'Dikonfirmasi',
                                        'PROCESSING' => 'Diproses',
                                        'READY' => 'Siap',
                                        'ON_DELIVERY' => 'Dikirim',
                                        'DELIVERED' => 'Selesai',
                                        'CANCELLED' => 'Dibatalkan',
                                        default => $order->order_status,
                                    };
                                @endphp

                                <span class="badge {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td>
                                @php
                                    $paymentClass = match ($order->payment_status) {
                                        'PAID' => 'bg-success',
                                        'PARTIAL' => 'bg-warning text-dark',
                                        'UNPAID' => 'bg-secondary',
                                        'REFUNDED' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };

                                    $paymentLabel = match ($order->payment_status) {
                                        'PAID' => 'Lunas',
                                        'PARTIAL' => 'Sebagian',
                                        'UNPAID' => 'Belum Bayar',
                                        'REFUNDED' => 'Dikembalikan',
                                        default => $order->payment_status,
                                    };
                                @endphp

                                <span class="badge {{ $paymentClass }}">
                                    {{ $paymentLabel }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex justify-content-end">
                                    <a
                                        href="{{ route('orders.show', $order) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <h6 class="fw-semibold">Belum ada pesanan</h6>
                                <p class="mb-3">
                                    Pesanan pelanggan akan muncul di halaman ini.
                                </p>
                                <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
                                    Buat Pesanan Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $orders->links() }}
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