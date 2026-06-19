<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <title>Keranjang Saya - Seacrest</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #ffffff; margin: 0; padding-bottom: 50px; }
        .navbar { display: flex; align-items: center; justify-content: space-between; padding: 15px 50px; background: white; }
        .navbar-left .logo img { height: 50px; }
        .navbar-right { display: flex; align-items: center; gap: 25px; }
        .login-link { text-decoration: none; color: black; font-weight: 800; font-size: 14px; }
        .contact-button { background: black; color: white; padding: 10px 25px; border-radius: 25px; text-decoration: none; font-weight: 800; font-size: 14px; }
        
        /* --- HERO BANNER --- */
        .hero-wrapper { position: relative; width: 100%; height: 500px; padding-top: 0px; background-color: #ffffff; display: flex; justify-content: center; overflow: visible; }
        .hero-green-box { position: relative; width: 95%; max-width: 1205px; height: 392px; border-radius: 30px; overflow: visible; background: url('/images/lamun6.png'); background-size: cover; background-position: center; }
        .hero-text-giant { position: absolute; bottom: -74px; left: 48.5%; transform: translateX(-50%); font-size: 18.465vw; font-weight: 900; color: #ffffff; letter-spacing: -20px; font-family: 'Archivo Black', sans-serif; z-index: 5; pointer-events: none; width: 100%; text-align: center; }
        .text-shadow-custom { text-shadow: 0 24px 15px rgba(0, 0, 0, 0.5); display: inline-block; }
        .manatee-img { position: absolute; top: -85px; right: 535px; width: 41%; z-index: 10; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2)); pointer-events: none; transform: rotate(12deg) }
        .btn-tambah-white { position: absolute; top: 2px; right: 2px; background: white; padding: 12px 15px; border-radius: 50px; text-decoration: none; color: black; font-weight: 800; font-size: 14px; display: flex; align-items: center; gap: 10px; z-index: 20; box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .btn-tambah-white .icon-circle { background: black; color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 800; line-height: 0; padding-bottom: 2px; }

        .container { max-width: 1100px; margin: auto; padding: 0 60px; position: relative; z-index: 60; padding-top: 50px; }
        .ticket-shadow-wrapper { position: relative; filter: drop-shadow(0 20px 30px rgba(0, 0, 0, 0.2)); margin-top: -50px; z-index: 60; }
        .ticket-container { background: white; border-radius: 40px; position: relative; margin-top: -50px; filter: drop-shadow(0 15px 30px rgba(0,0,0,0.5)); overflow: hidden; -webkit-mask-image: radial-gradient(22px at 0 165px, transparent 98%, black), radial-gradient(22px at 100% 165px, transparent 98%, black); -webkit-mask-composite: source-in; mask-composite: intersect; }
        .ticket-container::before { content: ""; position: absolute; top: 165px; left: 50px; right: 50px; border-top: 2.5px dashed #ccc; z-index: 5; }

        .timeline-banner { display: flex; align-items: center; justify-content: space-between; padding: 40px 80px 60px 80px; }
        .date-box { text-align: center; min-width: 120px; }
        .date-box .day { font-size: 64px; font-weight: 900; margin: 0; line-height: 0.8; letter-spacing: -2px; }
        .date-box .month { font-size: 16px; font-weight: 800; text-transform: uppercase; margin: 10px 0 0; letter-spacing: 1px; }
        .timeline-flow { flex-grow: 1; display: flex; align-items: center; position: relative; margin: 0 50px; }
        .timeline-line-container { width: 100%; height: 4px; border-top: 4px dashed #555; position: relative; display: flex; align-items: center; justify-content: center; }
        .timeline-line-container::before, .timeline-line-container::after { content: ''; position: absolute; width: 14px; height: 14px; background: #555; border-radius: 50%; top: -9px; }
        .timeline-line-container::before { left: -2px; }
        .timeline-line-container::after { right: -2px; }
        .days-capsule { position: absolute; left: 50%; transform: translateX(-50%); background: #4d4d4d; color: white; padding: 2px 40px; border-radius: 50px; text-align: center; z-index: 2; }
        .days-capsule .num { font-size: 20px; font-weight: 900; }
        .days-capsule .text { font-size: 18px; font-weight: 800; text-transform: uppercase; margin-left: 5px; }

        /* --- STYLING KUANTITAS ALA SHOW.BLADE --- */
        .qty-box { 
            display: flex; 
            align-items: center; 
            background: #f3f4f6; 
            border-radius: 30px; 
            padding: 5px; 
            width: fit-content; 
            margin: auto;
            border: none; /* Menghilangkan border kotak lama */
        }
        
        .btn-qty { 
            background: white; 
            border: none; 
            width: 35px; 
            height: 35px; 
            font-size: 18px; 
            font-weight: 900; 
            cursor: pointer; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            border-radius: 50%; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: all 0.2s ease;
        }

        .btn-qty:hover:not(:disabled) {
            background: #000;
            color: #fff;
        }

        /* Animasi OnClick */
        .btn-qty:active:not(:disabled) {
            transform: scale(0.85);
        }

        .btn-qty:disabled { 
            opacity: 0.3;
            cursor: not-allowed; 
            box-shadow: none;
        }

        .qty-value { 
            width: 45px; 
            text-align: center; 
            font-weight: 900; 
            font-size: 18px; 
            color: #000;
            border: none; /* Menghilangkan border pemisah lama */
        }

        /* --- GRID KERANJANG --- */
        .cart-wrapper { padding: 30px 60px 40px 60px; }
        .cart-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1.2fr 0.3fr; align-items: center; gap: 10px; }
        .cart-header { padding-bottom: 15px; border-bottom: 2px solid #000; margin-bottom: 20px; }
        .cart-header span { font-weight: 900; font-size: 16px; text-transform: uppercase; text-align: center }
        .item-row { padding: 15px 0; border-bottom: 1px solid #eee; text-align: center; }
        .item-info { display: flex; align-items: center; gap: 15px; }
        .item-img-container { background: #ececec; border-radius: 15px; padding: 10px; width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; }
        .item-img { width: 100%; height: 100%; object-fit: contain; }
        .item-name { margin: 0; font-size: 18px; font-weight: 900; text-align: left }
        .item-unit-price { margin: 2px 0 0; font-size: 14px; font-weight: 800; text-align: left}
        .size-text { font-weight: 900; font-size: 20px; text-align: center}
        .item-subtotal { font-size: 20px; font-weight: 900; text-align: center}
        .btn-delete { background: none; border: none; cursor: pointer; text-align: right; }
        
        .cart-footer { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 40px; }
        .grand-total-label { font-size: 24px; font-weight: 900; margin: 0; }
        .grand-total-value { font-size: 48px; font-weight: 900; margin: 0; }
        .days-label { font-size: 20px; font-weight: 700; color: #666; }
        .btn-checkout { background: #000; color: white; padding: 15px 70px; font-size: 16px; font-weight: 900; text-decoration: none; text-transform: uppercase; border-radius: 0; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-left">
            <a href="/" class="logo"><img src="/images/logo-seacrest.png" alt="Seacrest Logo"></a>
        </div>
        <div class="navbar-right">
            @guest
                <a href="{{ route('login') }}" class="login-link">LOGIN</a>
            @else
                <span style="font-weight: 800; font-size: 14px;">HI, {{ strtoupper(Auth::user()->name) }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="login-link" style="background:none; border:none; cursor:pointer; padding:0; margin-left:15px; font-family:inherit; font-size:14px; font-weight:800; color: #b91c1c;">LOGOUT</button>
                </form>
            @endguest
            <a href="https://wa.me/6285975290558?text={{ rawurlencode('Halo Admin Seacrest, saya ingin bertanya tentang...') }}" class="contact-button" target="_blank">CONTACT US</a>
        </div>
    </nav>

    <div class="hero-wrapper">
        <div class="hero-green-box">
            <a href="{{ route('katalogPage', ['tanggal_mulai' => $start, 'tanggal_selesai' => $end]) }}" class="btn-tambah-white">
                <div class="icon-circle">←</div> TAMBAH ALAT
            </a>
            <img src="{{ asset('images/dugong2.png') }}" class="manatee-img" alt="Manatee">
            <div class="hero-text-giant">Keran<span class="text-shadow-custom">j</span>an<span class="text-shadow-custom">g</span>.</div>
        </div>
    </div>

    <div class="container">
        @if(session('cart') && count(session('cart')) > 0)
            @php
                $startDate = \Carbon\Carbon::parse(session('rental_start'));
                $endDate = \Carbon\Carbon::parse(session('rental_end'));
                $days = $startDate->diffInDays($endDate) ?: 1;
                $totalKeseluruhan = 0;
            @endphp
        <div class="ticket-shadow-wrapper">
            <div class="ticket-container">
                <div class="timeline-banner">
                    <div class="date-box">
                        <p class="day">{{ $startDate->format('d') }}</p>
                        <p class="month">{{ $startDate->format('M Y') }}</p>
                    </div>
                    <div class="timeline-flow">
                        <div class="timeline-line-container"></div>
                        <div class="days-capsule">
                            <span class="num">{{ $days }} </span>
                            <span class="text">HARI</span>
                        </div>
                    </div>
                    <div class="date-box">
                        <p class="day">{{ $endDate->format('d') }}</p>
                        <p class="month">{{ $endDate->format('M Y') }}</p>
                    </div>
                </div>

                <div class="cart-wrapper">
                    <div class="cart-grid cart-header">
                        <span>Alat</span>
                        <span>Ukuran</span>
                        <span>Kuantitas</span>
                        <span>Subtotal</span>
                        <span></span>
                    </div>

                    @foreach(session('cart') as $id => $item)
                        @php 
                            $subtotalItem = ($item['price'] * $item['qty']) * $days;
                            $totalKeseluruhan += $subtotalItem;
                        @endphp
                        <div class="cart-grid item-row">
                            <div class="item-info">
                                <div class="item-img-container">
                                    <img src="{{ asset('storage/' . $item['image']) }}" class="item-img">
                                </div>
                                <div>
                                    <h4 class="item-name">{{ $item['name'] }}</h4>
                                    <p class="item-unit-price">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <div class="size-text">{{ $item['size'] }}</div>
                            <div class="qty-box">
                                <button type="button" class="btn-qty" id="btn-minus-{{ $id }}" onclick="updateQty('{{ $id }}', -1)">−</button>
                                <span class="qty-value" id="qty-{{ $id }}" data-stok="{{ $item['stok_maks'] ?? 99 }}">{{ $item['qty'] }}</span>
                                <button type="button" class="btn-qty" id="btn-plus-{{ $id }}" onclick="updateQty('{{ $id }}', 1)">+</button>
                            </div>
                            <div class="item-subtotal" id="subtotal-{{ $id }}">Rp {{ number_format($subtotalItem, 0, ',', '.') }}</div>
                            <form action="{{ route('cart.remove') }}" method="POST" class="btn-delete">
                                @csrf @method('DELETE')
                                <input type="hidden" name="id" value="{{ $id }}">
                                <button type="submit" style="background:none; border:none; cursor:pointer;">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="2"><path d="M3 6h18M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2M10 11v6M14 11v6"/></svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div> 
        </div>
        <div class="cart-footer">
            <div>
                <p class="grand-total-label">Total:</p>
                <h1 class="grand-total-value" id="grand-total-display">Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}</h1>
                <span class="days-label">({{ $days }} hari)</span>
            </div>
            <a href="{{ route('checkout') }}" class="btn-checkout">CHECKOUT</a>
        </div>
        @endif
    </div>

    <script>
    function refreshButtonState(id) {
        const qtySpan = document.getElementById('qty-' + id);
        const btnMinus = document.getElementById('btn-minus-' + id);
        const btnPlus = document.getElementById('btn-plus-' + id);
        
        if (!qtySpan) return;

        const currentQty = parseInt(qtySpan.innerText);
        const stokMaks = parseInt(qtySpan.getAttribute('data-stok'));

        btnMinus.disabled = (currentQty <= 1);
        btnPlus.disabled = (currentQty >= stokMaks);
    }

    function updateQty(id, delta) {
        const qtySpan = document.getElementById('qty-' + id);
        const stokMaks = parseInt(qtySpan.getAttribute('data-stok'));
        let newQty = parseInt(qtySpan.innerText) + delta;

        if (newQty < 1 || newQty > stokMaks) return;

        fetch("{{ route('cart.update') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "X-Requested-With": "XMLHttpRequest"
            },
            body: JSON.stringify({ id: id, qty: newQty })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update angka dengan animasi sedikit (opsional)
                qtySpan.innerText = data.new_qty;
                document.getElementById('subtotal-' + id).innerText = data.new_subtotal;
                document.getElementById('grand-total-display').innerText = data.new_grand_total;
                
                if(data.stok_maks) qtySpan.setAttribute('data-stok', data.stok_maks);
                
                refreshButtonState(id);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.qty-value').forEach(span => {
            const id = span.id.replace('qty-', '');
            refreshButtonState(id);
        });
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