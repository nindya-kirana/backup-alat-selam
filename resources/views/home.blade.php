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
            background: none;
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

        .cart-wrapper {
            position: relative;
            display: inline-block;
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -10px;
            background-color: #ef4444; /* Merah */
            color: white;
            font-size: 11px;
            font-weight: bold;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white; /* Supaya terlihat terpisah dari ikon */
        }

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
        /* --- DUGONG OVERLAP --- */
        .dugong-image {
            position: absolute;
            right: 35px;
            top: -43px; /* Diatur agar badan dugong turun melewati batas banner */
            width: 480px;
            z-index: 30; /* Nilai z-index HARUS lebih tinggi dari search-form-wrapper */
            pointer-events: none; /* Agar klik tetap bisa menembus gambar jika form tertutup */
        }

        .dugong-image img {
            width: 100%;
            /* Filter shadow agar terlihat lebih menyatu */
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2));
        }

        /* --- FLOATING SEARCH FORM --- */
        .search-form-wrapper {
            position: absolute;
            bottom: -50px; 
            left: 50%;
            transform: translateX(-50%);
            width: 85%; 
            max-width: 1000px; 
            background: white;
            padding: 30px 40px; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            z-index: 20; /* Nilai z-index lebih rendah dari dugong */
        }

        .form-grid {
            display: grid;
            /* Pembagian kolom: Tanggal (2x), Tombol (1x) */
            grid-template-columns: 1.5fr 1.5fr 1fr; 
            gap: 25px;
            align-items: flex-end;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            font-size: 15px; /* Label lebih besar */
            margin-bottom: 10px;
            color: #052c16;
        }

        .input-with-icon {
            display: flex;
            align-items: center;
            border: 1.5px solid #080908;
            border-radius: 12px; /* Rounded halus untuk input */
            padding: 12px 15px;
            background-color: #ffffff;
            transition: border-color 0.7s;
        }

        .input-with-icon:focus-within {
            border-color: #010e07;
        }

        .input-with-icon input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 16px;
            font-weight: 500;
            color: #070606;
        }

        .btn-search {
            background: #010f07;
            color: white;
            border: none;
            padding: 0 30px;
            height: 52px; /* Tinggi disamakan dengan input */
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-search:hover {
            background: #010f08;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(5, 44, 22, 0.3);
        }

        /* Penyesuaian Responsif untuk Tablet/HP */
        @media (max-width: 768px) {
            .search-form-wrapper {
                width: 90%;
                bottom: -180px; /* Memberi ruang karena form akan menumpuk ke bawah */
                padding: 20px;
            }
            
            .form-grid {
                grid-template-columns: 1fr; /* Jadi satu kolom di HP */
                gap: 15px;
            }
            
            .btn-search {
                width: 100%;
            }
        }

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
            /* Menggunakan font Serif agar mirip dengan gambar */
            font-family: 'Times New Roman', Times, serif; 
            font-size: 42px;
            font-weight: 500; /* Tidak terlalu tebal agar terlihat elegan */
            color: #333;
            margin-bottom: 10px; /* Jarak ke garis bawah */
            text-align: center;
            position: relative;
            display: block;
        }

        /* Membuat garis bawah tipis */
        .catalog-title::after {
            content: "";
            display: block;
            width: 80px; /* Panjang garis */
            height: 1.5px; /* Ketebalan garis */
            background-color: #666; /* Warna garis */
            margin: 15px auto 40px; /* 15px jarak dari tulisan, 40px jarak ke konten bawah */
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
            background: #ececec;
            border-radius: 15px;
            overflow: hidden;
            /* box-shadow: 0 4px 15px rgba(0,0,0,0.1); */
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-5px);
            /* box-shadow: 0 8px 25px rgba(0,0,0,0.15); */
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
            font-size: 20px;
            font-weight: 700;
            /* color: #1a7f64; */
            color: #000;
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
        <!-- <div class="navbar-center">
            <div class="search-container">
                <svg class="search-icon-svg" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" class="search-input" placeholder="Cari Alat">
            </div>
        </div> -->
        <div class="navbar-right">
            <!-- <a href="{{ route('cart.index') }}" class="cart-wrapper">
                <svg class="cart-icon-svg" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                
                {{-- Logika Badge: Hanya muncul jika keranjang tidak kosong --}}
                @if(session('cart') && count(session('cart')) > 0)
                    <span class="cart-badge">{{ count(session('cart')) }}</span>
                @endif
            </a> -->

            @guest
                <a href="{{ route('login') }}" class="login-link">LOGIN</a>
            @else
                <span style="font-weight: 800; font-size: 14px;">HI, {{ strtoupper(Auth::user()->name) }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="login-link" style="background:none; border:none; cursor:pointer; padding:0; margin-left:15px; font-family:inherit; font-size:14px; font-weight:800; color: #b91c1c;">
                        LOGOUT
                    </button>
                </form>
            @endguest
            
            <a href="https://wa.me/6285975290558?text={{ rawurlencode('Halo Admin Seacrest, saya ingin bertanya tentang...') }}" 
                class="contact-button" 
                target="_blank">
                CONTACT US
            </a>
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
                                <input type="date" name="tanggal_mulai" id="tanggal_mulai" 
                                    value="{{ $start ?? (session('rental_start') ? \Carbon\Carbon::parse(session('rental_start'))->format('Y-m-d') : '') }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Tanggal Selesai</label>
                            <div class="input-with-icon">
                                <input type="date" name="tanggal_selesai" id="tanggal_selesai" 
                                    value="{{ $end ?? (session('rental_end') ? \Carbon\Carbon::parse(session('rental_end'))->format('Y-m-d') : '') }}" required>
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
                    <div class="product-card">
                        <div class="product-image">
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                alt="{{ $product->nama_alat }}"
                                onerror="this.src='https://placehold.co/400x400?text=No+Image'">
                        </div>
                        <div class="product-info">
                            <h3 class="product-name">{{ $product->nama_alat }}</h3>
                            <p class="product-price">
                                @php
                                    $minHarga = $product->variants->min('harga_per_hari');
                                    $maxHarga = $product->variants->max('harga_per_hari');
                                @endphp

                                <span class="price-wrapper">
                                    <span class="price-amount">
                                        @if($minHarga == $maxHarga)
                                            Rp {{ number_format($minHarga, 0, ',', '.') }}
                                        @else
                                            Rp {{ number_format($minHarga, 0, ',', '.') }} - {{ number_format($maxHarga, 0, ',', '.') }}
                                        @endif
                                    </span>
                                    <span class="price-period">/hari</span>
                                </span>
                            </p>
                        </div>
                    </div>
                @empty
                    @endforelse
            </div>
        </section>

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

</section>

        @include('footer')

    </div> <script>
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
</html>