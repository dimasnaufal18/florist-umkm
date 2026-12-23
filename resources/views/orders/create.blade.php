<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pesanan | Florist UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f5f5f9; color: #444; font-family: Arial, sans-serif; }
        .navbar { background: #fff; border-bottom: 1px solid #e7e7e7; }
        .brand { color: #696cff; font-weight: 700; }
        .content-card { background: #fff; border: 1px solid #e7e7e7; border-radius: 12px; padding: 24px; }
        .section-title { font-size: 16px; font-weight: 700; color: #333; }
        .form-label { font-size: 13px; font-weight: 600; color: #566a7f; }
        .form-control, .form-select { border-color: #d9dee3; padding: 10px 12px; }
        .form-control:focus, .form-select:focus { border-color: #696cff; box-shadow: 0 0 0 3px rgba(105,108,255,.12); }
        .required { color: #dc3545; }
        .summary-box { background: #f8f8ff; border: 1px solid #e7e7ff; border-radius: 10px; padding: 18px; }
        .summary-total { color: #696cff; font-size: 22px; font-weight: 700; }
        .btn-primary { background: #696cff; border-color: #696cff; }
        .btn-primary:hover { background: #5558e8; border-color: #5558e8; }
        .muted-help { font-size: 12px; color: #8592a3; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand brand" href="{{ route('dashboard') }}">Florist UMKM</a>
        <div class="d-flex align-items-center gap-3">
            <span class="small text-muted">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger btn-sm" type="submit">Logout</button>
            </form>
        </div>
    </div>
</nav>

<main class="container py-4">

    <div class="mb-4">
        <a href="{{ route('orders.index') }}" class="text-decoration-none small">
            &larr; Kembali ke Manajemen Pesanan
        </a>
        <h4 class="fw-bold mt-3 mb-1">Buat Pesanan Baru</h4>
        <p class="text-muted mb-0">Masukkan informasi pelanggan, pengiriman, dan produk yang dipesan.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Pesanan belum dapat disimpan.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        <div class="row g-4">
            <div class="col-lg-8">

                <div class="content-card mb-4">
                    <h5 class="section-title mb-3">Informasi Pelanggan</h5>

                    <div class="mb-3">
                        <label for="customer_id" class="form-label">Pilih Pelanggan <span class="required">*</span></label>
                        <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                            <option value="">-- Pilih pelanggan --</option>
                            @foreach ($customers as $customer)
                                <option
                                    value="{{ $customer->id }}"
                                    data-name="{{ $customer->user->name }}"
                                    data-phone="{{ $customer->phone }}"
                                    data-address="{{ $customer->address }}"
                                    @selected(old('customer_id') == $customer->id)
                                >
                                    {{ $customer->user->name }} - {{ $customer->user->email }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="recipient_name" class="form-label">Nama Penerima <span class="required">*</span></label>
                            <input type="text" name="recipient_name" id="recipient_name" class="form-control" maxlength="100" value="{{ old('recipient_name') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="recipient_phone" class="form-label">Nomor Telepon Penerima <span class="required">*</span></label>
                            <input type="tel" name="recipient_phone" id="recipient_phone" class="form-control" maxlength="20" value="{{ old('recipient_phone') }}" required>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label for="delivery_address" class="form-label">Alamat Pengiriman <span class="required">*</span></label>
                        <textarea name="delivery_address" id="delivery_address" class="form-control" rows="3" required>{{ old('delivery_address') }}</textarea>
                    </div>
                    <p class="muted-help mt-2 mb-0">Data penerima dapat disesuaikan dengan alamat tujuan pesanan.</p>
                </div>

                <div class="content-card mb-4">
                    <h5 class="section-title mb-3">Informasi Pengiriman</h5>

                    <div class="mb-3">
                        <label for="delivery_zone_id" class="form-label">Zona Pengiriman <span class="required">*</span></label>
                        <select name="delivery_zone_id" id="delivery_zone_id" class="form-select" required>
                            <option value="">-- Pilih zona pengiriman --</option>
                            @foreach ($deliveryZones as $zone)
                                <option
                                    value="{{ $zone->id }}"
                                    data-fee="{{ $zone->shipping_fee }}"
                                    data-estimate="{{ $zone->estimated_minutes }}"
                                    @selected(old('delivery_zone_id') == $zone->id)
                                >
                                    {{ $zone->name }} - Rp {{ number_format($zone->shipping_fee, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        <div id="zone-estimate" class="muted-help mt-1"></div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="delivery_date" class="form-label">Tanggal Pengiriman <span class="required">*</span></label>
                            <input type="date" name="delivery_date" id="delivery_date" class="form-control" min="{{ now()->format('Y-m-d') }}" value="{{ old('delivery_date') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="delivery_time" class="form-label">Jam Pengiriman</label>
                            <input type="time" name="delivery_time" id="delivery_time" class="form-control" value="{{ old('delivery_time') }}">
                        </div>
                    </div>
                </div>

                <div class="content-card mb-4">
                    <h5 class="section-title mb-3">Produk Pesanan</h5>

                    <div class="mb-3">
                        <label for="product_id" class="form-label">Pilih Produk <span class="required">*</span></label>
                        <select name="items[0][product_catalog_id]" id="product_id" class="form-select" required>
                            <option value="">-- Pilih produk --</option>
                            @foreach ($products as $product)
                                <option
                                    value="{{ $product->id }}"
                                    data-price="{{ $product->price }}"
                                    data-stock="{{ $product->stock }}"
                                    @selected(old('items.0.product_catalog_id') == $product->id)
                                >
                                    {{ $product->name }} ({{ $product->sku }}) - Rp {{ number_format($product->price, 0, ',', '.') }} | Stok: {{ $product->stock }}
                                </option>
                            @endforeach
                        </select>
                        <div id="product-stock" class="muted-help mt-1"></div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="quantity" class="form-label">Jumlah <span class="required">*</span></label>
                            <input type="number" name="items[0][quantity]" id="quantity" class="form-control" min="1" value="{{ old('items.0.quantity', 1) }}" required>
                        </div>

                        <div class="col-md-8">
                            <label for="item_notes" class="form-label">Catatan Produk</label>
                            <input type="text" name="items[0][notes]" id="item_notes" class="form-control" value="{{ old('items.0.notes') }}" placeholder="Contoh: warna pita merah">
                        </div>
                    </div>
                </div>

                <div class="content-card">
                    <h5 class="section-title mb-3">Ucapan dan Catatan</h5>

                    <div class="mb-3">
                        <label for="greeting_text" class="form-label">Kartu Ucapan</label>
                        <textarea name="greeting_text" id="greeting_text" class="form-control" rows="3" placeholder="Tuliskan pesan untuk kartu ucapan...">{{ old('greeting_text') }}</textarea>
                    </div>

                    <div>
                        <label for="notes" class="form-label">Catatan Pesanan</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Catatan tambahan untuk pesanan...">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="content-card">
                    <h5 class="section-title mb-3">Ringkasan Pesanan</h5>

                    <div class="summary-box">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Harga Produk</span>
                            <strong id="product-price">Rp 0</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Jumlah</span>
                            <strong id="summary-quantity">1</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Subtotal</span>
                            <strong id="summary-subtotal">Rp 0</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small">Ongkos Kirim</span>
                            <strong id="summary-shipping">Rp 0</strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Total</span>
                            <span class="summary-total" id="summary-total">Rp 0</span>
                        </div>
                    </div>

                    <p class="muted-help mt-3">
                        Ringkasan ini hanya estimasi tampilan. Harga dan ongkir final dihitung ulang oleh server saat pesanan disimpan.
                    </p>

                    <button type="submit" class="btn btn-primary w-100 mt-2">
                        Simpan Pesanan
                    </button>

                    <a href="{{ route('orders.index') }}" class="btn btn-light border w-100 mt-2">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>

</main>

<script>
    const customerSelect = document.getElementById('customer_id');
    const recipientName = document.getElementById('recipient_name');
    const recipientPhone = document.getElementById('recipient_phone');
    const deliveryAddress = document.getElementById('delivery_address');

    customerSelect.addEventListener('change', function () {
        const option = this.options[this.selectedIndex];

        if (!option.value) return;

        recipientName.value = option.dataset.name || '';
        recipientPhone.value = option.dataset.phone || '';
        deliveryAddress.value = option.dataset.address || '';
    });

    const productSelect = document.getElementById('product_id');
    const quantityInput = document.getElementById('quantity');
    const zoneSelect = document.getElementById('delivery_zone_id');

    const rupiah = value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value);

    function updateSummary() {
        const product = productSelect.options[productSelect.selectedIndex];
        const zone = zoneSelect.options[zoneSelect.selectedIndex];

        const price = Number(product?.dataset.price || 0);
        const stock = Number(product?.dataset.stock || 0);
        const quantity = Math.max(1, Number(quantityInput.value || 1));
        const shipping = Number(zone?.dataset.fee || 0);

        quantityInput.max = stock > 0 ? stock : '';

        document.getElementById('product-price').textContent = rupiah(price);
        document.getElementById('summary-quantity').textContent = quantity;
        document.getElementById('summary-subtotal').textContent = rupiah(price * quantity);
        document.getElementById('summary-shipping').textContent = rupiah(shipping);
        document.getElementById('summary-total').textContent = rupiah((price * quantity) + shipping);

        document.getElementById('product-stock').textContent =
            product?.value ? 'Stok tersedia: ' + stock + ' unit' : '';

        const estimate = Number(zone?.dataset.estimate || 0);
        document.getElementById('zone-estimate').textContent =
            zone?.value && estimate ? 'Estimasi pengiriman: ' + estimate + ' menit' : '';
    }

    productSelect.addEventListener('change', updateSummary);
    quantityInput.addEventListener('input', updateSummary);
    zoneSelect.addEventListener('change', updateSummary);

    updateSummary();
</script>

</body>
</html>