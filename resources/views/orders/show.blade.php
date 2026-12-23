<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan | Florist UMKM</title>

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
            height: 100%;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #333;
            margin-bottom: 18px;
        }

        .info-label {
            font-size: 12px;
            color: #8592a3;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 14px;
            color: #333;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .summary-total {
            border-top: 1px solid #e7e7e7;
            padding-top: 15px;
            margin-top: 15px;
            font-size: 17px;
            font-weight: 700;
        }

        .table th {
            font-size: 12px;
            color: #697a8d;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            font-size: 14px;
        }

        .status-form {
            background: #f8f8fc;
            border: 1px solid #e7e7e7;
            border-radius: 10px;
            padding: 18px;
        }

        .muted-value {
            color: #697a8d;
            font-size: 13px;
        }

        @media (max-width: 576px) {
            .content-card {
                padding: 17px;
            }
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

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <a href="{{ route('orders.index') }}" class="text-decoration-none small">
                &larr; Kembali ke Manajemen Pesanan
            </a>

            <h4 class="fw-bold mt-2 mb-1">Detail Pesanan</h4>

            <p class="text-muted mb-0">
                Informasi lengkap transaksi dan proses pesanan.
            </p>
        </div>

        <div class="text-md-end">
            <div class="fw-bold">{{ $order->order_number }}</div>
            <div class="small text-muted">
                Dibuat {{ $order->created_at->format('d-m-Y H:i') }}
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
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
            'PENDING' => 'Menunggu Konfirmasi',
            'CONFIRMED' => 'Dikonfirmasi',
            'PROCESSING' => 'Sedang Diproses',
            'READY' => 'Siap Dikirim',
            'ON_DELIVERY' => 'Dalam Pengiriman',
            'DELIVERED' => 'Selesai',
            'CANCELLED' => 'Dibatalkan',
            default => $order->order_status,
        };

        $paymentClass = match ($order->payment_status) {
            'PAID' => 'bg-success',
            'PARTIAL' => 'bg-warning text-dark',
            'UNPAID' => 'bg-secondary',
            'REFUNDED' => 'bg-danger',
            default => 'bg-secondary',
        };

        $paymentLabel = match ($order->payment_status) {
            'PAID' => 'Lunas',
            'PARTIAL' => 'Pembayaran Sebagian',
            'UNPAID' => 'Belum Dibayar',
            'REFUNDED' => 'Dikembalikan',
            default => $order->payment_status,
        };

        $allowedTransitions = [
            'PENDING' => ['CONFIRMED', 'CANCELLED'],
            'CONFIRMED' => ['PROCESSING', 'CANCELLED'],
            'PROCESSING' => ['READY', 'CANCELLED'],
            'READY' => ['ON_DELIVERY', 'CANCELLED'],
            'ON_DELIVERY' => ['DELIVERED'],
            'DELIVERED' => [],
            'CANCELLED' => [],
        ];

        $nextStatuses = $allowedTransitions[$order->order_status] ?? [];

        $verifiedAmount = $order->payments
            ->where('payment_status', 'VERIFIED')
            ->sum('amount');

        $pendingAmount = $order->payments
            ->where('payment_status', 'PENDING')
            ->sum('amount');

        $remainingAmount = max(
            0,
            $order->total_amount - $verifiedAmount
        );

        $availableAmount = max(
            0,
            $order->total_amount - $verifiedAmount - $pendingAmount
        );

        if ($order->order_status === 'PENDING' &&
            $order->payment_status !== 'UNPAID') {
            $nextStatuses = array_values(array_diff($nextStatuses, ['CANCELLED']));
        }
    @endphp

    <div class="content-card mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="info-label">Status Pesanan</div>
                <span class="badge {{ $statusClass }} px-3 py-2">
                    {{ $statusLabel }}
                </span>
            </div>

            <div>
                <div class="info-label">Status Pembayaran</div>
                <span class="badge {{ $paymentClass }} px-3 py-2">
                    {{ $paymentLabel }}
                </span>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-lg-6">
            <div class="content-card">
                <h6 class="section-title">Informasi Pelanggan</h6>

                <div class="mb-3">
                    <div class="info-label">Nama Akun</div>
                    <div class="info-value">
                        {{ $order->customer->user->name ?? '-' }}
                    </div>
                </div>

                <div class="mb-3">
                    <div class="info-label">Email</div>
                    <div class="info-value">
                        {{ $order->customer->user->email ?? '-' }}
                    </div>
                </div>

                <div>
                    <div class="info-label">Nomor Telepon Akun</div>
                    <div class="info-value">
                        {{ $order->customer->phone ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="content-card">
                <h6 class="section-title">Informasi Penerima</h6>

                <div class="mb-3">
                    <div class="info-label">Nama Penerima</div>
                    <div class="info-value">{{ $order->recipient_name }}</div>
                </div>

                <div class="mb-3">
                    <div class="info-label">Nomor Telepon</div>
                    <div class="info-value">{{ $order->recipient_phone }}</div>
                </div>

                <div>
                    <div class="info-label">Alamat Pengiriman</div>
                    <div class="info-value">{{ $order->delivery_address }}</div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="content-card">
                <h6 class="section-title">Jadwal dan Pengiriman</h6>

                <div class="mb-3">
                    <div class="info-label">Tanggal Pengiriman</div>
                    <div class="info-value">
                        {{ $order->delivery_date->format('d-m-Y') }}
                    </div>
                </div>

                <div class="mb-3">
                    <div class="info-label">Waktu Pengiriman</div>
                    <div class="info-value">
                        {{ $order->delivery_time ? substr((string) $order->delivery_time, 0, 5) : 'Belum ditentukan' }}
                    </div>
                </div>

                <div class="mb-3">
                    <div class="info-label">Zona Pengiriman</div>
                    <div class="info-value">
                        {{ $order->deliveryZone->name ?? '-' }}
                    </div>
                </div>

                <div class="mb-3">
                    <div class="info-label">Kurir</div>
                    <div class="info-value">
                        {{ $order->courier->user->name ?? 'Belum ditugaskan' }}
                    </div>
                </div>

                <div>
                    <div class="info-label">Estimasi Pengiriman</div>
                    <div class="info-value">
                        {{ $order->deliveryZone->estimated_minutes ?? '-' }}
                        {{ $order->deliveryZone ? 'menit' : '' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="content-card">
                <h6 class="section-title">Informasi Tambahan</h6>

                <div class="mb-3">
                    <div class="info-label">Ucapan pada Buket</div>
                    <div class="info-value" style="white-space: pre-line;">
                        {{ $order->greeting_text ?: 'Tidak ada ucapan.' }}
                    </div>
                </div>

                <div class="mb-3">
                    <div class="info-label">Catatan Pesanan</div>
                    <div class="info-value" style="white-space: pre-line;">
                        {{ $order->notes ?: 'Tidak ada catatan.' }}
                    </div>
                </div>

                <div>
                    <div class="info-label">Waktu Pesanan Dikemas</div>
                    <div class="info-value">
                        {{ $order->packed_at ? $order->packed_at->format('d-m-Y H:i') : '-' }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="content-card mb-4">
        <h6 class="section-title">Daftar Produk</h6>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($order->orderItems as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold">
                                    {{ $item->product_name }}
                                </div>
                                @if (!$item->product_catalog_id)
                                    <div class="small text-muted">
                                        Produk katalog sudah tidak tersedia
                                    </div>
                                @endif
                            </td>

                            <td class="text-nowrap">
                                Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                            </td>

                            <td>{{ $item->quantity }}</td>

                            <td class="text-nowrap fw-semibold">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>

                            <td>{{ $item->notes ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada item produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-lg-6">
            <div class="content-card">
                <h6 class="section-title">Riwayat Pembayaran</h6>

                @forelse ($order->payments as $payment)
                    <div class="border rounded-3 p-3 mb-3">
                        <div class="d-flex justify-content-between gap-2">
                            <strong>
                                {{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}
                            </strong>

                            <span class="badge {{
                                $payment->payment_status === 'VERIFIED'
                                    ? 'bg-success'
                                    : ($payment->payment_status === 'PENDING'
                                        ? 'bg-warning text-dark'
                                        : 'bg-danger')
                            }}">
                                {{ $payment->payment_status }}
                            </span>
                        </div>

                        <div class="mt-2 info-value">
                            Rp {{ number_format($payment->amount, 0, ',', '.') }}
                        </div>

                        <div class="muted-value mt-1">
                            Metode: {{ $payment->payment_method ?: '-' }}
                        </div>

                        <div class="muted-value">
                            Tanggal: {{ $payment->payment_date ? $payment->payment_date->format('d-m-Y H:i') : '-' }}
                        </div>

                        <div class="muted-value">
                            Referensi: {{ $payment->reference_number ?: '-' }}
                        </div>

                        @if ($payment->proof_image)
                            <div class="mt-2">
                                <a href="{{ asset('storage/' . $payment->proof_image) }}"
                                   target="_blank"
                                   rel="noopener">
                                    Lihat Bukti Pembayaran
                                </a>
                            </div>
                        @endif

                        @if ($payment->verifier)
                            <div class="muted-value mt-2">
                                Diverifikasi oleh: {{ $payment->verifier->name }}
                            </div>
                        @endif

                        @if ($payment->notes)
                            <div class="small mt-2">
                                {{ $payment->notes }}
                            </div>
                        @endif

                        @if ($payment->payment_status === 'PENDING' && $order->order_status !== 'CANCELLED')
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <form action="{{ route('payments.verify', $payment) }}"
                                      method="POST"
                                      onsubmit="return confirm('Verifikasi pembayaran ini?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">
                                        Verifikasi
                                    </button>
                                </form>

                                <form action="{{ route('payments.reject', $payment) }}"
                                      method="POST"
                                      onsubmit="return confirm('Tolak pembayaran ini?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        Belum ada catatan pembayaran.
                    </div>
                @endforelse

                <hr class="my-4">

                <h6 class="fw-bold mb-3">Catat Pembayaran Baru</h6>

                @if ($order->order_status === 'CANCELLED')
                    <div class="alert alert-danger mb-0">
                        Pesanan dibatalkan. Pembayaran baru tidak dapat dicatat.
                    </div>
                @elseif ($availableAmount <= 0)
                    <div class="alert alert-success mb-0">
                        Tidak ada sisa tagihan yang tersedia untuk pembayaran baru.
                    </div>
                @else
                    <form action="{{ route('payments.store', $order) }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Pembayaran</label>
                            <select name="payment_type" class="form-select" required>
                                <option value="DP">Uang Muka (DP)</option>
                                <option value="PELUNASAN">Pelunasan</option>
                                <option value="FULL">Pembayaran Penuh</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nominal Pembayaran (Rp)</label>
                            <input type="number"
                                   name="amount"
                                   class="form-control"
                                   min="1"
                                   max="{{ $availableAmount }}"
                                   value="{{ old('amount') }}"
                                   required>
                            <div class="form-text">
                                Maksimal Rp {{ number_format($availableAmount, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="">Pilih metode</option>
                                <option value="TRANSFER_BANK">Transfer Bank</option>
                                <option value="CASH">Tunai</option>
                                <option value="E_WALLET">E-Wallet</option>
                                <option value="QRIS">QRIS</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Pembayaran</label>
                            <input type="datetime-local"
                                   name="payment_date"
                                   class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor Referensi</label>
                            <input type="text"
                                   name="reference_number"
                                   class="form-control"
                                   maxlength="100"
                                   placeholder="Nomor transaksi (opsional)">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Bukti Pembayaran</label>
                            <input type="file"
                                   name="proof_image"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png,.webp">
                            <div class="form-text">Format JPG, PNG, atau WEBP. Maksimal 5 MB.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea name="notes"
                                      class="form-control"
                                      rows="2"
                                      maxlength="2000"
                                      placeholder="Catatan tambahan (opsional)"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Simpan Pembayaran
                        </button>

                        <div class="small text-muted mt-2">
                            Pembayaran yang dicatat akan berstatus PENDING sampai diverifikasi ADMIN.
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <div class="col-lg-6">
            <div class="content-card">
                <h6 class="section-title">Ringkasan Pembayaran</h6>

                <div class="summary-row">
                    <span class="text-muted">Subtotal Produk</span>
                    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>

                <div class="summary-row">
                    <span class="text-muted">Biaya Pengiriman</span>
                    <span>Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</span>
                </div>

                <div class="summary-row summary-total">
                    <span>Total Pesanan</span>
                    <span class="text-primary">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>

                <hr class="my-3">

                <div class="summary-row">
                    <span class="text-muted">Pembayaran Terverifikasi</span>
                    <span class="text-success fw-semibold">
                        Rp {{ number_format($verifiedAmount, 0, ',', '.') }}
                    </span>
                </div>

                <div class="summary-row">
                    <span class="text-muted">Menunggu Verifikasi</span>
                    <span class="text-warning fw-semibold">
                        Rp {{ number_format($pendingAmount, 0, ',', '.') }}
                    </span>
                </div>

                <div class="summary-row">
                    <span class="text-muted">Sisa Tagihan</span>
                    <span class="fw-semibold">
                        Rp {{ number_format($remainingAmount, 0, ',', '.') }}
                    </span>
                </div>

                <div class="summary-row summary-total">
                    <span>Status Pelunasan</span>
                    <span class="{{ $remainingAmount <= 0 ? 'text-success' : 'text-danger' }}">
                        {{ $remainingAmount <= 0 ? 'LUNAS' : 'BELUM LUNAS' }}
                    </span>
                </div>

                <div class="mt-3">
                    <div class="info-label">Bukti Pengemasan</div>

                    @if ($order->packing_photo)
                        <a href="{{ asset('storage/' . $order->packing_photo) }}" target="_blank" rel="noopener">
                            Lihat Foto Pengemasan
                        </a>
                    @else
                        <span class="muted-value">Belum tersedia</span>
                    @endif
                </div>

                <div class="mt-3">
                    <div class="info-label">Bukti Pengiriman</div>

                    @if ($order->delivery_proof)
                        <a href="{{ asset('storage/' . $order->delivery_proof) }}" target="_blank" rel="noopener">
                            Lihat Bukti Pengiriman
                        </a>
                    @else
                        <span class="muted-value">Belum tersedia</span>
                    @endif
                </div>

                <div class="mt-3">
                    <div class="info-label">Waktu Pesanan Selesai</div>
                    <div class="info-value">
                        {{ $order->delivered_at ? $order->delivered_at->format('d-m-Y H:i') : '-' }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="content-card mb-4">
        <h6 class="section-title">Proses Pesanan</h6>

        @if (count($nextStatuses) > 0)
            <form
                action="{{ route('orders.update', $order) }}"
                method="POST"
                class="status-form"
                onsubmit="return confirm('Yakin ingin mengubah status pesanan ini?');"
            >
                @csrf
                @method('PUT')

                <label for="order_status" class="form-label fw-semibold">
                    Ubah Status Pesanan
                </label>

                <div class="d-flex flex-wrap gap-2">
                    <select
                        name="order_status"
                        id="order_status"
                        class="form-select"
                        style="max-width: 320px;"
                        required
                    >
                        <option value="">Pilih status berikutnya</option>

                        @foreach ($nextStatuses as $nextStatus)
                            @php
                                $nextLabel = match ($nextStatus) {
                                    'CONFIRMED' => 'Dikonfirmasi',
                                    'PROCESSING' => 'Sedang Diproses',
                                    'READY' => 'Siap Dikirim',
                                    'ON_DELIVERY' => 'Dalam Pengiriman',
                                    'DELIVERED' => 'Selesai',
                                    'CANCELLED' => 'Dibatalkan',
                                    default => $nextStatus,
                                };
                            @endphp

                            <option value="{{ $nextStatus }}">
                                {{ $nextLabel }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn btn-primary">
                        Perbarui Status
                    </button>
                </div>

                @if (in_array('CANCELLED', $nextStatuses, true))
                    <div class="small text-muted mt-2">
                        Pembatalan hanya dapat dilakukan jika belum ada catatan pembayaran.
                    </div>
                @endif
            </form>
        @else
            <div class="alert alert-light border mb-0">
                Pesanan ini sudah berada pada status akhir dan tidak memiliki perubahan status lanjutan.
            </div>
        @endif
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            Kembali ke Daftar Pesanan
        </a>
    </div>

</main>

</body>
</html>