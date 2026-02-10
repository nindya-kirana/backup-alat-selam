<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReturnItem extends Model
{
    use HasFactory, SoftDeletes;


    protected $fillable = [
        'rental_id',
        'tgl_kembali',
        'terlambat',
        'denda_per_hari',
        'total_denda',
        'denda_kerusakan', 
    ];

    protected $dates = [
        'tgl_kembali',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }

    public function getTglRencanaKembaliAttribute()
    {
        return $this->rental?->tgl_kembali;
    }

    public function hitungTerlambat()
    {
        if (!$this->tgl_kembali || !$this->rental) {
            return 0;
        }

        $dueDate  = \Carbon\Carbon::parse($this->rental->tgl_kembali);
        $realDate = \Carbon\Carbon::parse($this->tgl_kembali);

        if ($realDate->lte($dueDate)) {
            return 0;
        }

        return $dueDate->diffInDays($realDate);
    }

    public function hitungTotalDenda()
    {
        $terlambat = $this->hitungTerlambat();
        return $terlambat * $this->denda_per_hari;
    }

    protected static function booted()
    {
        static::updated(function ($returnItem) {
            // Logika: Jika Payment Status diubah jadi Lunas
            if ($returnItem->wasChanged('payment_status') && $returnItem->payment_status === 'lunas') {
                
                // 1. Update status di tabel Rental terkait menjadi 'selesai'
                $returnItem->rental()->update([
                    'status' => 'selesai'
                ]);
            }
        });
    }
}
