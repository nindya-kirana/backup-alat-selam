<?php

namespace App\Filament\Widgets;

use App\Models\RentalItem;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class RentalChart extends ChartWidget
{
    protected ?string $heading = 'Barang Paling Sering Disewa';
    
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        // Query menggunakan variant_id sesuai isi $fillable kamu
        $data = RentalItem::query()
            // Kita cek status di tabel Rental melalui relasi
            ->whereHas('rental', function ($query) {
                $query->whereIn('status', ['kembali', 'selesai']);
            })
            ->select('variant_id', DB::raw('count(*) as total'))
            ->groupBy('variant_id')
            ->orderByDesc('total')
            ->limit(5)
            ->with(['variant.product']) // Ambil relasi variant dan product sekaligus
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Frekuensi Sewa',
                    'data' => $data->pluck('total')->toArray(),
                    'backgroundColor' => '#9ca3af',
                ],
            ],
            'labels' => $data->map(function ($item) {
                // Ambil nama alat dari produk, tambahkan ukuran dari varian biar lebih detail
                $namaAlat = $item->variant?->product?->nama_alat ?? 'Unknown';
                $ukuran = $item->variant?->size ?? '';
                return $namaAlat . ($ukuran ? " ($ukuran)" : "");
            })->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}