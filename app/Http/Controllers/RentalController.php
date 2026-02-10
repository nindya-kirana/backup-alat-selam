<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function search(Request $request)
    {
        // Simpan semua input ke session
        session([
            'rental_start' => $request->tanggal_mulai,
            'rental_end' => $request->tanggal_selesai,
            'rental_start_time' => $request->waktu_mulai,
            'rental_end_time' => $request->waktu_selesai,
        ]);

        // Redirect kembali ke home agar URL bersih, data session akan dibaca oleh HomeController atau Model
        return redirect()->route('home')->with('success', 'Tanggal sewa telah diperbarui.');
    }
}