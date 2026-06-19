<?php

namespace App\Filament\Widgets;

use App\Models\Rental;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Carbon\Carbon;

class StatsOverview extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // 1. Ambil bulan dari filter, paksa jadi angka (int) agar Carbon tidak error
        $bulanTerpilih = (int) ($this->filters['bulan'] ?? now()->month);
        
        // 2. Buat objek Carbon yang aman (mulai dari tanggal 1 agar tidak overflow)
        $date = Carbon::createFromDate(now()->year, $bulanTerpilih, 1);
        $namaBulan = $date->translatedFormat('F'); // Nama bulan (Januari, Februari, dst)
        
        $statusValid = ['kembali', 'selesai'];

        // 3. Ambil data Pendapatan Bulan Ini berdasarkan filter
        $bulanIni = Rental::whereIn('status', $statusValid)
            ->whereMonth('tgl_sewa', $bulanTerpilih)
            ->whereYear('tgl_sewa', now()->year)
            ->sum('total_bayar');

        // 4. Hitung data bulan sebelumnya untuk perbandingan
        $bulanLaluDate = $date->copy()->subMonth();
        $bulanLaluIndex = $bulanLaluDate->month;
        $tahunLaluIndex = $bulanLaluDate->year;

        $bulanLalu = Rental::whereIn('status', $statusValid)
            ->whereMonth('tgl_sewa', $bulanLaluIndex)
            ->whereYear('tgl_sewa', $tahunLaluIndex)
            ->sum('total_bayar');

        // 5. Hitung Persentase Perbandingan
        $perbandingan = 0;
        if ($bulanLalu > 0) {
            $perbandingan = (($bulanIni - $bulanLalu) / $bulanLalu) * 100;
        }

        return [
            // Kartu Total Pendapatan
            Stat::make('Total Pendapatan', 'IDR ' . number_format($bulanIni, 0, ',', '.'))
                ->description("Data Bulan $namaBulan")
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('success'),

            // Kartu Persentase Perbandingan
            Stat::make('Perbandingan', number_format($perbandingan, 0) . '%')
                ->description($perbandingan >= 0 ? 'Peningkatan dari bulan lalu' : 'Penurunan dari bulan lalu')
                ->descriptionIcon($perbandingan >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($perbandingan >= 0 ? 'success' : 'danger'),
        ];
    }
}