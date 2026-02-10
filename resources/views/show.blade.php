<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->nama_alat }} - Seacrest</title>
    <style>
        /* --- NAVBAR STYLES --- */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 50px;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .navbar-left .logo img { height: 50px; }

        .navbar-center {
            flex: 1;
            max-width: 500px;
            margin: 0 40px;
        }

        .search-container { position: relative; width: 100%; }

        .search-input {
            width: 100%;
            padding: 10px 20px 10px 45px;
            border: 2px solid #000;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
        }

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

        /* --- DETAIL PAGE STYLES --- */
        .detail-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
        }

        .detail-image img {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .detail-info .badge {
            background: #1a7f64;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .detail-info h1 { font-size: 40px; margin: 15px 0; color: #000; }

        .detail-price {
            font-size: 32px;
            font-weight: 800;
            color: #1a7f64;
            margin-bottom: 20px;
        }

        .variant-options { display: flex; gap: 10px; flex-wrap: wrap; }

        .variant-btn {
            border: 2px solid #ddd;
            padding: 10px 15px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            text-align: center;
        }

        .variant-btn.active {
            border-color: #1a7f64;
            background: #e8f5f1;
            color: #1a7f64;
        }

        .variant-btn.disabled {
            background: #f5f5f5;
            color: #ccc;
            border-color: #eee;
            cursor: not-allowed;
            pointer-events: none;
        }

        .add-to-cart-btn {
            background: #000;
            color: #fff;
            width: 100%;
            padding: 20px;
            border: none;
            border-radius: 15px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        .add-to-cart-btn:hover { background: #1a7f64; }

        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .alert-error { background: #fee2e2; color: #b91c1c; }
        .alert-success { background: #dcfce7; color: #15803d; }

        @media (max-width: 768px) {
            .detail-container { grid-template-columns: 1fr; }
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
            <a href="{{ route('cart.index') }}">
                <svg class="cart-icon-svg" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </a>
            <a href="#" class="login-link">LOGIN</a>
            <a href="#" class="contact-button">CONTACT US</a>
        </div>
    </nav>

    <div class="detail-container">
        <div class="detail-image">
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->nama_alat }}">
        </div>

        <div class="detail-info">
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <span class="badge">Professional Gear</span>
            <h1>{{ $product->nama_alat }}</h1>
            <p class="detail-price">
                Rp {{ number_format($product->variants->min('harga_per_hari'), 0, ',', '.') }} 
                <small style="font-size: 14px; color: #666;">/ hari</small>
            </p>
            
            <div class="description">
                {{ $product->deskripsi ?? 'Alat selam berkualitas tinggi dari Seacrest Indonesia. Dirancang untuk keamanan dan kenyamanan penyelaman Anda.' }}
            </div>

            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="variant_id" id="selected_variant_id" required>
                
                <div class="variant-selector">
                    <label>Pilih Ukuran (Sisa Stok Tertera)</label>
                    <div class="variant-options">
                        @foreach($product->variants as $variant)
                            @php
                                // Mengambil sisa stok menggunakan logic Filament
                                $sisa = $variant->ketersediaanStok();
                            @endphp
                            <div class="variant-btn {{ $sisa <= 0 ? 'disabled' : '' }}" 
                                 onclick="selectVariant(this, {{ $variant->id }}, {{ $sisa }})">
                                {{ $variant->size }} (Stok: {{ $sisa }})
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="qty-selector" style="margin-top: 20px;">
                    <label style="display:block; font-weight:bold; margin-bottom:10px;">Jumlah Sewa:</label>
                    <input type="number" name="qty" id="input_qty" min="1" value="1" class="form-control" style="width: 100px; padding: 12px; border: 2px solid #ddd; border-radius: 10px;">
                    <p id="msg_stok" style="color: red; font-size: 13px; display: none; margin-top: 5px;">Jumlah melebihi stok tersedia!</p>
                </div>

                <button type="submit" class="add-to-cart-btn">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Masukkan ke Keranjang
                </button>
            </form>
        </div>
    </div>

    <script>
        let maxStokTersedia = 0;

        function selectVariant(el, id, stok) {
            // Hapus class active dari semua button
            document.querySelectorAll('.variant-btn').forEach(btn => btn.classList.remove('active'));
            
            // Tambahkan class active ke button yang diklik
            el.classList.add('active');
            
            // Set value ke input hidden variant_id
            document.getElementById('selected_variant_id').value = id;
            
            // Update batasan stok untuk input number
            maxStokTersedia = stok;
            document.getElementById('input_qty').max = stok;
            document.getElementById('msg_stok').style.display = 'none';
        }

        // Validasi sebelum form dikirim
        document.querySelector('form').onsubmit = function(e) {
            const variantId = document.getElementById('selected_variant_id').value;
            const qty = parseInt(document.getElementById('input_qty').value);

            if (!variantId) {
                alert('Silakan pilih ukuran terlebih dahulu!');
                return false;
            }

            if (qty > maxStokTersedia) {
                document.getElementById('msg_stok').style.display = 'block';
                return false;
            }
        };
    </script>
</body>
</html>