<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan detail produk berdasarkan ID
     */
    // ProductController.php
    public function show($id)
    {
        // Tetap pastikan user pilih tanggal dulu untuk kebutuhan session penyewaan nantinya
        if (!session()->has('rental_start')) {
            return redirect('/')->with('error', 'Silakan pilih tanggal sewa terlebih dahulu!');
        }

        $product = Product::with('variants')->findOrFail($id);
        
        // Inject sisa stok ke setiap varian
        foreach ($product->variants as $variant) {
            $variant->stok_tersedia = $variant->ketersediaanStok();
        }

        return view('show', compact('product'));
    }

    public function search(Request $request)
    {
        $query = $request->get('query');
        $products = Product::where('name', 'LIKE', "%{$query}%")->get();

        // Langsung arahkan ke file katalog.blade.php
        return view('katalog', compact('products'));
    }
}