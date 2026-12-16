
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | THARSGOOD</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f0e9;
            color: #171717;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #111;
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
        }

        .logo {
            font-size: 27px;
            font-weight: 900;
            letter-spacing: 2px;
            margin-bottom: 45px;
        }

        .logo span {
            color: #ff6b00;
        }

        .menu-title {
            font-size: 11px;
            color: #888;
            margin-bottom: 15px;
            letter-spacing: 2px;
        }

        .menu a {
            display: block;
            padding: 14px;
            margin-bottom: 8px;
            color: #bbb;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            border-radius: 5px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #ff6b00;
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar-bottom button {
            width: 100%;
            padding: 13px;
            margin-top: 12px;
            background: transparent;
            border: 1px solid #444;
            color: white;
            text-align: left;
            cursor: pointer;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
            font-weight: 900;
        }

        .admin-label {
            background: #171717;
            color: white;
            padding: 10px 18px;
            font-size: 12px;
            font-weight: bold;
        }

        .welcome {
            background: #171717;
            color: white;
            padding: 30px;
            border-left: 7px solid #ff6b00;
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin-bottom: 10px;
            font-size: 23px;
        }

        .welcome h2 span {
            color: #ff6b00;
        }

        .welcome p {
            color: #bbb;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-bottom: 4px solid #ff6b00;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .stat-card p {
            color: #777;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            font-size: 27px;
            font-weight: 900;
        }

        .content-card {
            background: white;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .content-card h2 {
            font-size: 19px;
            margin-bottom: 22px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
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

        .empty {
            text-align: center;
            padding: 30px;
            color: #888;
        }

        .product-link {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 18px;
            background: #ff6b00;
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        @media(max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">THARS<span>GOOD</span></div>

    <div class="menu-title">MAIN MENU</div>

    <nav class="menu">
        <a href="{{ route('dashboard') }}" class="active">DASHBOARD</a>
        <a href="{{ route('admin.categories.index') }}">KATEGORI PRODUK</a>
        <a href="{{ route('admin.products.index') }}">KELOLA PRODUK</a>
        <a href="{{ route('admin.orders.index') }}">PESANAN MASUK</a>
        <a href="{{ route('admin.shipping.index') }}">PENGIRIMAN</a>
        <a href="{{ url('/') }}">LIHAT WEBSITE</a>
    </nav>

    <div class="sidebar-bottom">
        <div style="font-size:12px;color:#aaa;">
            Login sebagai {{ auth()->user()->name }}
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">LOGOUT</button>
        </form>
    </div>

</aside>

<main class="main">

    <div class="topbar">
        <h1>DASHBOARD</h1>
        <div class="admin-label">ADMIN PANEL</div>
    </div>

    <section class="welcome">
        <h2>WELCOME TO <span>THARSGOOD</span></h2>
        <p>Selamat datang di halaman pengelolaan toko skateboard THARSGOOD.</p>
    </section>

    <section class="stats">

        <div class="stat-card">
            <p>TOTAL PRODUK</p>
            <h2>{{ $products->count() }}</h2>
        </div>

        <div class="stat-card">
            <p>TOTAL STOK</p>
            <h2>{{ $products->sum('stock') }}</h2>
        </div>

        <div class="stat-card">
            <p>TOTAL PESANAN</p>
            <h2>{{ $orders->count() }}</h2>
        </div>

        <div class="stat-card">
            <p>PESANAN PENDING</p>
            <h2>{{ $orders->where('order_status', 'pending')->count() }}</h2>
        </div>

    </section>

    <section class="content-card">

        <h2>PRODUK TERBARU</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NAMA PRODUK</th>
                        <th>KATEGORI</th>
                        <th>HARGA</th>
                        <th>STOK</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products->take(5) as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td>{{ $product->stock }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('admin.products.index') }}" class="product-link">
            KELOLA SEMUA PRODUK
        </a>

    </section>

</main>

</body>
</html>
