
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
            background: #f4f1eb;
            color: #171717;
        }

        nav {
            background: #111;
            color: white;
            padding: 22px 7%;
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
            font-size: 13px;
            font-weight: bold;
        }

        .container {
            max-width: 1150px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .heading {
            margin-bottom: 28px;
        }

        .heading small {
            color: #ff6b1a;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .heading h1 {
            font-size: 36px;
            margin-top: 8px;
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 25px;
            align-items: start;
        }

        .panel {
            background: white;
            padding: 28px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .panel h2 {
            font-size: 19px;
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input, textarea, select {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
            background: white;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .product-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .total {
            display: flex;
            justify-content: space-between;
            margin-top: 22px;
            font-size: 18px;
            font-weight: bold;
        }

        .total strong {
            color: #ff6b1a;
        }

        .submit-btn {
            width: 100%;
            border: none;
            background: #ff6b1a;
            color: white;
            padding: 16px;
            font-weight: bold;
            font-size: 14px;
            border-radius: 7px;
            cursor: pointer;
            margin-top: 25px;
        }

        .submit-btn:hover {
            background: #e9570b;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
            color: #555;
            text-decoration: none;
            font-size: 13px;
        }

        .message {
            background: #ffe5dc;
            color: #a8320b;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        @media(max-width: 750px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }

            .heading h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

<nav>
    <div class="logo">THARS<span>GOOD.</span></div>
    <a href="{{ route('cart.index') }}">BACK TO CART</a>
</nav>

<div class="container">

    <div class="heading">
        <small>THARSGOOD STORE</small>
        <h1>CHECKOUT.</h1>
        <p>Lengkapi data pengiriman untuk menyelesaikan pesanan.</p>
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

        <div class="checkout-layout">

            <div class="panel">
                <h2>Informasi Pengiriman</h2>

                <label>Nama Lengkap</label>
                <input type="text" name="customer_name"
                    value="{{ old('customer_name', auth()->user()->name) }}"
                    required>

                <label>Nomor HP</label>
                <input type="text" name="phone"
                    value="{{ old('phone') }}" required>

                <label>Alamat Lengkap</label>
                <textarea name="address" required>{{ old('address') }}</textarea>

                <label>Metode Pembayaran</label>
                <select name="payment_method" required>
                    <option value="transfer">Transfer Bank</option>
                    <option value="cod">Bayar di Tempat (COD)</option>
                </select>
            </div>

            <div class="panel">
                <h2>Ringkasan Pesanan</h2>

                @php $total = 0; @endphp

                @foreach($cart as $item)
                    @php
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    @endphp

                    <div class="product-row">
                        <span>
                            {{ $item['name'] }} × {{ $item['quantity'] }}
                        </span>

                        <strong>
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </strong>
                    </div>
                @endforeach

                <div class="total">
                    <span>Total</span>
                    <strong>
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </strong>
                </div>

                <button type="submit" class="submit-btn">
                    BUAT PESANAN →
                </button>

                <a href="{{ route('cart.index') }}" class="back">
                    ← Kembali ke Keranjang
                </a>
            </div>

        </div>
    </form>
</div>

</body>
</html>
