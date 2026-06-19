<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->nama_alat }} - Seacrest</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #14151448;
        }

        /* --- NAVBAR --- */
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

        /* --- PRODUCT CONTAINER --- */
        .product-wrapper {
            display: flex;
            max-width: 1000px;
            margin: 20px auto;
            border: 2px solid #000000;
            border-radius: 20px;
        }

        .product-visual {
            background-color: #ECECEC;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            /* border: 1.5px solid #000000;
            border-right: none; */
            border-top-left-radius: 20px;
            border-bottom-left-radius: 20px;
        }

        .product-visual img {
            width: 100%;
            object-fit: contain;
        }

        .product-details {
            background-color: #fff;
            flex: 1;
            padding: 40px;
            /* border: 1.5px solid #000;
            border-left: none; */
            position: relative;
            border-top-right-radius: 20px;
            border-bottom-right-radius: 20px;
        }

        .close-btn {
            position: absolute;
            right: 20px;
            top: 20px;
            width: 40px;
            height: 40px;
            background: #000;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 30px;
            font-weight: 400;

            font-family: Arial, sans-serif; 
            font-size: 24px; 
            font-weight: bold;
            line-height: 0; /* Menghilangkan spasi antar baris agar tidak narik ke bawah */
            padding-bottom: 2px;
        }

        .product-details h1 {
            font-size: 48px;
            font-weight: 800;
            margin: 10px 0 10px 0;
        }

        .product-description {
            font-size: 14px;
            line-height: 1.4;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1.5px solid #afafaf;
        }

        /* --- SIZE SELECTION --- */
        .size-label { font-weight: 800; font-size: 24px; margin-bottom: 15px; }

        .variant-options {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .variant-btn {
            /* Hapus width dan height tetap */
            min-width: 40px;      /* Menjamin kotak tidak terlalu kecil untuk 1 huruf */
            min-height: 40px;     /* Menjaga tinggi agar tetap konsisten */
            
            /* Gunakan padding untuk memberi ruang di kiri dan kanan teks */
            padding: 4px 4px;      
            
            /* Agar lebar menyesuaikan konten secara otomatis */
            width: auto;          
            height: auto;         

            border: 2px solid #000000;
            display: inline-flex; /* Menggunakan inline-flex agar kotak tidak memenuhi lebar layar */
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            position: relative;
            background: white;
            
            /* Tambahan agar teks tidak terpotong (wrap) jika sangat panjang */
            white-space: nowrap; 
        }

        /* Style tanda silang HANYA untuk yang stoknya kosong */
        .variant-btn.out-of-stock::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 1px;
            background: #000;
            transform: rotate(45deg);
        }
        .variant-btn.out-of-stock::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 1px;
            background: #000;
            transform: rotate(-45deg);
        }

        .variant-btn.active {
            border: 2px solid #000;
            background: #000;
            color: #fff;
        }

        .variant-btn.disabled { 
            opacity: 0.4; 
            cursor: not-allowed; 
        }

        .stock-info { font-size: 14px; margin-bottom: 20px; font-weight: 600; }

        /* --- PRICE & ACTION --- */
        .price-section {
            border-top: 1.5px solid #afafaf;
            padding-top: 20px;
        }

        .price-text {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .price-period {
            font-size: 25px;
            font-weight: 400;
            color: #666;
        }

        .action-row {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .qty-control {
            display: flex;
            align-items: center;
            border: none;
        }

        .qty-btn {
            width: 40px;
            height: 40px;
            background: none;
            border: 2px solid #000;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
        }

        .qty-btn:disabled {
            border-color: #ccc;
            color: #ccc;
            cursor: not-allowed;
        }

        .qty-input {
            width: 30px;
            text-align: center;
            border: none;
            font-size: 18px;
            font-weight: 700;
            outline: none;
            background: transparent;
        }

        /* Menghilangkan panah input number */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .add-to-cart-btn {
            background: #000;
            color: #fff;
            flex: 1;
            padding: 12px;
            border: none;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            text-transform: uppercase;
        }

        /* --- Alerts --- */
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .alert-error { background: var(--danger-bg); color: #b91c1c; }
        .alert-success { background: var(--success-bg); color: var(--success-color); }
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

    <div class="product-wrapper">
        <div class="product-visual">
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->nama_alat }}">
        </div>

        <div class="product-details">
            <a href="{{ route('katalogPage', ['tanggal_mulai' => $start, 'tanggal_selesai' => $end]) }}" class="close-btn">×</a>
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div id="success-alert" class="alert alert-success">{{ session('success') }}</div>
            @endif
            <h1>{{ $product->nama_alat }}</h1>
            
            <div class="product-description">
                {{ $product->deskripsi }}
            </div>

            <form id="add-to-cart-form" action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="variant_id" id="selected_variant_id" required>

                <div class="size-label">SIZE</div>
                <div class="variant-options">
                    @php 
                        // Mencari varian pertama yang punya stok untuk di-set active
                        $firstAvailable = $product->variants->filter(fn($v) => $v->ketersediaanStok() > 0)->first();
                    @endphp

                    @foreach($product->variants as $variant)
                        @php $sisa = $variant->ketersediaanStok(); @endphp
                        <div class="variant-btn {{ $sisa <= 0 ? 'out-of-stock disabled' : '' }} {{ $firstAvailable && $variant->id == $firstAvailable->id ? 'active' : '' }}" 
                            data-id="{{ $variant->id }}"
                            data-harga="{{ $variant->harga_per_hari }}" 
                            data-stok="{{ $sisa }}"
                            onclick="selectVariant(this, {{ $variant->id }}, {{ $sisa }})">
                            {{ $variant->size }}
                        </div>
                    @endforeach
                </div>

                <div class="stock-info" id="stock-display">
                    Pilih ukuran untuk melihat ketersediaan stok
                </div>

                <div class="price-section">
                    <div class="price-text">
                        @php
                            $variantTersedia = $product->variants->filter(fn($v) => $v->ketersediaanStok() > 0)->first();
                            $hargaDefault = $variantTersedia ? $variantTersedia->harga_per_hari : $product->variants->min('harga_per_hari');
                        @endphp
                        
                        <span id="display-harga">Rp {{ number_format($hargaDefault, 0, ',', '.') }}</span>
                        
                        <span class="price-period">/hari</span>
                    </div>

                    <div class="action-row">
                        <div class="qty-control">
                            <button type="button" id="btn-minus" class="qty-btn" onclick="changeQty(-1)">-</button>
                            <input type="number" name="qty" id="input_qty" value="1" min="1" class="qty-input" readonly>
                            <button type="button" id="btn-plus" class="qty-btn" onclick="changeQty(1)">+</button>
                        </div>
                        <button type="submit" id="submit-btn" class="add-to-cart-btn">ADD TO CART</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        let maxStokTersedia = 0;

        // Fungsi untuk mengubah angka ke format Rupiah (Rp 20.000)
        function formatRupiah(angka) {
            return "Rp " + new Intl.NumberFormat('id-ID').format(angka);
        }

        function updateQtyButtons() {
            const input = document.getElementById('input_qty');
            const btnMinus = document.getElementById('btn-minus');
            const btnPlus = document.getElementById('btn-plus');
            const currentVal = parseInt(input.value);

            // Cek tombol minus
            btnMinus.disabled = (currentVal <= 1);

            // Cek tombol plus
            btnPlus.disabled = (currentVal >= maxStokTersedia);
        }

        function selectVariant(el, id, stok) {
            if(el.classList.contains('disabled')) return;

            // Menghapus class active dari semua tombol dan menambahkannya ke yang diklik
            document.querySelectorAll('.variant-btn').forEach(btn => btn.classList.remove('active'));
            el.classList.add('active');
            
            // Set ID varian ke input hidden untuk form submit
            document.getElementById('selected_variant_id').value = id;
            
            // Update teks stok tersedia
            document.getElementById('stock-display').innerText = "Tersedia : " + stok;
            maxStokTersedia = stok;
            document.getElementById('input_qty').value = 1;

            // --- LOGIKA UPDATE HARGA ---
            const hargaVarian = el.getAttribute('data-harga');
            if(hargaVarian) {
                document.getElementById('display-harga').innerText = formatRupiah(hargaVarian);
            }
        }

        window.addEventListener('DOMContentLoaded', (event) => {
            const defaultActive = document.querySelector('.variant-btn.active');
            if (defaultActive) {
                const id = defaultActive.getAttribute('data-id');
                const stok = defaultActive.getAttribute('data-stok');
                selectVariant(defaultActive, id, stok);
            } else {
                document.getElementById('stock-display').innerText = "Stok tidak tersedia";
                document.getElementById('submit-btn').innerText = "OUT OF STOCK";
            }

            const successAlert = document.getElementById('success-alert');
            if (successAlert) {
                setTimeout(() => {
                    successAlert.style.transition = "opacity 0.5s ease";
                    successAlert.style.opacity = "0";
                    
                    setTimeout(() => {
                        successAlert.remove();
                    }, 500);
                }, 6000); // 3000 ms = 3 detik langsung hilang
            }
        });

        function changeQty(amt) {
            let input = document.getElementById('input_qty');
            let newVal = parseInt(input.value) + amt;
            if(newVal >= 1 && newVal <= (maxStokTersedia || 1)) {
                input.value = newVal;
            }
            updateQtyButtons();
        }

        window.addEventListener('DOMContentLoaded', (event) => {
            const successAlert = document.getElementById('success-alert');
            if (successAlert) {
                setTimeout(() => {
                    successAlert.style.transition = "opacity 0.5s ease";
                    successAlert.style.opacity = "0";
                    setTimeout(() => {
                        successAlert.remove();
                    }, 500);
                }, 30000);
            }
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