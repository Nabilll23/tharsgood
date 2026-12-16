<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - THARSGOOD</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f1ec;
            color: #171717;
            padding: 30px 20px;
        }

        .container {
            max-width: 700px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1 { color: #ff6b1a; }

        .detail {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .label { color: #777; }

        .button {
            display: inline-block;
            background: #ff6b1a;
            color: white;
            padding: 14px 20px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
        }
    </style>
</head>

<body>
<div class="container">
    <h1>ORDER CONFIRMED.</h1>
    <p>Terima kasih sudah berbelanja di THARSGOOD.</p>

    <div class="detail">
        <span class="label">Nomor Pesanan</span>
        <h3>{{ $order->order_number }}</h3>
    </div>

    <div class="detail">
        <span class="label">Total Pembayaran</span>
        <h3>Rp {{ number_format($order->total_price, 0, ',', '.') }}</h3>
    </div>

    <div class="detail">
        <span class="label">Metode Pembayaran</span>
        <h3>{{ strtoupper($order->payment_method) }}</h3>
    </div>

    <div class="detail">
        <span class="label">Status Pembayaran</span>
        <h3>{{ strtoupper($order->payment_status) }}</h3>
    </div>

    <div class="detail">
        <span class="label">Status Pesanan</span>
        <h3>{{ strtoupper($order->order_status) }}</h3>
    </div>

    <a href="{{ url('/') }}" class="button">KEMBALI KE HOME</a>
</div>
</body>
</html>