
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Masuk | THARSGOOD</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: #f3f0e9;
            color: #171717;
        }

        .header {
            background: #111;
            color: white;
            padding: 25px 35px;
            border-bottom: 5px solid #ff6b00;
        }

        .header h1 { font-size: 24px; }
        .header span { color: #ff6b00; }

        .container { padding: 35px; }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #e65f00;
            text-decoration: none;
            font-weight: bold;
        }

        .card {
            background: white;
            padding: 25px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
            margin-top: 20px;
        }

        th {
            background: #171717;
            color: white;
            padding: 14px;
            text-align: left;
            font-size: 12px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }

        select, button {
            padding: 9px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        button {
            background: #ff6b00;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 5px;
        }

        button:hover { background: #d95700; }

        .success {
            background: #d8f5df;
            padding: 12px;
            margin-bottom: 15px;
            color: #176b30;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #888;
        }

        .status-form { min-width: 125px; }
    </style>
</head>

<body>

<header class="header">
    <h1>THARS<span>GOOD</span> | PESANAN MASUK</h1>
</header>

<main class="container">

    <a href="{{ route('dashboard') }}" class="back">
        ← Kembali ke Dashboard
    </a>

    <section class="card">
        <h2>Daftar Pesanan Pelanggan</h2>
        <p style="color:#888;margin-top:8px;">
            Kelola pesanan dan pembayaran pelanggan THARSGOOD.
        </p>

        @if(session('success'))
            <div class="success" style="margin-top:20px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="success" style="background:#ffe0e0;color:#a00000;margin-top:15px;">
                {{ $errors->first() }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>No. Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status Pembayaran</th>
                    <th>Status Pesanan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>

                        <td>
                            <form class="status-form"
                                  action="{{ route('admin.orders.payment', $order->id) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <select name="payment_status">
                                    @foreach([
                                        'pending' => 'Menunggu',
                                        'paid' => 'Lunas',
                                        'failed' => 'Gagal'
                                    ] as $value => $label)
                                        <option value="{{ $value }}"
                                            {{ $order->payment_status === $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="submit">Simpan</button>
                            </form>
                        </td>

                        <td>
                            <form class="status-form"
                                  action="{{ route('admin.orders.status', $order->id) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <select name="order_status">
                                    @foreach([
                                        'pending' => 'Menunggu',
                                        'processing' => 'Diproses',
                                        'shipped' => 'Dikirim',
                                        'completed' => 'Selesai',
                                        'cancelled' => 'Dibatalkan'
                                    ] as $value => $label)
                                        <option value="{{ $value }}"
                                            {{ $order->order_status === $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="submit">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada pesanan masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

</main>

</body>
</html>
