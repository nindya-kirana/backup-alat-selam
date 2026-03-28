<?php

namespace App\Filament\Resources\ReturnItems;

use App\Filament\Resources\ReturnItems\Pages\CreateReturnItem;
use App\Filament\Resources\ReturnItems\Pages\EditReturnItem;
use App\Filament\Resources\ReturnItems\Pages\ListReturnItems;
use App\Filament\Resources\ReturnItems\Schemas\ReturnItemForm;
use App\Filament\Resources\ReturnItems\Tables\ReturnItemsTable;
use App\Models\ReturnItem;
use App\Models\Rental;
use App\Models\ProductVariant;
use App\Models\RentalItem;
use App\Models\Payment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;


class ReturnItemResource extends Resource
{
    protected static ?string $model = ReturnItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'rental.kode_booking';

    public static function form(Schema $schema): Schema
    {
        return ReturnItemForm::configure($schema)->schema([
        // SECTION 1: INFORMASI PENYEWA
        Section::make('Informasi Penyewa')
            ->description('Data identitas penyewa untuk verifikasi pengembalian')
            ->schema([
                Forms\Components\TextInput::make('kode_booking')
                    ->label('Kode Booking')
                    ->formatStateUsing(fn ($record) => $record->rental->kode_booking ?? '-')
                    ->disabled(),

                Forms\Components\TextInput::make('nama_penyewa')
                    ->label('Nama Penyewa')
                    ->formatStateUsing(fn ($record) => $record->rental->customer->nama ?? '-')
                    ->disabled(),

                Forms\Components\TextInput::make('whatsapp_penyewa')
                    ->label('Nomor WhatsApp')
                    ->formatStateUsing(fn ($record) => $record->rental->customer->whatsapp ?? '-')
                    ->disabled(),

                Forms\Components\FileUpload::make('foto_ktp')
                    ->label('Foto KTP')
                    ->disk('public')
                    ->formatStateUsing(fn ($record) => $record->rental->customer->foto_ktp ?? null)
                    ->image()
                    ->disabled() 
                    ->columnSpanFull(),
            ])
            ->columns(1), // Mengatur kolom langsung di section (Lebih Aman)

        // SECTION 2: GABUNGAN PENGEMBALIAN & PEMBAYARAN
        Section::make('Penyelesaian Sewa')
            ->description('Detail denda dan pelunasan pembayaran akhir')
            ->schema([
                // Input Denda
                Forms\Components\TextInput::make('terlambat')
                    ->label('Hari Terlambat')
                    ->suffix('Hari')
                    ->disabled(),
                
                Forms\Components\TextInput::make('total_denda')
                    ->label('Denda Keterlambatan')
                    ->prefix('IDR')
                    ->disabled()
                    ->dehydrated(),

                Forms\Components\TextInput::make('denda_kerusakan')
                    ->label('Denda Kerusakan')
                    ->numeric()
                    ->prefix('IDR')
                    ->default(0)
                    ->live()
                    ->afterStateUpdated(fn ($state, Set $set, Get $get) => 
                        self::updateGrandTotal($get, $set)
                    ),
            
                // Input Pembayaran
                Forms\Components\Placeholder::make('info_total')
                    ->label('Total yang harus dibayar')
                    ->content(function (Get $get, $record) {
                        if (!$record) return "-";
                        $totalSewa = $record->rental->total_bayar ?? 0;
                        $dendaTelat = (float) ($get('total_denda') ?? 0);
                        $dendaFisik = (float) ($get('denda_kerusakan') ?? 0);
                        
                        $totalAkhir = $totalSewa + $dendaTelat + $dendaFisik;
                        return "IDR " . number_format($totalAkhir, 0, ',', '.');
                    })
                    ->live(),
                
                Forms\Components\Select::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options([
                        'cash' => 'Cash',
                        'transfer' => 'Transfer',
                        'qris' => 'QRIS',
                    ])
                    ->required()
                    ->default('cash'),

                Forms\Components\Select::make('payment_status')
                    ->label('Status Pembayaran')
                    ->options([
                        'lunas' => 'Sudah Dibayar & Selesai',
                    ])
                    ->required()
                    ->live(),
            ])
            ->columns(1), // Mengatur kolom langsung di section (Lebih Aman)
    ]);
    }

    public static function table(Table $table): Table
    {
        return ReturnItemsTable::configure($table)->columns([
            Tables\Columns\TextColumn::make('rental.kode_booking')
                ->label('Booking Code')
                ->searchable()
                ->sortable()
                ->weight('bold'),

            Tables\Columns\TextColumn::make('rental.customer.nama')
                ->label('Pelanggan')
                ->description(fn ($record) => "Rencana: " . \Carbon\Carbon::parse($record->rental->tgl_kembali)->format('d M Y')),
            
            Tables\Columns\TextColumn::make('tgl_kembali')
                ->label('Tgl Kembali Aktual')
                ->date('d M Y')
                ->sortable(),

            Tables\Columns\TextColumn::make('rental.status')
                ->label('Status Rental')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'kembali' => 'warning',
                    'selesai' => 'success',
                    default => 'gray',
                }),
            // Kolom Info Barang
            Tables\Columns\TextColumn::make('items_summary')
                ->label('Items')
                ->state(function (ReturnItem $record) { // Ubah ke ReturnItem
                    // Cek apakah relasi rental dan items ada
                    if (!$record->rental || !$record->rental->items) {
                        return [];
                    }

                    return $record->rental->items->map(function ($item) {
                        // Gunakan null-safe operator (?) agar tidak error jika data variant hilang
                        $namaAlat = $item->variant?->product?->nama_alat ?? 'Alat';
                        $size = $item->variant?->size ?? '-';
                        $qty = $item->qty ?? 0;

                        return "{$namaAlat} [{$size}] ({$qty}x)";
                    })->toArray();
                })
                ->listWithLineBreaks()
                ->bulleted(),

            Tables\Columns\TextColumn::make('rental.total_bayar')
                ->label('Sewa Awal')
                ->money('IDR'),
            Tables\Columns\TextColumn::make('tgl_kembali')
                ->label('Tgl Kembali Aktual')
                ->date('d M Y')
                ->sortable(),

            Tables\Columns\TextColumn::make('terlambat')
                ->label('Telat')
                ->suffix(' Hari')
                ->color(fn ($state) => $state > 0 ? 'danger' : 'gray')
                ->badge(),

            Tables\Columns\TextColumn::make('total_denda')
                ->label('Denda Terlambat')
                ->money('IDR')
                ->color('danger'),
            // Denda Fisik yang bisa diinput langsung
            Tables\Columns\TextInputColumn::make('denda_kerusakan')
                ->label('Denda Fisik')
                ->type('number')
                ->disabled(fn (ReturnItem $record) => $record->rental->status === 'selesai'),

            Tables\Columns\TextColumn::make('grand_total')
                ->label('Total Tagihan')
                ->state(function (ReturnItem $record) {
                    $totalSewa = $record->rental->total_bayar ?? 0;
                    $totalDenda = ($record->total_denda ?? 0) + ($record->denda_kerusakan ?? 0);
                    return $totalSewa + $totalDenda;
                })
                ->money('IDR')
                ->color('success')
                ->weight('bold'),

            // Tambahan Kolom Metode Pembayaran (Selectable)
            Tables\Columns\SelectColumn::make('payment_method')
                ->label('Metode Bayar')
                ->options([
                    'cash' => 'Cash',
                    'transfer' => 'Transfer',
                    'qris' => 'QRIS',
                ])
                ->disabled(fn (ReturnItem $record) => $record->rental->status === 'selesai'),

            // Tambahan Kolom Status Pembayaran (Selectable)
            Tables\Columns\SelectColumn::make('payment_status')
                ->label('Pembayaran')
                ->options([
                    'belum_bayar' => 'Belum Bayar',
                    'lunas' => 'Lunas',
                ])
                ->disabled(fn (ReturnItem $record) => $record->rental->status === 'selesai'),

        ])
        ->groups([
            Tables\Grouping\Group::make('rental.status')
                ->label('Status Pengembalian')
                ->collapsible(),
        ])
        ->defaultGroup('rental.status');
    }

    public static function updateGrandTotal(Get $get, Set $set): void
    {
        $terlambat = (int) ($get('terlambat') ?? 0);
        $dendaPerHari = 15000; 
        $totalDendaTerlambat = $terlambat * $dendaPerHari;
        $set('total_denda', $totalDendaTerlambat);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            // 1. Urutkan berdasarkan status rental (Kembali dulu baru Selesai)
            ->orderByRaw("CASE 
                WHEN EXISTS (
                    SELECT 1 FROM rentals 
                    WHERE rentals.id = return_items.rental_id 
                    AND rentals.status = 'kembali'
                ) THEN 1 
                ELSE 2 END")
            // 2. Urutkan data terbaru (berdasarkan waktu dibuat) di paling atas
            ->latest();
    }

    public static function getNavigationBadge(): ?string
    {
        // Menampilkan jumlah yang sudah kembali tapi belum lunas
        return static::getModel()::where('payment_status', 'belum_bayar')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }
 
    public static function getPages(): array
    {
        return [
            'index' => ListReturnItems::route('/'),
            'create' => CreateReturnItem::route('/create'),
            'edit' => EditReturnItem::route('/{record}/edit'),
        ];
    }
}