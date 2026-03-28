<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Alat Tersedia - Seacrest</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        body { background-color: #ffffff; 
            /* Supaya konten tidak tertutup navbar */
            padding-top: 80px; 
        }

        /* --- NAVBAR (Sama dengan Home) --- */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 50px;
            background: white;
            position: fixed; /* Membuatnya tetap di layar */
            top: 0;         /* Nempel di paling atas */
            left: 0;        /* Nempel di kiri */
            right: 0;       /* Nempel di kanan */
            z-index: 1000;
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 60px;
        }
        
/* --- HERO BANNER (DALAM CONTAINER) --- */
        .hero-banner {
            background: linear-gradient(135deg, rgba(13, 86, 64, 0.32) 0%, rgba(26, 127, 100, 0.4) 100%), 
                        url('/images/lamun-background.jpg'); 
            background-size: cover;
            background-position: center;
            border-radius: 20px;
            min-height: 350px;
            position: relative;
            margin-top: 20px;
            margin-bottom: 50px;
            display: flex;             /* Mengaktifkan Flexbox */
            align-items: center;       /* Vertikal Center */
            justify-content: center;    /* Horizontal Center */
            color: white;
            overflow: hidden;
        }

        .back-button {
            position: absolute;
            top: 10px;
            left: 30px;
            color: white;
            text-decoration: none;
            font-size: 50px;
            font-weight: bold;
            z-index: 10;
        }

        /* --- RENTANG WAKTU DI TENAH --- */
        .trip-container {
            display: flex;
            align-items: center;
            justify-content: center;
            top: -30px;
            gap: 40px;
            width: 100%;
            position: relative;
            padding: 30px 0;
        }

        /* .trip-container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 10%;
            right: 10%;
            height: 2px;
            background-color: rgba(255, 255, 255, 0.8); /* Warna putih semi transparan 
        } */

        /* Garis Bawah */
        .change-date-btn {
            position: absolute;
            bottom: -50px; /* Posisi di bawah trip-container */
            left: 50%;
            transform: translateX(-50%);
            background-color: white;
            color: #0d5640; /* Warna hijau gelap seacrest */
            text-decoration: none;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            z-index: 20;
        }

        .change-date-btn:hover {
            background-color: #f0f0f0;
            transform: translateX(-50%) translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.3);
        }

        .trip-point { text-align: center; }

        .trip-point h2 {
            font-size: 100px; /* Ukuran tanggal besar */
            font-weight: 800;
            margin: 0;
            line-height: 1;
        }

        .trip-point p {
            font-size: 20px;
            font-weight: 600;
            margin-top: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
        }

        .trip-line-container {
            display: flex;
            align-items: center;
            width: 450px; /* Panjang garis */
        }

        .line {
            height: 3px;
            background: rgb(255, 255, 255);
            flex-grow: 1;
        }

        .dugong-icon-wrapper {
            background: none;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: 3px solid #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .dugong-img {
            width: 85%;
            height: 85%;
            object-fit: contain; /* Gambar akan menyesuaikan tanpa terpotong */
        }

        .catalog-section {
            max-width: 1400px;
            margin: 45px auto 60px; /* Margin atas ditambah jadi 100px */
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
            width: 150px; /* Panjang garis */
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

        .product-link { text-decoration: none; color: inherit; display: block; }

        /* --- PRODUCT CARD (IDENTIK DENGAN HOME) --- */
        .product-card {
            background: #ececec;
            border-radius: 15px;
            overflow: hidden;
            /* box-shadow: 0 4px 15px rgba(0,0,0,0.1); */
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            display: flex;
            flex-direction: column;
            /* border: 2px solid #000; */
        }

        .product-card:hover {
            transform: translateY(-5px);
            /* box-shadow: 0 8px 25px rgba(0,0,0,0.15); */
        }

        .out-badge {
            position: absolute;
            /* Teknik Center Presisi */
            top: 15px;
            left: 15px;
            /* transform: translate(-50%, -50%); */
            
            /* Warna & Tampilan */
            background-color: #120101; 
            color: #ffffff;
            padding: 9px 12px;
            
            /* Tipografi */
            font-weight: 900;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            line-height: 1;      /* Menghilangkan spasi antar baris yang menggeser teks */
            text-align: center;
            white-space: nowrap; /* Mencegah teks tertekuk ke bawah */
            
            /* Bersih & Tajam */
            border: none;
            border-radius: 4px;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .product-info { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; }

        .product-name {
            font-size: 20px;
            font-weight: 700;
            color: #000;
            margin-bottom: 12px;
            text-transform: capitalize;
        }

        /* --- KOTAK VARIAN (TAMBAHAN BARU) --- */
        .variant-list {
            display: flex;
            gap: 6px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .variant-item {
            min-width: 32px;
            height: 32px;
            border: 1.5px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 800;
            color: #000;
            background: #ececec;
            padding: 0 4px;
        }

        .variant-empty {
            border-color: #ddd;
            color: #ddd;
            text-decoration: line-through;
            background: #ececec;
        }

        .product-image {
            position: relative;
            width: 100%;
            aspect-ratio: 1 / 1; /* Memastikan kotak sempurna */
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            background-color: #f3f4f6;
            /* border-bottom: 2px solid #000; */
        }

        /* Supaya gambar tidak mendorong badge */
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        /* --- HARGA (STYLE HOME) --- */
        .product-price {
            font-size: 19px;
            font-weight: 700;
            /* color: #1a7f64; */
            color: #000;
            margin-top: auto; /* Memaksa harga di paling bawah */
        }

        .price-period {
            font-size: 14px;
            font-weight: 400;
            color: #666;
        }

        /* Responsive */
        @media (max-width: 1024px) { .catalog-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 600px) { .catalog-grid { grid-template-columns: 1fr; } }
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
                <input type="text" id="search-product" class="search-input" placeholder="Cari Alat">
            </div>
        </div>
        <div class="navbar-right">
            <a href="{{ route('cart.index') }}" class="cart-wrapper">
                <svg class="cart-icon-svg" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                
                {{-- Logika Badge: Hanya muncul jika keranjang tidak kosong --}}
                @if(session('cart') && count(session('cart')) > 0)
                    <span class="cart-badge">{{ count(session('cart')) }}</span>
                @endif
            </a>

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
        <div class="hero-banner">
            <div class="trip-container">
                <div class="trip-point">
                    <h2>{{ \Carbon\Carbon::parse($start)->format('d') }}</h2>
                    <p>{{ \Carbon\Carbon::parse($start)->format('M Y') }}</p>
                </div>

                <div class="trip-line-container">
                    <div class="line"></div>
                    <div class="dugong-icon-wrapper">
                        <img src="/images/dugong-icon.png" alt="Dugong" class="dugong-img">
                    </div>
                    <div class="line"></div>
                </div>

                <div class="trip-point">
                    <h2>{{ \Carbon\Carbon::parse($end)->format('d') }}</h2>
                    <p>{{ \Carbon\Carbon::parse($end)->format('M Y') }}</p>
                </div>
                <a href="{{ route('home', ['tanggal_mulai' => $start, 'tanggal_selesai' => $end]) }}" class="change-date-btn">Ingin mengganti tanggal?</a>
            </div>
        </div>
        <section class="catalog-section">
            <h2 class="catalog-title">Choose Your Gears</h2>
            <div class="catalog-grid">
                @forelse($products->sortBy(function($product) {
                    return $product->variants->sum(fn($v) => $v->ketersediaanStok()) <= 0;
                }) as $product)

                    @php
                        // Hitung ulang stok untuk logika di dalam loop
                        $totalStokTersedia = $product->variants->sum(fn($v) => $v->ketersediaanStok());
                        $isHabis = $totalStokTersedia <= 0;
                    @endphp

                    <a href="{{ $isHabis ? '#' : route('product.detail', ['id' => $product->id, 'start' => $start, 'end' => $end]) }}" 
                    class="product-link {{ $isHabis ? 'link-disabled' : '' }}">
                        
                        <div class="product-card {{ $isHabis ? 'card-disabled' : '' }}">
                            <div class="product-image">
                                @if($isHabis)
                                    {{-- Badge dengan warna merah solid --}}
                                    <div class="out-badge">STOK HABIS</div>

                                @endif
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                    style="{{ $isHabis ? 'filter: grayscale(1); opacity: 0.8;' : '' }}"
                                    onerror="this.src='https://placehold.co/400x400?text=No+Image'">
                            </div>

                            <div class="product-info">
                                <h3 class="product-name">{{ $product->nama_alat }}</h3>

                                <div class="variant-list">
                                    @foreach($product->variants as $variant)
                                        @php
                                            $sisa = $variant->ketersediaanStok(); 
                                        @endphp
                                        <div class="variant-item {{ $sisa <= 0 ? 'variant-empty' : '' }}">
                                            {{ $variant->size ?? $variant->nama_varian }}
                                        </div>
                                    @endforeach
                                </div>

                                <p class="product-price">
                                    @php
                                        $minHarga = $product->variants->min('harga_per_hari');
                                        $maxHarga = $product->variants->max('harga_per_hari');
                                    @endphp

                                    @if($minHarga == $maxHarga)
                                        {{-- Jika semua harga sama, tampilkan satu harga saja --}}
                                        Rp {{ number_format($minHarga, 0, ',', '.') }}
                                    @else
                                        {{-- Jika ada perbedaan harga, tampilkan rentang --}}
                                        Rp {{ number_format($minHarga, 0, ',', '.') }} - {{ number_format($maxHarga, 0, ',', '.') }}
                                    @endif
                                    
                                    <span class="price-period">/hari</span>
                                </p>
                            </div>
                        </div>
                    </a>
                @empty
                    <div style="grid-column: span 4; text-align: center; padding: 50px;">
                        <p>Maaf, alat tidak tersedia pada tanggal tersebut.</p>
                    </div>
                @endforelse
            </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search-product');
        const productContainer = document.getElementById('product-display-container'); // Pastikan ID ini sesuai dengan pembungkus daftar produkmu

        let timeout = null;

        searchInput.addEventListener('keyup', function() {
            clearTimeout(timeout);
            const query = this.value;

            // Tunggu 300ms setelah user berhenti mengetik baru kirim request
            timeout = setTimeout(function() {
                fetch(`{{ route('products.search') }}?query=${query}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(data => {
                    // Ganti isi container produk dengan hasil pencarian
                    productContainer.innerHTML = data;
                })
                .catch(error => console.error('Error:', error));
            }, 300);
        });
    });
    </script>
</body>
</html>
