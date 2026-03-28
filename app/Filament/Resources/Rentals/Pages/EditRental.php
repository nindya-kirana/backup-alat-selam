<?php

namespace App\Filament\Resources\Rentals\Pages;

use App\Filament\Resources\Rentals\RentalResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRental extends EditRecord
{
    protected static string $resource = RentalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $fotoKtp = $data['temp_foto_ktp'] ?? $this->form->getRawState()['temp_foto_ktp'] ?? null;

        if ($this->record->customer) {
            $customer = $this->record->customer;
            
            $updateData = [
                'nama'     => $data['temp_nama'],
                'whatsapp' => $data['temp_whatsapp'],
            ];

            // Cek apakah ada upload foto baru
            $hasNewPhoto = is_array($fotoKtp) && count($fotoKtp) > 0;

            if ($hasNewPhoto) {
                $updateData['foto_ktp'] = reset($fotoKtp);
                
                // OTOMATISASI STATUS:
                // Jika status saat ini masih 'booking' dan admin upload KTP, ubah ke 'diambil'
                if ($this->record->status === 'booking') {
                    $data['status'] = 'diambil';
                }
            }

            $customer->update($updateData);
        }

        return $data;
    }
}
