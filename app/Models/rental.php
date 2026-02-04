<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_booking',
        'customer_id',
        'tgl_sewa',
        'tgl_kembali',
        'total_bayar',
        'denda',
        'status',
        'payment_status',
    ];

    protected $dates = ['tgl_sewa', 'tgl_kembali'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(RentalItem::class);
    }

    public function returnItem()
    {
        return $this->hasOne(ReturnItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // App\Models\Rental.php

    protected static function booted()
    {
        static::updated(function ($rental) {
            // Jika status berubah menjadi 'kembali'
            if ($rental->isDirty('status') && $rental->status === 'kembali') {
                
                $tglSewa = \Carbon\Carbon::parse($rental->tgl_kembali);
                $tglKembaliAktual = now(); // Tanggal hari ini saat status diubah
                
                // Logika: Terlambat jika lebih dari 5 hari dari tgl_sewa
                // (Atau jika maksudmu 5 hari dari tgl_rencana_kembali, ganti $tglSewa jadi $rental->tgl_kembali)
                $selisihHari = $tglSewa->diffInDays($tglKembaliAktual);
                $hariTerlambat = 0;
                
                if ($selisihHari > 5) {
                    $hariTerlambat = $selisihHari - 5;
                }

                $dendaPerHari = 50000; // Set denda per hari di sini
                $totalDendaTerlambat = $hariTerlambat * $dendaPerHari;

                // Buat record ReturnItem otomatis
                \App\Models\ReturnItem::updateOrCreate(
                    ['rental_id' => $rental->id],
                    [
                        'tgl_kembali' => $tglKembaliAktual,
                        'terlambat' => $hariTerlambat,
                        'denda_per_hari' => $dendaPerHari,
                        'total_denda' => $totalDendaTerlambat,
                        // 'denda_kerusakan' => 0, // diisi manual nanti oleh admin
                    ]
                );
            }
        });
    }
}
