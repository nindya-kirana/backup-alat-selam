<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil tanggal dari session (yang diset di RentalController) atau default ke hari ini
        // Ini memastikan jika user sudah mencari di katalog, tanggalnya terbawa ke home
        $start = $request->query('tanggal_mulai') ?? session('rental_start') ?? date('Y-m-d');
        $end = $request->query('tanggal_selesai') ?? session('rental_end') ?? date('Y-m-d');

        // 2. Mengambil produk seperti biasa
        $products = Product::whereNull('deleted_at')
                    ->has('variants')
                    ->get();

        // 3. Kirim variabel start dan end ke view home.blade.php
        return view('home', compact('products', 'start', 'end'));
    }
}