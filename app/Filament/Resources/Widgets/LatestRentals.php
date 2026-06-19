<?php

namespace App\Filament\Widgets;

use App\Models\Rental;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters; // <-- WAJIB: Untuk menangkap filter dari Dashboard
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class LatestRentals extends BaseWidget
{
    // Gunakan trait ini agar widget bisa membaca filter dari halaman Dashboard
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Last Order';

    protected static ?int $sort = 3;
    
    protected int | string | array $columnSpan = 'full'; 

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Rental::query()
                    ->with(['customer', 'items.variant.product'])
                    ->whereIn('status', ['kembali', 'selesai']) 
                    ->latest()
                    ->when(
                        // Mengambil data filter 'bulan' dari Dashboard form
                        $this->tableFilters['bulan'] ?? $this->filters['bulan'] ?? null,
                        function (Builder $query, $bulan) {
                            // Jika yang dipilih bukan 'all', lakukan filter bulan & tahun saat ini
                            if ($bulan !== 'all') {
                                return $query->whereMonth('tgl_sewa', $bulan)
                                             ->whereYear('tgl_sewa', Carbon::now()->year);
                            }
                            return $query;
                        }
                    )
            )
            ->columns([
                Tables\Columns\TextColumn::make('customer.nama') 
                    ->label('Customer'),

                Tables\Columns\TextColumn::make('items_summary')
                    ->label('Items')
                    ->state(function (Rental $record) {
                        return $record->items->map(function ($item) {
                            $namaAlat = $item->variant->product->nama_alat ?? '-';
                            $size = $item->variant->size ?? '-';
                            $qty = $item->qty ?? 0;

                            // Format: Nama Alat [Size] (Qtyx)
                            return "{$namaAlat} [{$size}] ({$qty}x)";
                        })->toArray();
                    })
                    ->listWithLineBreaks() // Menyusun ke bawah jika item lebih dari 1
                    ->bulleted(),

                Tables\Columns\TextColumn::make('total_bayar')
                    ->money('IDR'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'kembali' => 'success',
                        'sewa' => 'warning',
                        'selesai' => 'info',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('tgl_sewa')
                    ->date()
                    ->label('Tanggal'),
            ])
            ->filters([
                // KOSONGKAN SEJA karena filternya sudah memakai filter global dari Dashboard.php kamu
            ]);
    }
}