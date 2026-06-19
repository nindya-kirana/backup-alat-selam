<?php

namespace App\Filament\Resources\Rentals\Pages;

use App\Filament\Resources\Rentals\RentalResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab; 
use App\Models\Rental;
use Illuminate\Database\Eloquent\Builder;

class ListRentals extends ListRecords
{
    protected static string $resource = RentalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    // Inject CSS untuk warnai tab
    protected function getHeaderWidgets(): array
    {
        return [];
    }

    public function getHeader(): ?\Illuminate\Contracts\View\View
    {
        return null;
    }

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua Pesanan')
                ->extraAttributes([
                    'x-data' => '',
                    'x-init' => "\$nextTick(() => {
                        document.querySelectorAll('.fi-tabs-item:not(:first-child)').forEach(tab => {
                            // Teks label putih
                            tab.querySelectorAll('.fi-tabs-item-label').forEach(el => {
                                el.style.setProperty('color', 'white', 'important');
                                el.style.setProperty('-webkit-text-fill-color', 'white', 'important');
                            });
                            // Icon putih
                            tab.querySelectorAll('svg').forEach(el => {
                                el.style.setProperty('color', 'white', 'important');
                                el.style.setProperty('fill', 'white', 'important');
                            });
                            // Badge angka coklat tua
                            tab.querySelectorAll('.fi-badge-label').forEach(el => {
                                el.style.setProperty('color', '#78350f', 'important');
                                el.style.setProperty('-webkit-text-fill-color', '#78350f', 'important');
                            });
                        });
                    })"
                ]),

            'booking' => Tab::make('Booking')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'booking'))  
                ->badge(fn () => $this->getResource()::getModel()::where('status', 'booking')->count())
                ->extraAttributes(['style' => 'background-color: #f59e0b !important; color: white !important; border-radius: 8px;']),

            'diambil' => Tab::make('Diambil')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'diambil'))
                ->badge(fn () => $this->getResource()::getModel()::where('status', 'diambil')->count())
                ->extraAttributes(['style' => 'background-color: #2563eb !important; color: white !important; border-radius: 8px;']),

            'kembali' => Tab::make('Kembali')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'kembali'))
                ->badge(fn () => $this->getResource()::getModel()::where('status', 'kembali')->count())
                ->extraAttributes(['style' => 'background-color: #16a34a !important; color: white !important; border-radius: 8px;']),

            'selesai' => Tab::make('Selesai')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'selesai'))
                ->badge(fn () => $this->getResource()::getModel()::where('status', 'selesai')->count())
                ->extraAttributes(['style' => 'background-color: #0891b2 !important; color: white !important; border-radius: 8px;']),

            'cancel' => Tab::make('Dibatalkan')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'cancel'))  
                ->badge(fn () => $this->getResource()::getModel()::where('status', 'cancel')->count())
                ->extraAttributes(['style' => 'background-color: #e11d48 !important; color: white !important; border-radius: 8px;']),
        ];
    }
}