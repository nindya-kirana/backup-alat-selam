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
    public function add(Request $request)
    {
        // 1. Pastikan tanggal sewa sudah dipilih di session
        if (!session()->has('rental_start') || !session()->has('rental_end')) {
            return redirect()->back()->with('error', 'Silakan tentukan tanggal sewa di halaman utama terlebih dahulu.');
        }

        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'qty' => 'required|integer|min:1'
        ]);

        $variant = ProductVariant::with('product')->find($request->variant_id);
        
        // 2. Logika Cek Stok (Sesuai logika ketersediaan alat)
        $start = session('rental_start');
        $end = session('rental_end');
        $stokTersedia = $variant->ketersediaanStok($start, $end); // Pastikan method ini ada di Model ProductVariant

        $cart = session()->get('cart', []);
        $currentQtyInCart = isset($cart[$request->variant_id]) ? $cart[$request->variant_id]['qty'] : 0;
        $totalRequested = $currentQtyInCart + $request->qty;

        // 3. Validasi: Apakah total permintaan (keranjang + input baru) melebihi stok?
        if ($totalRequested > $stokTersedia) {
            return redirect()->back()->with('error', "Maaf, sisa stok hanya {$stokTersedia}. Anda sudah memiliki {$currentQtyInCart} di keranjang.");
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
                "variant_id" => $variant->id
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Alat berhasil ditambahkan ke keranjang!');
    }

    public function index()
    {
        // Jika session tanggal hilang, kembalikan ke home
        if (!session()->has('rental_start')) {
            return redirect('/')->with('info', 'Silakan pilih tanggal sewa ulang.');
        }

        // Ambil data dari session, jika kosong beri array kosong [] bukan null
        $cart = session()->get('cart', []);

        return view('cart.index', compact('cart'));
    }

    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'Produk berhasil dihapus!');
        }
    }

    public function update(Request $request)
    {
        if($request->id && $request->qty) {
            $cart = session()->get('cart');
            $variant = ProductVariant::find($request->id);
            
            // Cek stok lagi untuk keamanan
            $stokTersedia = $variant->ketersediaanStok(session('rental_start'), session('rental_end'));

            if($request->qty > $stokTersedia) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi untuk jumlah tersebut.');
            }

            $cart[$request->id]["qty"] = $request->qty;
            session()->put('cart', $cart);
            
            return redirect()->back()->with('success', 'Keranjang diperbarui.');
        }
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
}