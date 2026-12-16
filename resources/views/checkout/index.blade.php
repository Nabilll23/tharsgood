<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - THARSGOOD</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f1ec;
            color: #171717;
        }

        nav {
            background: #111;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 25px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .logo span {
            color: #ff6b1a;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        .container {
            max-width: 1200px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .heading {
            margin-bottom: 30px;
        }

        .heading small {
            color: #ff6b1a;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .heading h1 {
            font-size: 42px;
            font-weight: 900;
            margin: 8px 0;
        }

        .heading p {
            color: #777;
            font-size: 14px;
        }

        .layout {
            display: grid;
            grid-template-columns: 1.5fr 0.9fr;
            gap: 25px;
            align-items: start;
        }

        .panel {
            background: white;
            border-radius: 12px;
            padding: 28px;
            margin-bottom: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        }

        .panel-title {
            font-size: 18px;
            font-weight: 900;
            margin-bottom: 22px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .section-number {
            color: #ff6b1a;
            margin-right: 8px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input, textarea, select {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 14px;
            outline: none;
            background: #fff;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #ff6b1a;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: 0.2s;
        }

        .radio-option:has(input:checked) {
            border: 1px solid #ff6b1a;
            background: #fff8f3;
        }

        .radio-option input {
            width: auto;
            margin: 0;
            accent-color: #ff6b1a;
        }

        .option-info {
            flex: 1;
        }

        .option-info strong {
            display: block;
            font-size: 14px;
        }

        .option-info small {
            display: block;
            color: #888;
            margin-top: 5px;
            font-size: 11px;
        }

        .option-price {
            font-size: 13px;
            font-weight: bold;
        }

        .product-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 16px 0;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }

        .product-row span {
            color: #666;
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            margin-top: 17px;
            font-size: 13px;
        }

        .summary-line span {
            color: #777;
        }

        .grand-total {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #ddd;
            padding-top: 20px;
            margin-top: 22px;
            font-size: 18px;
            font-weight: 900;
        }

        .grand-total strong {
            color: #ff6b1a;
        }

        .submit-btn {
            width: 100%;
            border: none;
            background: #ff6b1a;
            color: white;
            padding: 17px;
            border-radius: 7px;
            margin-top: 25px;
            font-weight: 900;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s;
        }

        .submit-btn:hover {
            background: #e65308;
        }

        .back {
            display: block;
            text-align: center;
            color: #777;
            text-decoration: none;
            font-size: 12px;
            margin-top: 17px;
        }

        .message {
            background: #ffe5dc;
            color: #a8320b;
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .summary-panel {
            position: sticky;
            top: 20px;
        }

        @media(max-width: 800px) {
            .layout {
                grid-template-columns: 1fr;
            }

            .summary-panel {
                position: static;
            }

            .heading h1 {
                font-size: 32px;
            }
        }
    </style>
</head>

<body>

<nav>
    <div class="logo">THARS<span>GOOD.</span></div>
    <a href="{{ route('cart.index') }}">← BACK TO CART</a>
</nav>

<div class="container">

    <div class="heading">
        <small>THARSGOOD / STORE</small>
        <h1>CHECKOUT.</h1>
        <p>Complete your order and get your skate essentials.</p>
    </div>

    @if(session('error'))
        <div class="message">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="message">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf

        <div class="layout">

            <div>

                <!-- INFORMASI PENERIMA -->
                <div class="panel">
                    <div class="panel-title">
                        <span class="section-number">01</span>
                        INFORMASI PENERIMA
                    </div>

                    <label>Nama Lengkap</label>
                    <input type="text" name="customer_name"
                        value="{{ old('customer_name', auth()->user()->name) }}"
                        required>

                    <label>Nomor Handphone</label>
                    <input type="tel" name="phone"
                        value="{{ old('phone') }}"
                        placeholder="08xxxxxxxxxx" required>

                    <label>Alamat Lengkap</label>
                    <textarea name="address"
                        placeholder="Nama jalan, nomor rumah, RT/RW..."
                        required>{{ old('address') }}</textarea>

                    <label>Kota / Kabupaten</label>
                    <input type="text" name="city"
                        value="{{ old('city') }}"
                        placeholder="Contoh: Yogyakarta" required>

                    <label>Kode Pos</label>
                    <input type="text" name="postal_code"
                        value="{{ old('postal_code') }}"
                        placeholder="Contoh: 55281" required>
                </div>

                <!-- PENGIRIMAN -->
                <div class="panel">
                    <div class="panel-title">
                        <span class="section-number">02</span>
                        METODE PENGIRIMAN
                    </div>

                    @php
                        $couriers = [
                            'jne' => ['JNE', 'Reguler - Estimasi 2-4 hari'],
                            'jnt' => ['J&T Express', 'Reguler - Estimasi 2-4 hari'],
                            'sicepat' => ['SiCepat', 'Reguler - Estimasi 2-4 hari'],
                            'pos' => ['POS Indonesia', 'Reguler - Estimasi 3-5 hari'],
                        ];
                    @endphp

                    @foreach($couriers as $key => $courier)
                        <label class="radio-option">
                            <input type="radio"
                                name="shipping_courier"
                                value="{{ $key }}"
                                data-cost="{{ $shippingRates[$key] }}"
                                {{ old('shipping_courier', 'jne') == $key ? 'checked' : '' }}
                                required>

                            <div class="option-info">
                                <strong>{{ $courier[0] }}</strong>
                                <small>{{ $courier[1] }}</small>
                            </div>

                            <div class="option-price">
                                Rp {{ number_format($shippingRates[$key], 0, ',', '.') }}
                            </div>
                        </label>
                    @endforeach
                </div>

                <!-- PEMBAYARAN -->
                <div class="panel">
                    <div class="panel-title">
                        <span class="section-number">03</span>
                        METODE PEMBAYARAN
                    </div>

                    @php
                        $payments = [
                            'transfer' => ['Transfer Bank', 'Pembayaran melalui rekening bank'],
                            'va' => ['Virtual Account', 'Nomor pembayaran virtual account'],
                            'qris' => ['QRIS', 'Pembayaran menggunakan kode QR'],
                            'cod' => ['Cash on Delivery (COD)', 'Bayar ketika pesanan diterima'],
                        ];
                    @endphp

                    @foreach($payments as $key => $payment)
                        <label class="radio-option">
                            <input type="radio"
                                name="payment_method"
                                value="{{ $key }}"
                                {{ old('payment_method', 'transfer') == $key ? 'checked' : '' }}
                                required>

                            <div class="option-info">
                                <strong>{{ $payment[0] }}</strong>
                                <small>{{ $payment[1] }}</small>
                            </div>
                        </label>
                    @endforeach
                </div>

            </div>

            <!-- RINGKASAN PESANAN -->
            <div class="panel summary-panel">

                <div class="panel-title">
                    ORDER SUMMARY
                </div>

                @php $total = 0; @endphp

                @foreach($cart as $item)
                    @php
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    @endphp

                    <div class="product-row">
                        <div>
                            <strong>{{ $item['name'] }}</strong>
                            <br>
                            <span>{{ $item['quantity'] }} item</span>
                        </div>

                        <strong>
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </strong>
                    </div>
                @endforeach

                <div class="summary-line">
                    <span>Subtotal Produk</span>
                    <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>

                <div class="summary-line">
                    <span>Ongkos Kirim</span>
                    <strong id="shipping-display">Rp 18.000</strong>
                </div>

                <div class="grand-total">
                    <span>Total</span>
                    <strong id="grand-total">
                        Rp {{ number_format($total + 18000, 0, ',', '.') }}
                    </strong>
                </div>

                <button type="submit" class="submit-btn">
                    BUAT PESANAN →
                </button>

                <a href="{{ route('cart.index') }}" class="back">
                    ← Kembali ke Keranjang
                </a>

                <p style="font-size:11px;color:#999;text-align:center;margin-top:20px;">
                    THARSGOOD STREETWEAR STORE
                </p>
            </div>

        </div>
    </form>
</div>

<script>
    const shippingOptions = document.querySelectorAll(
        'input[name="shipping_courier"]'
    );

    const shippingDisplay = document.getElementById('shipping-display');
    const grandTotal = document.getElementById('grand-total');

    const subtotal = {{ $total }};

    function formatRupiah(number) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
    }

    function updateTotal() {
        const selected = document.querySelector(
            'input[name="shipping_courier"]:checked'
        );

        if (!selected) return;

        const shippingCost = Number(selected.dataset.cost);

        shippingDisplay.textContent = formatRupiah(shippingCost);
        grandTotal.textContent = formatRupiah(subtotal + shippingCost);
    }

    shippingOptions.forEach(option => {
        option.addEventListener('change', updateTotal);
    });

    updateTotal();
</script>

</body>
</html>
