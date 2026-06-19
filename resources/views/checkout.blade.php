<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Seacrest</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800;900&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #fff;
            overflow-x: hidden;
        }

        /* --- NAVBAR --- */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 50px;
            background: white;
            border-bottom: 1px solid #eee;
        }

        .logo img {
            height: 40px;
        }

        .search-container {
            flex: 1;
            max-width: 500px;
            margin: 0 50px;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 10px 20px 10px 45px;
            border: 2.2px solid #003d2b;
            border-radius: 30px;
            font-size: 16px;
            outline: none;
            font-weight: 600;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 25px;
            font-weight: 800;
            font-size: 13px;
            letter-spacing: 1px;
        }

        .btn-contact {
            background: #000;
            color: #fff;
            padding: 10px 22px;
            border-radius: 25px;
            text-decoration: none;
        }

        /* --- LAYOUT --- */
        .checkout-container {
            display: flex;
            min-height: calc(100vh - 75px);
        }

        /* Bagian Kiri: Form */
        .form-section {
            flex: 1;
            padding: 60px 80px;
        }

        .page-title {
            font-size: 90px;
            font-weight: 900;
            color: #003d2b;
            margin-bottom: 45px;
            letter-spacing: -3px;
            top: -50px;
            position: relative;
        }

        .section-subtitle {
            font-size: 24px;
            font-weight: 900;
            color: #003d2b;
            border-bottom: 4px;
            display: inline-block;
            padding-bottom: 5px;
            margin-bottom: 35px;
            top: -80px;
            position: relative;
        }

        .form-group {
            margin-bottom: 25px;
            top: -80px;
            position: relative;
        }

        label {
            display: block;
            font-weight: 800;
            color: #003d2b;
            margin-bottom: 12px;
            font-size: 18px;
        }

        label span {
            color: #aaa;
            font-weight: 400;
            margin-left: 5px;
        }

        .input-field {
            width: 100%;
            padding: 16px 28px;
            border: 2.2px solid #003d2b;
            border-radius: 50px;
            font-size: 16px;
            outline: none;
            font-weight: 600;
        }

        .upload-box {
            width: 100%;
            height: 180px;
            border: 2.2px dashed #003d2b;
            border-radius: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            background: #fcfcfc;
        }

        .upload-box input[type="file"] {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        /* Bagian Kanan: Summary */
        .summary-section {
            flex: 0.85;
            background-color: #EBEBEB;
            padding: 50px 65px;
        }

        .summary-title {
            font-size: 24px;
            font-weight: 900;
            margin-bottom: 30px;
            color: #000;
            text-transform: uppercase;
        }

        /* --- DURASI STYLE --- */
        .duration-container {
            background: #fff;
            padding: 15px 30px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .date-box {
            text-align: center;
            min-width: 80px;
        }

        .date-box .day {
            font-size: 30px;
            font-weight: 800;
            line-height: 1;
            color: #000;
        }

        .date-box .month {
            font-size: 10px;
            font-weight: 700;
            color: #000;
            margin-top: 5px;
            text-transform: uppercase;
        }

        .timeline-wrapper {
            flex-grow: 1;
            display: flex;
            align-items: center;
            position: relative;
            margin: 0 15px;
        }

        .timeline-line {
            flex-grow: 1;
            height: 0;
            border-top: 4px dashed #555;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .timeline-line::before,
        .timeline-line::after {
            content: '';
            position: absolute;
            width: 12px;
            height: 12px;
            background-color: #555;
            border-radius: 50%;
            top: -8px;
        }

        .timeline-line::before {
            left: 0;
        }

        .timeline-line::after {
            right: 0;
        }

        .duration-pill {
            background: #666;
            color: #fff;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 700;
        }

        /* --- ITEM CARD --- */
        .items-card {
            background: #fff;
            border-radius: 30px;
            padding: 5px 25px;
            margin-bottom: 30px;
        }

        .item-row {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 25px 0;
            position: relative;
        }

        .item-row:not(:last-child) {
            border-bottom: 1px solid #e0e0e0;
        }

        .item-img {
            width: 90px;
            height: 90px;
            border-radius: 18px;
            object-fit: cover;
            background: #f5f5f5;
        }

        .item-details h3 {
            font-size: 20px;
            font-weight: 800;
            color: #000;
            margin-bottom: 4px;
        }

        .item-details p {
            font-size: 14px;
            color: #666;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .item-details .price-qty {
            font-size: 16px;
            font-weight: 800;
            color: #000;
        }

        .item-total-price {
            position: absolute;
            right: 0;
            bottom: 30px;
            font-size: 20px;
            font-weight: 900;
            color: #000;
        }

        /* Footer Summary */
        .summary-footer {
            padding: 0 5px;
        }

        .footer-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-weight: 800;
            font-size: 20px;
            color: #000;
        }

        .grand-total-amount {
            font-size: 48px;
            font-weight: 900;
            text-align: right;
            margin-top: 15px;
            color: #000;
            letter-spacing: -2px;
        }

        .divider {
            border-top: 2px solid #000;
            margin: 20px 0;
        }

        .btn-submit {
            width: 100%;
            background: #000;
            color: #fff;
            padding: 22px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 900;
            border: none;
            cursor: pointer;
            margin-top: 35px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        @media (max-width: 992px) {
            .checkout-container {
                flex-direction: column;
            }

            .form-section,
            .summary-section {
                padding: 40px 25px;
            }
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

        /* --- INVOICE CAPTURE --- */
        .invoice-popup {
            background: #0a0909;
            padding: 20px;
            font-family: 'Courier New', monospace;
            color: #000;
            width: 350px;
            margin: auto;
        }

        .inv-header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .inv-table {
            width: 100%;
            margin-bottom: 15px;
        }

        .inv-total {
            border-top: 2px dashed #000;
            padding-top: 10px;
            font-weight: bold;
            font-size: 18px;
            display: flex;
            justify-content: space-between;
        }

        .invoice-paper {
            background: #ececec;
            width: 380px;
            padding: 40px 30px;
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            color: #000;
        }
        /* Efek Gerigi */
        .invoice-paper::before, .invoice-paper::after {
            content: "";
            position: absolute;
            left: 0;
            width: 100%;
            height: 10px;
            background-size: 20px 20px;
            background-repeat: repeat-x;
        }
        .invoice-paper::before {
            top: -10px;
            background-image: radial-gradient(circle at 10px 10px, transparent 10px, #fff 10px);
        }
        .invoice-paper::after {
            bottom: -10px;
            background-image: radial-gradient(circle at 10px 0px, transparent 10px, #fff 10px);
        }

        .inv-title { font-size: 42px; font-weight: 900; letter-spacing: -2px; margin-bottom: 5px; text-align: center; }
        .inv-dashed { border-top: 2px dashed #000; margin: 15px 0; }
        .inv-divider {
            border-top: 2px solid #000;
            margin: 10px 0;
            width: 100%;
        }
        .inv-info-row { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 4px; font-weight: 600; }
        .inv-header-table { display: flex; justify-content: space-between; font-weight: 900; background: #000; color: #fff; padding: 5px 10px; margin-top: 20px; }
        .inv-item { margin-top: 15px; }
        .inv-item-name { font-weight: 800; font-size: 15px; }
        .inv-item-sub { font-size: 12px; color: #333; display: flex; justify-content: space-between; margin-top: 2px; }
        .inv-total-section { margin-top: 20px; border-top: 4px double #000; padding-top: 10px; }
        .inv-total-row { display: flex; justify-content: space-between; font-weight: 900; font-size: 18px; margin-top: 5px; }
        .inv-footer { text-align: center; margin-top: 30px; }
        .inv-logo-small { width: 80px; margin-bottom: 10px; }
        .inv-barcode { width: 100%; height: 60px; background: url('https://bwipjs-api.metafloor.com/?bcid=code128&text=${encodeURIComponent(bookingCode)}&scale=2&rotate=N&includetext=false') no-repeat center; background-size: contain; margin-top: 10px; }
        .inv-booking-code { font-family: monospace; font-size: 14px; font-weight: bold; margin-top: 5px; }
        
        /* --- ATURAN SEWA STYLE --- */
        .rules-section {
            margin-top: -60px; /* Menyesuaikan dengan offset negatif form-group kamu */
            position: relative;
            color: #003d2b;
        }

        .rules-title {
            font-size: 24px;
            font-weight: 900;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .rule-item {
            margin-bottom: 25px;
        }

        .rule-item h3 {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }

        .rule-item p {
            font-size: 15px;
            line-height: 1.5;
            font-weight: 600;
            color: #1a5c4a;
            margin-left: 0;
        }

        .rule-list {
            list-style: none;
            margin-top: 8px;
        }

        .rule-list li {
            position: relative;
            padding-left: 20px;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .rule-list li::before {
            content: "•";
            position: absolute;
            left: 0;
            font-weight: bold;
        }

        .contact-info {
            margin-top: 30px;
            font-weight: 800;
        }

        .contact-info a {
            color: #003d2b;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 5px;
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

    <div class="checkout-container">
        <div class="form-section">
            <h1 class="page-title">CHECKOUT</h1>
            <h2 class="section-subtitle">INFORMASI PENYEWA</h2>

            <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Nama<span>*</span></label>
                    <input type="text" 
                        name="nama" 
                        id="form-nama" 
                        class="input-field" 
                        value="{{ auth()->check() ? auth()->user()->name : '' }}" 
                        {{ auth()->check() ? 'readonly' : '' }}
                        required>
                </div>

                <div class="form-group">
                    <label>Nomer Telepon<span>*</span></label>
                    <input type="tel" 
                        name="whatsapp" 
                        id="form-whatsapp" 
                        class="input-field" 
                        value="{{ auth()->check() ? auth()->user()->whatsapp : '' }}" 
                        required>
                </div>
            </form>
            <div class="rules-section">
                <h2 class="rules-title">ATURAN SEWA</h2>

                <div class="rule-item">
                    <h3>1. Lokasi Pengambilan Barang</h3>
                    <p>Penyewa wajib mengambil langsung alat selam yang telah dipesan di kantor SeaCrest pada alamat berikut:</p>
                    <p style="margin-top: 5px;"> Jl. Taman Puri II No.16 Blok B1, Padangsari, Kec. Banyumanik, Kota Semarang, Jawa Tengah 50267, Indonesia</p>
                </div>

                <div class="rule-item">
                    <h3>2. Jangka Waktu Sewa & Denda Keterlambatan</h3>
                    <p>Barang yang disewa wajib dikembalikan paling lambat 5 hari sejak tanggal pengambilan. Apabila barang tidak dikembalikan setelah melebihi jangka waktu tersebut, penyewa akan dikenakan denda sebesar Rp50.000,00 per hari</p>
                </div>

                <div class="rule-item">
                    <h3>3. Kelengkapan Administrasi Pengambilan Barang</h3>
                    <ul class="rule-list">
                        <li>Membawa bukti pemesanan (invoice) yang telah diunduh</li>
                        <li>Menyerahkan fotokopi tanda pengenal resmi (KTP) yang masih berlaku.</li>
                    </ul>
                </div>

                <div class="contact-info">
                    <span>Informasi & Konfirmasi Sewa:</span>
                    <a href="tel:+6281315606093">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M6.62 10.79a15.15 15.15 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.27 11.72 11.72 0 003.7.59 1 1 0 011 1v3.59a1 1 0 01-1 1A16 16 0 013 4a1 1 0 011-1h3.59a1 1 0 011 1 11.72 11.72 0 00.59 3.7 1 1 0 01-.27 1.11z"/></svg>
                        62 813-1560-6093
                    </a>
                </div>
            </div>
        </div>

        <div class="summary-section">
            <h2 class="summary-title">Ringkasan Sewa</h2>

            @php
                $start = \Carbon\Carbon::parse(session('rental_start'));
                $end = \Carbon\Carbon::parse(session('rental_end'));
                $days = $start->diffInDays($end) ?: 1;
                $totalPricePerDay = 0;
                $kode_booking = 'BK-' . strtoupper(Str::random(6));
            @endphp

            <div class="duration-container">
                <div class="date-box">
                    <div class="day">{{ $start->format('d') }}</div>
                    <div class="month">{{ $start->format('M Y') }}</div>
                </div>
                <div class="timeline-wrapper">
                    <div class="timeline-line">
                        <div class="duration-pill">{{ $days }} HARI</div>
                    </div>
                </div>
                <div class="date-box">
                    <div class="day">{{ $end->format('d') }}</div>
                    <div class="month">{{ $end->format('M Y') }}</div>
                </div>
            </div>

            <div class="items-card">
                @foreach($cart as $item)
                    @php
                        $sub = $item['price'] * $item['qty'];
                        $totalPricePerDay += $sub;
                    @endphp
                    <div class="item-row">
                        <img src="{{ asset('storage/' . $item['image']) }}" class="item-img">
                        <div class="item-details">
                            <h3>{{ $item['name'] }}</h3>
                            <p>Ukuran: {{ $item['size'] ?? 'One Size' }}</p>
                            <div class="price-qty">Rp {{ number_format($item['price'], 0, ',', '.') }} x {{ $item['qty'] }}</div>
                        </div>
                        <div class="item-total-price">Rp {{ number_format($sub, 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>

            <div class="summary-footer">
                <div class="footer-row">
                    <span>Sub Total :</span>
                    <span>Rp {{ number_format($totalPricePerDay, 0, ',', '.') }}</span>
                </div>
                <div class="footer-row">
                    <span>Durasi hari :</span>
                    <span>{{ $days }}</span>
                </div>
                <div class="divider"></div>
                <div class="grand-total-amount">
                    Rp {{ number_format($totalPricePerDay * $days, 0, ',', '.') }}
                </div>
            </div>
            <button type="button" onclick="handleCheckout()" class="btn-submit">Konfirmasi Pesanan</button>
        </div>
    </div>

    <div id="invoice-capture" style="position: absolute; left: -9999px;">
        <div class="invoice-paper">
            <h1 class="inv-title">Invoice.</h1>
            <div class="inv-dashed"></div>
            <div class="inv-info-row"><span>Cust Name:</span><span id="inv-cust-name">-</span></div>
            <div class="inv-info-row"><span>Nomor Telepon:</span><span id="inv-cust-phone">-</span></div>
            <div class="inv-info-row"><span>Tanggal Mulai:</span><span>{{ $start->format('d/m/Y') }}</span></div>
            <div class="inv-info-row"><span>Tanggal Selesai:</span><span>{{ $end->format('d/m/Y') }}</span></div>

            <div class="inv-total-section">
                <div class="inv-header-table"><span>Detail</span><span>Harga</span></div>
                <div id="inv-items-list"></div>
                <div class="inv-divider"></div>
                <div class="inv-info-row"><span>Subtotal:</span><span>Rp {{ number_format($totalPricePerDay, 0, ',', '.') }}</span></div>
                <div class="inv-info-row"><span>Durasi (hari):</span><span>{{ $days }}</span></div>
            </div>
            <div class="inv-total-section">
                <div class="inv-total-row"><span>Total</span><span>Rp {{ number_format($totalPricePerDay * $days, 0, ',', '.') }}</span></div>
            </div>

            <div class="inv-rules-section" style="margin-top: 15px; font-size: 11px; text-align: left; color: #333; line-height: 1.4;">
                <div class="inv-dashed" style="border-top: 1px dashed #aaa; margin: 10px 0;"></div>
                <strong style="display: block; text-align: center; margin-bottom: 5px; font-size: 12px;">ATURAN SEWA</strong>
                
                <p style="margin-bottom: 5px;"><strong>1. Lokasi Pengambilan Barang</strong><br>
                Penyewa wajib mengambil langsung alat di kantor SeaCrest:<br>
                Jl. Taman Puri II No.16 Blok B1, Padangsari, Kec. Banyumanik, Semarang.</p>
                
                <p style="margin-bottom: 5px;"><strong>2. Jangka Waktu & Denda</strong><br>
                Kembali paling lambat 5 hari. Lewat dari itu denda Rp50.000,00/hari.</p>
                
                <p style="margin-bottom: 5px;"><strong>3. Administrasi</strong><br>
                Membawa bukti invoice ini dan fotokopi KTP yang berlaku.</p>
                
                <div style="margin-top: 8px; text-align: center; font-weight: bold;">
                    Konfirmasi: 62 813-1560-6093
                </div>
            </div>

            <div class="inv-info-row"></div>
            <div class="inv-footer">
                <div class="inv-dashed"></div>
                <img src="/images/logo-seacrest.png" class="inv-logo-small">
                <div class="inv-divider"></div>
                <div class="inv-barcode"></div>
                <div class="inv-booking-code" id="inv-code-val">{{ $kode_booking }}</div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('image-preview');
            const placeholder = document.getElementById('upload-placeholder');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        async function handleCheckout() {
            // 1. AMBIL DATA DARI INPUT
            const nama = document.getElementById('form-nama').value;
            const whatsappRaw = document.getElementById('form-whatsapp').value;

            // 2. VALIDASI
            if (!nama || !whatsappRaw) {
                Swal.fire('Error', 'Lengkapi semua data penyewa!', 'error');
                return;
            }

            // 3. FORMAT NOMOR TELEPON
            let formattedPhone = whatsappRaw.replace(/\D/g, ''); 
            if (formattedPhone.startsWith('0')) {
                formattedPhone = '62' + formattedPhone.substring(1);
            }

            // 4. UPDATE DATA DI INVOICE TERSEMBUNYI
            document.getElementById('inv-cust-name').innerText = nama;
            document.getElementById('inv-cust-phone').innerText = whatsappRaw;
            
            let rows = "";
            @foreach($cart as $item)
                rows += `
                <div class="inv-item">
                    <div class="inv-item-name">{{ $item['name'] }} ({{ $item['size'] ?? 'All Size' }})</div>
                    <div class="inv-item-sub">
                        <span>{{ $item['qty'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                        <span>Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
                    </div>
                </div>`;
            @endforeach
            document.getElementById('inv-items-list').innerHTML = rows;
            const bookingCode = document.getElementById('inv-code-val').innerText;

            let daftarAlatWA = "";
            @foreach($cart as $item)
            daftarAlatWA += "- {{ $item['name'] }} ({{ $item['size'] ?? 'All Size' }}) x {{ $item['qty'] }}\n";
            @endforeach

            const aturanWA = 
                "*ATURAN SEWA*\n\n" +
                "1. *Lokasi Pengambilan Barang*\n" +
                "Penyewa wajib mengambil langsung alat di kantor SeaCrest:\n" +
                "Jl. Taman Puri II No.16 Blok B1, Padangsari, Kec. Banyumanik, Semarang.\n\n" +
                "2. *Jangka Waktu & Denda*\n" +
                "Kembali paling lambat 5 hari. Lewat dari itu denda *Rp50.000,00/hari*.\n\n" +
                "3. *Administrasi*\n" +
                "- Membawa bukti invoice ini.\n" +
                "- Fotokopi KTP yang berlaku.\n\n" +
                "*Konfirmasi:* 62 813-1560-6093";

            const yakin = await Swal.fire({
                title: 'Siap Buat Pesanan?',
                text: 'Pastikan nama, nomor telepon, dan rincian alat yang akan disewa sudah sesuai.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#003d2b', // Menyesuaikan warna tema hijau SeaCrest di image_4b6422.png
                cancelButtonColor: 'rgb(107, 149, 161)',
                confirmButtonText: 'Sudah',
                cancelButtonText: 'Cek Lagi'
            });

            // Jika user klik "Cek Lagi" / batal, hentikan proses pembungkusan data
            if (!yakin.isConfirmed) {
                return;
            }

// 5. GENERATE IMAGE INVOICE (Loading)
            Swal.fire({ 
                title: 'Menyiapkan Invoice dan Memproses Pesanan...', 
                allowOutsideClick: false, 
                didOpen: () => { Swal.showLoading(); } 
            });

            const captureArea = document.getElementById('invoice-capture');
            const canvas = await html2canvas(captureArea, {
                useCORS: true,
                allowTaint: true,
                scale: 2,
                backgroundColor: "#ffffff"
            });
            const imageData = canvas.toDataURL("image/png");

            // 6. PROSES OTOMATIS (Tanpa Pop-up Konfirmasi)
            
            // A. Download Otomatis Invoice untuk Penyewa
            const link = document.createElement('a');
            link.download = `Invoice-${bookingCode}.png`;
            link.href = imageData;
            link.click();

            // B. Siapkan Pesan WhatsApp Admin
            const pesan = encodeURIComponent(
                `*INVOICE SEWA SEACREST*\n` +
                `-----------------------------------------------\n` +
                `*Kode Booking:* ${bookingCode}\n` +
                `*Nama:* ${nama}\n` +
                `*No. Telepon:* ${whatsappRaw}\n` +
                `*Total Bayar:* Rp {{ number_format($totalPricePerDay * $days, 0, ',', '.') }}\n\n` +
                `*Rincian Alat:*\n${daftarAlatWA}\n` +
                `${aturanWA}\n\n`
            );

            // C. Buka WhatsApp Admin di Tab Baru
            window.open(`https://wa.me/6285975290558?text=${pesan}`, '_blank');

            // D. Matikan Loading & Langsung Kirim Data ke Database Admin
            Swal.close();
            document.getElementById('checkout-form').submit();
        }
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