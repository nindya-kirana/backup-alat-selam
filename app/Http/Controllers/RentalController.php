<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; 
use App\Models\RentalItem;

class RentalController extends Controller
{
    public function search(Request $request)
    {
        session([
            'rental_start' => $request->tanggal_mulai,
            'rental_end'   => $request->tanggal_selesai
        ]);

        // 2. Ambil tanggal untuk filter database
        $start = $request->tanggal_mulai;
        $end   = $request->tanggal_selesai;
        // Tambahkan has('variants') agar produk tanpa varian (seperti Belt) tidak muncul
        $products = Product::has('variants') 
            ->with('variants')
            ->get()
            ->map(function ($product) use ($start, $end) {
                $availableInAnyVariant = false;

                foreach ($product->variants as $variant) {
                    $booked = \App\Models\RentalItem::where('variant_id', $variant->id)
                        ->whereHas('rental', function ($q) use ($start, $end) {
                            $q->whereIn('status', ['booking', 'diambil'])
                            ->where(function ($query) use ($start, $end) {
                                $query->whereBetween('tgl_sewa', [$start, $end])
                                        ->orWhereBetween('tgl_kembali', [$start, $end]);
                            });
                        })->sum('qty');

                    $variant->sisa = $variant->stok_total - $booked;
                    if ($variant->sisa > 0) $availableInAnyVariant = true;
                }

                $product->is_available = $availableInAnyVariant;
                return $product;
            });

        return view('katalog', compact('products', 'start', 'end'));
    }

    // Tambahkan di dalam class RentalController

    public function show(Request $request, $id)
    {
        // Mengambil produk yang memiliki varian
        $product = Product::with('variants')->findOrFail($id);
        
        // Menangkap tanggal dari URL agar di halaman detail user tidak perlu isi ulang
        $start = $request->query('start');
        $end = $request->query('end');

        return view('show', compact('product', 'start', 'end'));
    }

    // app/Http/Controllers/RentalController.php

    // app/Http/Controllers/RentalController.php

    public function katalog(Request $request)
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