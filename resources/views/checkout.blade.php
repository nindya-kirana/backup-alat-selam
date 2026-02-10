<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Seacrest</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f9fafb; padding: 20px; }
        .checkout-grid { max-width: 1000px; margin: 40px auto; display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px; }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; font-size: 20px; border-bottom: 2px solid #f3f4f6; padding-bottom: 15px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: 600; margin-bottom: 5px; font-size: 14px; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; }
        .rental-info { background: #f0fdf4; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; color: #166534; }
        .total { font-size: 18px; font-weight: 800; color: #1a7f64; border-top: 2px solid #f3f4f6; padding-top: 15px; margin-top: 15px; }
        .btn-order { background: #1a7f64; color: white; width: 100%; padding: 15px; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="checkout-grid">
        <div class="card">
            <h2>Informasi Penyewa</h2>
            <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
                @csrf
                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama" required placeholder="Contoh: Budi Santoso">
                </div>
                <div class="form-group">
                    <label>No. WhatsApp *</label>
                    <input type="tel" name="whatsapp" required placeholder="0812345678xx">
                </div>
                <div class="form-group">
                    <label>Alamat (Opsional)</label>
                    <textarea name="alamat" rows="3" placeholder="Alamat lengkap jika ingin dikirim"></textarea>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>Ringkasan Sewa</h2>
            
            @php
                $start = \Carbon\Carbon::parse(session('rental_start'));
                $end = \Carbon\Carbon::parse(session('rental_end'));
                $days = $start->diffInDays($end);
                $days = $days < 1 ? 1 : $days; // Minimal 1 hari
                $totalPerHari = 0;
            @endphp

            <div class="rental-info">
                <strong>Durasi:</strong> {{ $days }} Hari <br>
                ({{ $start->format('d M Y') }} - {{ $end->format('d M Y') }})
            </div>

            @foreach($cart as $item)
                @php 
                    $subtotalItem = $item['price'] * $item['qty'];
                    $totalPerHari += $subtotalItem;
                @endphp
                <div class="summary-item">
                    <span>{{ $item['name'] }} (x{{ $item['qty'] }})</span>
                    <span>Rp {{ number_format($subtotalItem, 0, ',', '.') }}</span>
                </div>
            @endforeach
            
            <div class="summary-item" style="margin-top: 15px; color: #666;">
                <span>Total per hari</span>
                <span>Rp {{ number_format($totalPerHari, 0, ',', '.') }}</span>
            </div>
            
            <div class="summary-item total">
                <span>Total Akhir ({{ $days }} Hari)</span>
                <span>Rp {{ number_format($totalPerHari * $days, 0, ',', '.') }}</span>
            </div>
            
            <button type="submit" form="checkout-form" class="btn-order">Konfirmasi Pesanan</button>
        </div>
    </div>
</body>
</html>