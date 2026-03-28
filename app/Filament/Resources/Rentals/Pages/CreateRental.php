<?php

namespace App\Filament\Resources\Rentals\Pages;

use App\Filament\Resources\Rentals\RentalResource;
use App\Models\ProductVariant;
use Carbon\Carbon;
use Filament\Resources\Pages\CreateRecord;

class CreateRental extends CreateRecord
{
    protected static string $resource = RentalResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Gunakan null coalescing (??) agar jika key tidak ada, tidak error
        $nama = $data['temp_nama'] ?? null;
        $whatsapp = $data['temp_whatsapp'] ?? null;
        $fotoKtp = $data['temp_foto_ktp'] ?? null;

        // 1. Buat atau Update Customer
        // Kita gunakan updateOrCreate agar jika Admin input nama/WA yang sama, data terupdate
        $customer = \App\Models\Customer::updateOrCreate(
            [
                'nama'     => $nama,
                'whatsapp' => $whatsapp,
            ],
            [
                // Simpan foto hanya jika ada yang diupload
                'foto_ktp' => is_array($fotoKtp) ? reset($fotoKtp) : $fotoKtp,
            ]
        );

        // 2. Hubungkan Rental ke Customer ID
        $data['customer_id'] = $customer->id;

        // 3. Hapus data temp agar tidak masuk ke tabel rentals (karena kolomnya tidak ada)
        unset($data['temp_nama'], $data['temp_whatsapp'], $data['temp_foto_ktp']);

        return $data;
    }
}