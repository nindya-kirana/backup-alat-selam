<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Saya - Seacrest</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f9fafb; padding: 40px; }
        .container { max-width: 950px; margin: auto; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f3f4f6; padding-bottom: 20px; margin-bottom: 20px; }
        
        /* Info Banner Tanggal */
        .rental-date-banner { 
            background: #f0fdf4; 
            border: 1px solid #dcfce7; 
            padding: 15px 20px; 
            border-radius: 12px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 30px; 
        }
        .date-box { font-size: 14px; color: #166534; }
        .date-box strong { color: #1a7f64; display: block; font-size: 16px; }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: #6b7280; font-size: 12px; text-transform: uppercase; padding: 10px; letter-spacing: 1px; }
        td { padding: 20px 10px; border-bottom: 1px solid #f3f4f6; }
        .product-info { display: flex; align-items: center; gap: 15px; }
        .product-img { width: 70px; height: 70px; object-fit: cover; border-radius: 12px; background: #f3f4f6; }
        
        .btn-remove { 
            color: #ef4444; 
            background: #fef2f2; 
            padding: 8px 12px; 
            border-radius: 8px; 
            text-decoration: none; 
            font-size: 13px; 
            font-weight: 600; 
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-remove:hover { background: #fee2e2; }

        .footer-cart { margin-top: 40px; display: flex; justify-content: space-between; align-items: flex-end; padding-top: 20px; border-top: 2px dashed #f3f4f6; }
        .total-label { color: #6b7280; font-size: 14px; margin-bottom: 5px; }
        .total-price { font-size: 28px; font-weight: 900; color: #1a7f64; }
        .btn-checkout { background: #000; color: white; padding: 16px 40px; border-radius: 12px; text-decoration: none; font-weight: 700; transition: 0.3s; }
        .btn-checkout:hover { background: #333; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Keranjang Sewa</h1>
            <a href="/" style="text-decoration: none; color: #1a7f64; font-weight: 600;">← Tambah Alat Lagi</a>
        </div>

        @if(count($cart) > 0)
            @php
                // Hitung Durasi Sewa
                $start = \Carbon\Carbon::parse(session('rental_start', now()));
                $end = \Carbon\Carbon::parse(session('rental_end', now()));
                $days = $start->diffInDays($end) ?: 1;
            @endphp

            <div class="rental-date-banner">
                <div class="date-box">
                    <span>Mulai Sewa:</span>
                    <strong>{{ $start->translatedFormat('d F Y') }}</strong>
                </div>
                <div style="font-size: 20px; color: #1a7f64;">➔</div>
                <div class="date-box">
                    <span>Selesai Sewa:</span>
                    <strong>{{ $end->translatedFormat('d F Y') }}</strong>
                </div>
                <div class="date-box" style="text-align: right; border-left: 2px solid #dcfce7; padding-left: 20px;">
                    <span>Durasi:</span>
                    <strong>{{ $days }} Hari</strong>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Alat & Ukuran</th>
                        <th>Harga/Hari</th>
                        <th>Qty</th>
                        <th>Subtotal ({{ $days }} Hari)</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalKeseluruhan = 0; @endphp
                    @foreach($cart as $id => $item)
                        @php 
                            $subtotalPerHari = $item['price'] * $item['qty'];
                            $subtotalFinal = $subtotalPerHari * $days;
                            $totalKeseluruhan += $subtotalFinal;
                        @endphp
                        <tr>
                            <td>
                                <div class="product-info">
                                    <img src="{{ asset('storage/' . $item['image']) }}" class="product-img" onerror="this.src='https://placehold.co/100x100?text=No+Image'">
                                    <div>
                                        <div style="font-weight: 700; font-size: 16px;">{{ $item['name'] }}</div>
                                        <div style="font-size: 13px; color: #6b7280; margin-top: 4px;">Ukuran: {{ $item['size'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                            <td>{{ $item['qty'] }}</td>
                            <td style="font-weight: 700; color: #111;">
                                Rp {{ number_format($subtotalFinal, 0, ',', '.') }}
                            </td>
                            <td>
                                <form action="{{ route('cart.remove') }}" method="POST" onsubmit="return confirm('Hapus alat ini dari keranjang?')">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <button type="submit" class="btn-remove">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="footer-cart">
                <div>
                    <div class="total-label">Total Pembayaran (Termasuk Durasi Sewa):</div>
                    <div class="total-price">Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}</div>
                </div>
                <a href="{{ route('checkout') }}" class="btn-checkout">Lanjut Checkout →</a>
            </div>
        @else
            <div style="text-align: center; padding: 60px 20px;">
                <div style="font-size: 50px; margin-bottom: 20px;">🛒</div>
                <p style="color: #6b7280; font-size: 18px;">Keranjangmu masih kosong.</p>
                <a href="/" class="btn-checkout" style="display: inline-block; margin-top: 25px;">Mulai Cari Alat</a>
            </div>
        @endif
    </div>
</body>
</html>