<?php

namespace App\Filament\Resources\Rentals\Pages;

use App\Filament\Resources\Rentals\RentalResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
// Dokumentasi yang kamu temukan menggunakan ini:
use Filament\Schemas\Components\Tabs\Tab; 
use App\Models\Rental;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
class ListRentals extends ListRecords
{
    protected static string $resource = RentalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua Pesanan'),
            
            'booking' => Tab::make('Booking')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'booking'))
                ->icon('heroicon-m-calendar-days')
                ->badge(fn () => $this->getResource()::getModel()::where('status', 'booking')->count()),

            'diambil' => Tab::make('Diambil')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'diambil'))
                ->icon('heroicon-m-shopping-bag')
                ->badge(fn () => $this->getResource()::getModel()::where('status', 'diambil')->count())
                ->badgeColor('warning'),

            'kembali' => Tab::make('Kembali')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'kembali'))
                ->icon('heroicon-m-arrow-path')
                ->badge(fn () => $this->getResource()::getModel()::where('status', 'kembali')->count())
                ->badgeColor('info'),

            'selesai' => Tab::make('Selesai')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'selesai'))
                ->icon('heroicon-m-check-badge')
                ->badge(fn () => $this->getResource()::getModel()::where('status', 'selesai')->count())
                ->badgeColor('success'),

            'cancel' => Tab::make('Dibatalkan')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'cancel'))
                ->icon('heroicon-m-x-circle')
                ->badge(fn () => $this->getResource()::getModel()::where('status', 'cancel')->count())
                ->badgeColor('danger'),
        ];
    }
}
