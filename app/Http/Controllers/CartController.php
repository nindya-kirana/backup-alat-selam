<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductVariant;
use App\Models\Product;
use App\Models\Rental;
use App\Models\RentalItem;
use App\Models\Customer;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CartController extends Controller
{
    // ... bagian atas controller tetap sama

    public function add(Request $request)
    {
        if (!session()->has('rental_start') || !session()->has('rental_end')) {
            return redirect()->back()->with('error', 'Silakan tentukan tanggal sewa di halaman utama terlebih dahulu.');
        }

        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'qty' => 'required|integer|min:1'
        ]);

        $variant = ProductVariant::with('product')->find($request->variant_id);
        $start = session('rental_start');
        $end = session('rental_end');
        $stokTersedia = $variant->ketersediaanStok($start, $end);

        $cart = session()->get('cart', []);
        $currentQtyInCart = isset($cart[$request->variant_id]) ? $cart[$request->variant_id]['qty'] : 0;
        $totalRequested = $currentQtyInCart + $request->qty;

        if ($totalRequested > $stokTersedia) {
            return redirect()->back()->with('error', "Maaf, sisa stok hanya {$stokTersedia}.");
        }

        if(isset($cart[$request->variant_id])) {
            $cart[$request->variant_id]['qty'] += $request->qty;
        } else {
            $cart[$request->variant_id] = [
                "name" => $variant->product->nama_alat,
                "size" => $variant->size,
                "qty" => $request->qty,
                "price" => $variant->harga_per_hari,
                "image" => $variant->product->image,
                "product_id" => $variant->product_id,
                "variant_id" => $variant->id,
                "stok_maks" => $stokTersedia // TAMBAHKAN INI
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Alat berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request)
    {
        $id = $request->id;
        $qty = $request->qty;
        $cart = session()->get('cart');

        if (isset($cart[$id])) {
            $variant = \App\Models\ProductVariant::find($id);
            $start = \Carbon\Carbon::parse(session('rental_start'));
            $end = \Carbon\Carbon::parse(session('rental_end'));
            $days = $start->diffInDays($end) ?: 1;

            $stokTersedia = $variant->ketersediaanStok(session('rental_start'), session('rental_end'));

            if ($qty > $stokTersedia) { $qty = $stokTersedia; }
            if ($qty < 1) { $qty = 1; }

            $cart[$id]['qty'] = $qty;
            $cart[$id]['stok_maks'] = $stokTersedia; // PASTIKAN TERUPDATE
            session()->put('cart', $cart);

            $grandTotal = 0;
            foreach($cart as $item) {
                $grandTotal += ($item['price'] * $item['qty']) * $days;
            }

            return response()->json([
                'success' => true,
                'new_qty' => $qty,
                'stok_maks' => $stokTersedia, // KIRIM KE AJAX
                'new_subtotal' => 'Rp ' . number_format(($cart[$id]['price'] * $qty) * $days, 0, ',', '.'),
                'new_grand_total' => 'Rp ' . number_format($grandTotal, 0, ',', '.')
            ]);
        }
        return response()->json(['success' => false], 404);
    }

    // App\Http\Controllers\CartController.php

    public function index()
    {
        // 1. Jika session tanggal hilang, kembalikan ke home
        if (!session()->has('rental_start')) {
            return redirect('/')->with('info', 'Silakan pilih tanggal sewa ulang.');
        }

        // 2. Ambil tanggal dari session agar variabel $start dan $end tersedia di blade
        $start = session('rental_start');
        $end = session('rental_end');

        // 3. Ambil data dari session, jika kosong beri array kosong []
        $cart = session()->get('cart', []);

        // 4. Tambahkan 'start' dan 'end' ke dalam compact
        return view('cart.index', compact('cart', 'start', 'end'));
    }

    public function remove(Request $request) 
    {
        $id = $request->id; // Mengambil ID dari input hidden yang kita buat di HTML
        
        $cart = session()->get('cart');

        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Alat berhasil dihapus!');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) return redirect('/')->with('error', 'Keranjang kosong.');

        return view('checkout', compact('cart'));
    }

    public function processCheckout(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'whatsapp' => 'required',
        ]);

        $cart = session()->get('cart');
        if (!$cart) return redirect('/')->with('error', 'Keranjang kosong.');

        // 1. Cari customer berdasarkan nomor WA, jika tidak ada maka buat baru (Sesuai Filament)
        $customer = \App\Models\Customer::firstOrCreate(
        [
            'nama' => $request->nama,
            'whatsapp' => $request->whatsapp
        ],
        [
            'alamat' => $request->alamat
        ]
    );

        // 2. Hitung Durasi (Sesuai logic updateTotalHarga di Filament)
        $tglSewa = session('rental_start');
        $tglKembali = session('rental_end');
        $durasi = Carbon::parse($tglSewa)->diffInDays(Carbon::parse($tglKembali));
        $durasi = $durasi < 1 ? 1 : $durasi;

        // 3. Simpan data utama ke tabel 'rentals'
        $rental = Rental::create([
            'customer_id' => $customer->id,
            'kode_booking' => 'BK-' . strtoupper(Str::random(6)),
            'tgl_sewa' => $tglSewa,
            'tgl_kembali' => $tglKembali,
            'status' => 'booking',
            'payment_status' => 'belum_bayar',
            'total_bayar' => 0, // Akan diupdate setelah item masuk
        ]);

        $totalKeseluruhan = 0;

        // 4. Simpan item ke 'rental_items'
        foreach ($cart as $item) {
            $variant = ProductVariant::find($item['variant_id']);
            if ($variant) {
                $subtotal = ($variant->harga_per_hari * $item['qty']) * $durasi;
                
                RentalItem::create([
                    'rental_id' => $rental->id,
                    'variant_id' => $item['variant_id'],
                    'qty' => $item['qty'],
                    'harga_unit' => $variant->harga_per_hari,
                    'subtotal' => $subtotal,
                ]);

                $totalKeseluruhan += $subtotal;
            }
        }

        // 5. Update total harga final di tabel rental
        $rental->update(['total_bayar' => $totalKeseluruhan]);

        // 6. Bersihkan session
        session()->forget(['cart', 'rental_start', 'rental_end']);

        return redirect('/')->with('success', 'Pesanan #' . $rental->kode_booking . ' berhasil dibuat!');
    }

    public function katalogPage(Request $request)
    {
        // 1. Ambil tanggal dari URL, jika tidak ada gunakan input 'tanggal_mulai' (dari form search) 
        // atau default ke hari ini
        $start = $request->query('start') ?? $request->input('tanggal_mulai') ?? date('Y-m-d');
        $end = $request->query('end') ?? $request->input('tanggal_selesai') ?? date('Y-m-d');

        // 2. Simpan ke session agar konsisten dengan logika search Anda sebelumnya
        session([
            'rental_start' => $start,
            'rental_end'   => $end
        ]);

        // 3. Gunakan logika pengecekan stok dari fungsi search
        $products = Product::has('variants') 
            ->with('variants')
            ->get()
            ->map(function ($product) use ($start, $end) {
                $availableInAnyVariant = false;

                foreach ($product->variants as $variant) {
                    // Hitung jumlah yang sudah dibooking pada rentang tanggal tersebut
                    $booked = \App\Models\RentalItem::where('variant_id', $variant->id)
                        ->whereHas('rental', function ($q) use ($start, $end) {
                            $q->whereIn('status', ['booking', 'diambil'])
                            ->where(function ($query) use ($start, $end) {
                                $query->whereBetween('tgl_sewa', [$start, $end])
                                        ->orWhereBetween('tgl_kembali', [$start, $end]);
                            });
                        })->sum('qty');

                    // Hitung sisa stok secara dinamis
                    $variant->sisa = $variant->stok_total - $booked;
                    
                    if ($variant->sisa > 0) {
                        $availableInAnyVariant = true;
                    }
                }

                $product->is_available = $availableInAnyVariant;
                return $product;
            });

        // 4. Kirim data ke view katalog
        return view('katalog', compact('products', 'start', 'end'));
    }
}