<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_id',
        'size',
        'harga_per_hari',
        'stok_total',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function rentalItems()
    {
        return $this->hasMany(RentalItem::class, 'variant_id');
    }

    public function stockLogs()
    {
        return $this->hasMany(StockLog::class, 'variant_id');
    }

    public function ketersediaanStok()
    {
        // Mengikuti logika Filament kamu:
        // 1. Ambil jumlah yang sedang di-booking atau diambil
        $tersewa = \App\Models\RentalItem::where('variant_id', $this->id) // Sesuaikan nama kolom jika di DB adalah 'variant_id'
            ->whereHas('rental', function ($query) {
                $query->whereIn('status', ['booking', 'diambil']);
            })->sum('qty');

        // 2. Hitung sisa (Gunakan stok_total sesuai variabel di Filament)
        $sisa = $this->stok_total - $tersewa;

        return max(0, $sisa);
    }
}
