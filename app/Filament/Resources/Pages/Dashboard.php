<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;              // <-- Kita pakai Schema lagi untuk Type Hint
use Filament\Schemas\Components\Grid;     // <-- Kita gunakan Grid bawaan Schema agar aman

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    // Ubah parameter dan return type-nya kembali menjadi Schema sesuai kemauan Filament-mu
    public function filtersForm(Schema $form): Schema
    {
        return $form
            ->schema([
                Grid::make(1) // Pengganti Section yang aman dari error namespace Schema
                    ->schema([
                        Select::make('bulan')
                            ->label('Pilih Bulan Analisis')
                            ->options([
                                'all' => 'Semua Bulan',
                                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                                '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
                            ])
                            ->default('all')
                            ->selectablePlaceholder(false)
                            ->live(), // Tetap gunakan live() agar tabel di bawahnya otomatis berubah
                    ]),
            ]);
    }
}