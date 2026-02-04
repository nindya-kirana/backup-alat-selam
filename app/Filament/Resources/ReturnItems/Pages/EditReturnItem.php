<?php

namespace App\Filament\Resources\ReturnItems\Pages;

use App\Filament\Resources\ReturnItems\ReturnItemResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditReturnItem extends EditRecord
{
    protected static string $resource = ReturnItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
    protected function afterSave(): void
    {
        $record = $this->record;

        // Jika admin sudah menandai pembayaran lunas di page return
        if ($this->data['payment_status'] === 'lunas') {
            
            // 1. Update status Rental menjadi SELESAI
            $record->rental->update(['status' => 'selesai']);

            // 2. Buat record Payment sebagai bukti lunas
            \App\Models\Payment::create([
                'rental_id' => $record->rental_id,
                'total_sewa' => $record->rental->total_bayar,
                'total_denda' => $record->total_denda + ($record->denda_kerusakan ?? 0),
                'total_bayar' => $record->rental->total_bayar + $record->total_denda + ($record->denda_kerusakan ?? 0),
                'status' => 'lunas',
                'tanggal_bayar' => now(),
                'metode' => 'cash',
            ]);
        }
    }
}
