<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seacrest Indonesia - Sewa Alat Selam</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: #ffffff;
        }

        /* --- NAVBAR --- */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 50px;
            background: white;
        }

        .navbar-left .logo img {
            height: 50px;
        }

        .navbar-center {
            flex: 1;
            max-width: 500px;
            margin: 0 40px;
        }

        .search-container {
            position: relative;
            width: 100%;
        }

        .search-input {
            width: 100%;
            padding: 10px 20px 10px 45px; /* Spasi kiri ditambah untuk ikon */
            border: 2px solid #000;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
        }

        /* Ikon Search di Navbar */
        .search-icon-svg {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            color: #666;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        /* Ikon Keranjang */
        .cart-icon-svg {
            width: 24px;
            height: 24px;
            cursor: pointer;
            color: #000;
            transition: 0.3s;
        }
        
        .cart-icon-svg:hover { color: #1a7f64; }

        .login-link {
            text-decoration: none;
            color: black;
            font-weight: 800;
            font-size: 14px;
        }

        .contact-button {
            background: black;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 800;
            font-size: 14px;
        }

        /* --- HERO SECTION --- */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .hero-banner {
            background: linear-gradient(135deg, rgba(13, 86, 64, 0.50) 0%, rgba(26, 127, 100, 0.50) 100%), 
                        url('/images/lamun-background.jpg'); 
            background-size: cover;
            background-position: center;
            border-radius: 20px;
            min-height: 450px;
            position: relative;
            padding: 60px 80px;
            color: white;
            overflow: visible; 
            margin-bottom: 50px;
        }

        .hero-text {
            max-width: 600px;
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 48px;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .hero-description {
            font-size: 18px;
            line-height: 1.5;
            opacity: 0.9;
        }

        /* --- DUGONG OVERLAP --- */
        .dugong-image {
            position: absolute;
            right: 20px;
            top: -40px; 
            width: 450px;
            z-index: 10;
        }

        .dugong-image img {
            width: 100%;
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.3));
        }

        /* --- FLOATING SEARCH FORM --- */
        .search-form-wrapper {
            position: absolute;
            bottom: -40px;
            left: 50%;
            transform: translateX(-50%);
            width: 95%;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            z-index: 5;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr) 200px;
            gap: 15px;
            align-items: flex-end;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 8px;
            color: #333;
        }

        .input-with-icon {
            display: flex;
            align-items: center;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 8px 12px;
            gap: 10px;
        }

        .form-icon-svg {
            width: 18px;
            height: 18px;
            color: #666;
        }

        .input-with-icon input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 14px;
        }

        .btn-search {
            background: #052c16;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: 0.3s;
        }
        
        .btn-search:hover { background: #0d4a2d; }

        /* --- CATALOG --- */
        /* Update bagian ini agar katalog tidak tertutup form floating */
        .catalog-section {
            max-width: 1400px;
            margin: 100px auto 60px; /* Margin atas ditambah jadi 100px */
            padding: 0 50px;
            position: relative;
            z-index: 1; /* Pastikan di bawah navbar tapi di atas background */
        }

        .catalog-title {
            font-size: 40px;
            font-weight: 700;
            color: #000;
            margin-bottom: 30px;
            text-align: center;
        }

        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            position: relative;
            z-index: 10; /* Memberikan prioritas klik pada grid produk */
        }

        /* Tambahkan ini agar link membungkus dengan benar secara block */
        .product-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .product-image {
            width: 100%;
            height: 250px;
            background-color: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info {
            padding: 20px;
        }

        .product-name {
            font-size: 22px;
            font-weight: 700;
            color: #000;
            margin-bottom: 10px;
        }

        .product-price {
            font-size: 24px;
            font-weight: 700;
            color: #1a7f64;
        }

        .price-period {
            font-size: 16px;
            font-weight: 400;
            color: #666;
        }

        /* --- RESPONSIVE MEDIA QUERIES --- */

        /* Tablet (Layar di bawah 1024px) */
        @media (max-width: 1024px) {
            .navbar { padding: 15px 20px; }
            .navbar-center { margin: 0 15px; }
            
            .hero-banner { padding: 40px; margin-bottom: 180px; }
            .hero-title { font-size: 36px; }
            .dugong-image { width: 300px; right: 0; }

            .form-grid {
                grid-template-columns: 1fr 1fr;
            }
            .btn-search { grid-column: span 2; }
            
            .catalog-grid { grid-template-columns: repeat(2, 1fr); }
        }

        /* Smartphone (Layar di bawah 768px) */
        @media (max-width: 768px) {
            .navbar { flex-wrap: wrap; gap: 15px; justify-content: center; }
            .navbar-center { order: 3; max-width: 100%; margin: 0; }
            .navbar-right { gap: 15px; }

            .hero-banner { padding: 30px; text-align: center; margin-bottom: 320px; }
            .hero-text { margin: 0 auto; }
            .hero-title { font-size: 28px; }
            .dugong-image { position: relative; width: 80%; margin: 20px auto 0; top: 0; right: 0; }

            .search-form-wrapper { width: 95%; bottom: -300px; }
            .form-grid { grid-template-columns: 1fr; }
            .btn-search { grid-column: span 1; }

            .catalog-title { text-align: center; font-size: 28px; }
        }

        /* Smartphone Kecil (Layar di bawah 480px) */
        @media (max-width: 480px) {
            .catalog-grid { grid-template-columns: 1fr; }
            .contact-button { padding: 8px 15px; font-size: 12px; }
            .hero-title { font-size: 24px; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="navbar-left">
            <a href="/" class="logo"><img src="/images/logo-seacrest.png" alt="Seacrest Logo"></a>
        </div>
        <div class="navbar-center">
            <div class="search-container">
                <svg class="search-icon-svg" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" class="search-input" placeholder="Cari Alat">
            </div>
        </div>
        <div class="navbar-right">
            <a href="{{ route('cart.index') }}" style="position: relative; text-decoration: none;">
                <svg class="cart-icon-svg" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                @if(session('cart') && count(session('cart')) > 0)
                    <span style="position: absolute; top: -5px; right: -10px; background: #ef4444; color: white; border-radius: 50%; padding: 2px 6px; font-size: 10px; font-weight: bold;">
                        {{ count(session('cart')) }}
                    </span>
                @endif
            </a>
            <a href="#" class="login-link">LOGIN</a>
            <a href="#" class="contact-button">CONTACT US</a>
        </div>
    </nav>

    <div class="container">
        <section class="hero-banner">
            <div class="hero-text">
                <h1 class="hero-title">SEWA ALAT SELAM<br>SEACREST INDONESIA</h1>
                <p class="hero-description">
                    Ingin mengumpulkan data terkait kelautan tetapi memiliki keterbatasan alat? Kami punya solusinya untuk Anda!
                </p>
            </div>

            <div class="dugong-image">
                <img src="/images/dugong.jpg" alt="Dugong">
            </div>

            <div class="search-form-wrapper">
                <form action="{{ route('rental.search') }}" method="GET">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Tanggal Mulai</label>
                            <div class="input-with-icon">
                                <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ session('rental_start') ? \Carbon\Carbon::parse(session('rental_start'))->format('Y-m-d') : '' }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Waktu Mulai</label>
                            <div class="input-with-icon">
                                <input type="time" name="waktu_mulai" value="{{ session('rental_start_time') }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Selesai</label>
                            <div class="input-with-icon">
                                <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ session('rental_start') ? \Carbon\Carbon::parse(session('rental_start'))->format('Y-m-d') : '' }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Waktu Selesai</label>
                            <div class="input-with-icon">
                                <input type="time" name="waktu_selesai" value="{{ session('rental_end_time') }}" required>
                            </div>
                        </div>
                        <button type="submit" class="btn-search">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            Cari Alat
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <section class="catalog-section">
            <h2 class="catalog-title">Our Best Gears</h2>
            <div class="catalog-grid">
                @forelse($products as $product)
                    <a href="{{ route('product.show', $product->id) }}" class="product-link">
                        <div class="product-card">
                            <div class="product-image">
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                    alt="{{ $product->nama_alat }}"
                                    onerror="this.src='https://placehold.co/400x400?text=No+Image'">
                            </div>
                            <div class="product-info">
                                <h3 class="product-name">{{ $product->nama_alat }}</h3>
                                <p class="product-price">
                                    Rp {{ number_format($product->variants->min('harga_per_hari'), 0, ',', '.') }} 
                                    <span class="price-period">/hari</span>
                                </p>
                            </div>
                        </div>
                    </a>
                @empty
                    @endforelse
            </div>
        </section>
    </div>

    <script>
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('tanggal_mulai').setAttribute('min', today);
        document.getElementById('tanggal_selesai').setAttribute('min', today);

        document.getElementById('tanggal_mulai').addEventListener('change', function() {
            const tanggalMulai = this.value;
            document.getElementById('tanggal_selesai').setAttribute('min', tanggalMulai);
        });
    </script>
</body>
</html>