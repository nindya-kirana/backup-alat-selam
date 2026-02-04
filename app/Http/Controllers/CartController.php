<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductVariant;
use App\Models\Product;

class CartController extends Controller
{
    // Menambahkan item ke keranjang (Session)
    public function add(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'qty' => 'required|integer|min:1'
        ]);

        $variant = ProductVariant::with('product')->find($request->variant_id);
        $cart = session()->get('cart', []);

        // Jika item sudah ada di keranjang, tambahkan jumlahnya
        if(isset($cart[$request->variant_id])) {
            $cart[$request->variant_id]['qty'] += $request->qty;
        } else {
            // Jika belum ada, tambahkan data baru
            $cart[$request->variant_id] = [
                "name" => $variant->product->nama_alat,
                "size" => $variant->size,
                "qty" => $request->qty,
                "price" => $variant->harga_per_hari,
                "image" => $variant->product->image,
                "product_id" => $variant->product_id
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Alat berhasil ditambahkan ke keranjang!');
    }

    // Menampilkan isi keranjang
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // Menghapus item dari keranjang
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'Item berhasil dihapus.');
        }
    }
}
