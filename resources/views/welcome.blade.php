
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THARSGOOD — Built For The Streets</title>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --black: #111;
            --orange: #f05a24;
            --cream: #eeeae1;
            --gray: #777;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--cream);
            color: var(--black);
        }

        a { text-decoration: none; color: inherit; }
        button { font-family: inherit; }

        .promo {
            background: var(--orange);
            color: white;
            text-align: center;
            padding: 11px;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .header {
            background: var(--black);
            color: white;
            min-height: 85px;
            padding: 15px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .logo {
            font-family: 'Anton', sans-serif;
            font-size: 39px;
            letter-spacing: 1px;
        }

        .logo span { color: var(--orange); }

        .nav {
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .nav a:hover { color: var(--orange); }

        .cart-link {
            border: 1px solid #555;
            padding: 12px 15px;
        }

        .ticker {
            background: #080808;
            overflow: hidden;
            white-space: nowrap;
            padding: 14px 0;
            border-top: 1px solid #333;
        }

        .ticker-track {
            display: flex;
            width: max-content;
            gap: 35px;
            animation: ticker 25s linear infinite;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 2px;
            color: var(--orange);
        }

        .ticker-track span { color: var(--orange); }

        @keyframes ticker {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }

        .hero {
            min-height: 600px;
            display: flex;
            align-items: center;
            padding: 65px 8%;
            color: white;
            background:
                linear-gradient(90deg, rgba(0,0,0,.9), rgba(0,0,0,.4)),
                url('https://images.unsplash.com/photo-1520045892732-304bc3ac5d8e?w=1800') center/cover;
        }

        .hero-content { max-width: 700px; }

        .eyebrow {
            display: inline-block;
            color: var(--orange);
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 4px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-family: 'Anton', sans-serif;
            font-size: clamp(65px, 10vw, 125px);
            line-height: .9;
            text-transform: uppercase;
        }

        .hero h1 span { color: var(--orange); }

        .hero p {
            max-width: 460px;
            margin-top: 25px;
            font-size: 13px;
            line-height: 1.9;
            color: #ddd;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 15px 23px;
            background: var(--orange);
            color: white;
            border: 1px solid var(--orange);
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1px;
            transition: .2s;
        }

        .btn:hover {
            background: white;
            color: black;
            border-color: white;
        }

        .btn-outline {
            background: transparent;
            border-color: white;
        }

        .container {
            max-width: 1350px;
            margin: auto;
            padding: 0 7%;
        }

        .section { padding: 70px 0; }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 20px;
            margin-bottom: 30px;
            border-bottom: 2px solid var(--black);
            padding-bottom: 18px;
        }

        .section-label {
            color: var(--orange);
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 3px;
            margin-bottom: 9px;
        }

        .section-title {
            font-family: 'Anton', sans-serif;
            font-size: 42px;
            line-height: 1;
        }

        .intro-grid {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 35px;
            align-items: center;
        }

        .intro-text h2 {
            font-family: 'Anton', sans-serif;
            font-size: clamp(38px, 5vw, 65px);
            line-height: 1;
            margin-bottom: 22px;
        }

        .intro-text h2 span { color: var(--orange); }

        .intro-text p {
            color: #666;
            font-size: 13px;
            line-height: 2;
            margin-bottom: 15px;
        }

        .intro-image {
            min-height: 350px;
            background:
                linear-gradient(0deg, rgba(0,0,0,.2), transparent),
                url('https://images.unsplash.com/photo-1520045892732-304bc3ac5d8e?w=1000') center/cover;
        }

        .values {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            border-top: 2px solid var(--black);
            border-bottom: 2px solid var(--black);
        }

        .value {
            padding: 30px 22px;
            border-right: 1px solid #ccc;
        }

        .value:last-child { border-right: none; }

        .value h3 {
            font-family: 'Anton', sans-serif;
            font-size: 24px;
        }

        .value p {
            color: #666;
            font-size: 11px;
            line-height: 1.9;
            margin-top: 12px;
        }

        .member-banner {
            margin: 65px 0;
            min-height: 310px;
            padding: 45px;
            display: flex;
            align-items: center;
            color: white;
            background:
                linear-gradient(90deg, rgba(0,0,0,.9), rgba(0,0,0,.3)),
                url('https://images.unsplash.com/photo-1520045892732-304bc3ac5d8e?w=1400') center/cover;
        }

        .member-banner h2 {
            font-family: 'Anton', sans-serif;
            font-size: clamp(38px, 6vw, 65px);
            line-height: .95;
        }

        .member-banner p {
            color: #ddd;
            max-width: 460px;
            font-size: 12px;
            line-height: 1.9;
            margin: 18px 0 25px;
        }

        .product-area { background: #e4e0d7; }

        /* CATEGORY BERGAMBAR */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .category-card {
            position: relative;
            min-height: 250px;
            padding: 22px;
            display: flex;
            align-items: flex-end;
            overflow: hidden;
            color: white;
            background: #171717;
            transition: .3s;
        }

        .category-card img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .4s;
        }

        .category-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                0deg,
                rgba(0,0,0,.85),
                rgba(0,0,0,.05)
            );
        }

        .category-card h3 {
            position: relative;
            z-index: 2;
            font-family: 'Anton', sans-serif;
            font-size: 28px;
            text-transform: uppercase;
        }

        .category-card:hover {
            background: var(--orange);
        }

        .category-card:hover img {
            transform: scale(1.08);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
        }

        .product-card {
            background: #f7f5ef;
            border: 1px solid #d5d1c8;
            transition: .2s;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 22px rgba(0,0,0,.1);
        }

        .product-image {
            height: 230px;
            background: #d9d5cc;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .no-image {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Anton', sans-serif;
            color: #777;
        }

        .product-info { padding: 15px; }

        .product-info small {
            color: var(--orange);
            font-size: 9px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .product-info h3 {
            font-size: 13px;
            margin: 9px 0;
            min-height: 32px;
        }

        .price { font-size: 14px; font-weight: 900; }

        .stock {
            color: #777;
            font-size: 10px;
            margin-top: 8px;
        }

        .product-button {
            width: 100%;
            margin-top: 13px;
            padding: 12px;
            background: var(--black);
            color: white;
            border: none;
            font-size: 10px;
            font-weight: 900;
            cursor: pointer;
        }

        .product-button:hover { background: var(--orange); }

        .product-button:disabled {
            background: #888;
            cursor: not-allowed;
        }

        .empty {
            grid-column: 1 / -1;
            padding: 40px;
            background: #f7f5ef;
            text-align: center;
            color: #777;
        }

        .notice {
            padding: 12px 7%;
            background: #dcebdc;
            color: #245b29;
            font-size: 12px;
            font-weight: 700;
        }

        .notice.error {
            background: #f5dddd;
            color: #8c2020;
        }

        footer {
            background: #090909;
            color: white;
            padding: 45px 7%;
        }

        .footer-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .footer-copy {
            color: #888;
            font-size: 10px;
            line-height: 2;
        }

        .footer-slogan {
            font-family: 'Anton', sans-serif;
            color: var(--orange);
            font-size: 22px;
        }

        @media(max-width: 900px) {
            .category-grid,
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .intro-grid { grid-template-columns: 1fr; }
            .intro-image { min-height: 280px; }
        }

        @media(max-width: 600px) {
            .header {
                padding: 15px 5%;
                flex-direction: column;
                align-items: flex-start;
            }

            .logo { font-size: 32px; }
            .nav { gap: 14px; }

            .hero {
                min-height: 480px;
                padding: 35px 6%;
            }

            .hero h1 { font-size: 65px; }
            .container { padding: 0 5%; }
            .section { padding: 50px 0; }
            .section-title { font-size: 32px; }

            .category-grid,
            .product-grid { gap: 10px; }

            .category-card { min-height: 190px; padding: 15px; }
            .category-card h3 { font-size: 22px; }

            .product-image { height: 155px; }
            .values { grid-template-columns: 1fr; }

            .value {
                border-right: none;
                border-bottom: 1px solid #ccc;
            }

            .value:last-child { border-bottom: none; }
            .member-banner { padding: 28px; }

            .footer-inner {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="promo">
    THARSGOOD SKATE SHOP • BUILT FOR THE STREETS
</div>

<header class="header">
    <a href="{{ url('/') }}" class="logo">THARS<span>GOOD.</span></a>

    <nav class="nav">
        <a href="{{ url('/') }}">HOME</a>
        <a href="{{ url('/') }}#about">ABOUT</a>
        <a href="{{ url('/') }}#culture">CULTURE</a>

        @auth
            <form action="{{ url('/logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" style="background:transparent;color:white;border:none;font-size:12px;font-weight:700;cursor:pointer;padding:5px 8px;">
                    LOGOUT
                </button>
            </form>

            <a href="{{ route('cart.index') }}" class="cart-link">
                CART ({{ count(session('cart', [])) }})
            </a>

            @if(auth()->user()->is_admin)
                <a href="{{ url('/dashboard') }}">DASHBOARD</a>
            @endif
        @else
            <a href="{{ url('/login') }}">LOGIN</a>
            <a href="{{ url('/register') }}">DAFTAR</a>
        @endauth
    </nav>
</header>

<div class="ticker">
    <div class="ticker-track">
        <span>100% SKATE CULTURE</span><span>★</span>
        <span>BUILT FOR THE STREETS</span><span>★</span>
        <span>RIDE YOUR OWN WAY</span><span>★</span>
        <span>SKATE / STREETWEAR / LIFESTYLE</span><span>★</span>
        <span>100% SKATE CULTURE</span><span>★</span>
        <span>BUILT FOR THE STREETS</span><span>★</span>
        <span>RIDE YOUR OWN WAY</span><span>★</span>
        <span>SKATE / STREETWEAR / LIFESTYLE</span><span>★</span>
    </div>
</div>

@if(session('success'))
    <div class="notice">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="notice error">{{ session('error') }}</div>
@endif

<section class="hero">
    <div class="hero-content">
        <span class="eyebrow">INDEPENDENT SKATE & STREETWEAR</span>
        <h1>BUILT FOR<br>THE <span>STREETS.</span></h1>
        <p>
            More than just skateboarding. It's a lifestyle.
            THARSGOOD hadir untuk kamu yang menjadikan skateboarding
            sebagai bagian dari identitas dan kehidupan sehari-hari.
        </p>

        <div class="actions">
            @auth
                <a href="#produk" class="btn">EXPLORE THE SHOP ↗</a>
                <a href="{{ route('cart.index') }}" class="btn btn-outline">MY CART</a>
            @else
                <a href="{{ url('/login') }}" class="btn">MEMBER LOGIN ↗</a>
                <a href="{{ url('/register') }}" class="btn btn-outline">JOIN THARSGOOD</a>
            @endauth
        </div>
    </div>
</section>

<div class="container">

    <section class="section" id="about">
        <div class="intro-grid">
            <div class="intro-text">
                <div class="section-label">ABOUT THARSGOOD / 01</div>
                <h2>MORE THAN<br>A <span>SKATE SHOP.</span></h2>
                <p>
                    THARSGOOD adalah skateshop yang membawa semangat
                    skateboard dan streetwear ke dalam satu tempat.
                </p>
                <p>
                    Kami percaya skateboard bukan sekadar olahraga,
                    tetapi juga bagian dari budaya, kreativitas,
                    dan kebebasan berekspresi.
                </p>
                <p>Built for those who live and breathe skate culture.</p>
            </div>
            <div class="intro-image"></div>
        </div>
    </section>

    <section class="section" id="culture">
        <div class="section-heading">
            <div>
                <div class="section-label">OUR IDENTITY / 02</div>
                <h2 class="section-title">THE STREET CULTURE</h2>
            </div>
        </div>

        <div class="values">
            <div class="value">
                <h3>01. FREEDOM</h3>
                <p>Bebas mengekspresikan diri melalui skateboard, gaya berpakaian, dan kreativitas.</p>
            </div>
            <div class="value">
                <h3>02. COMMUNITY</h3>
                <p>Skateboarding menyatukan orang-orang dengan semangat dan minat yang sama.</p>
            </div>
            <div class="value">
                <h3>03. LIFESTYLE</h3>
                <p>Lebih dari sekadar aktivitas. Skateboarding adalah bagian dari kehidupan.</p>
            </div>
        </div>
    </section>

    @guest
        <section class="member-banner">
            <div>
                <span class="eyebrow">BECOME A MEMBER</span>
                <h2>JOIN THE<br>THARSGOOD COMMUNITY.</h2>
                <p>
                    Buat akun THARSGOOD untuk membuka katalog produk,
                    melihat koleksi, berbelanja, dan mengakses fitur pemesanan.
                </p>
                <div class="actions">
                    <a href="{{ url('/register') }}" class="btn">CREATE ACCOUNT ↗</a>
                    <a href="{{ url('/login') }}" class="btn btn-outline">LOGIN</a>
                </div>
            </div>
        </section>
    @endguest

</div>

@auth
    <section class="product-area" id="kategori">
        <div class="container">
            <section class="section">
                <div class="section-heading">
                    <div>
                        <div class="section-label">FIND YOUR STYLE / 03</div>
                        <h2 class="section-title">SHOP BY CATEGORY</h2>
                    </div>
                </div>

                <div class="category-grid">
                    @forelse($categories as $category)
                        <a href="{{ url('/') }}?kategori={{ $category->id }}#produk"
                           class="category-card">

                            @if($category->products->first()?->image)
                                <img
                                    src="{{ asset('storage/' . $category->products->first()->image) }}"
                                    alt="{{ $category->name }}">
                            @else
                                <img
                                    src="https://images.unsplash.com/photo-1520045892732-304bc3ac5d8e?w=800"
                                    alt="{{ $category->name }}">
                            @endif

                            <h3>{{ $category->name }}</h3>
                        </a>
                    @empty
                        <div class="empty">Belum ada kategori produk.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </section>

    <section class="product-area" id="produk">
        <div class="container">
            <section class="section">
                <div class="section-heading">
                    <div>
                        <div class="section-label">THE LATEST DROP / 04</div>
                        <h2 class="section-title">
                            @if(request('q'))
                                SEARCH RESULTS
                            @elseif(request('kategori'))
                                CATEGORY PRODUCTS
                            @else
                                LATEST PRODUCTS
                            @endif
                        </h2>
                    </div>
                    <a href="{{ url('/') }}" class="section-label">VIEW ALL ↗</a>
                </div>

                <form action="{{ url('/') }}" method="GET" style="margin-bottom:25px; display:flex; gap:10px;">
                    <input type="text" name="q" value="{{ request('q') }}"
                        placeholder="Cari produk..."
                        style="flex:1; padding:13px; border:1px solid #bbb;">
                    <button type="submit" class="btn" style="cursor:pointer;">SEARCH</button>
                </form>

                <div class="product-grid">
                    @forelse($products as $product)
                        <article class="product-card">
                            <div class="product-image">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                @else
                                    <div class="no-image">THARSGOOD</div>
                                @endif
                            </div>

                            <div class="product-info">
                                <small>{{ $product->category->name ?? 'SKATE GOODS' }}</small>
                                <h3>{{ $product->name }}</h3>

                                <div class="price">
                                    Rp {{ number_format((float)$product->price, 0, ',', '.') }}
                                </div>

                                <div class="stock">STOCK: {{ $product->stock }}</div>

                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="product-button"
                                        {{ $product->stock < 1 ? 'disabled' : '' }}>
                                        {{ $product->stock < 1 ? 'OUT OF STOCK' : 'ADD TO CART +' }}
                                    </button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="empty">
                            <h3>NO PRODUCTS FOUND.</h3>
                            <p>Belum ada produk yang tersedia.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </section>
@endauth

<footer>
    <div class="footer-inner">
        <div>
            <div class="logo">THARS<span>GOOD.</span></div>
            <div class="footer-copy">INDEPENDENT SKATE & STREETWEAR STORE</div>
        </div>
        <div class="footer-slogan">BUILT FOR THE STREETS.</div>
        <div class="footer-copy">© 2026 THARSGOOD. ALL RIGHTS RESERVED.</div>
    </div>
</footer>

</body>
</html>
