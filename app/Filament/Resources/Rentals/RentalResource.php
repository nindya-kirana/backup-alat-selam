<?php

namespace App\Filament\Resources\Rentals;

use App\Filament\Resources\Rentals\Pages\CreateRental;
use App\Filament\Resources\Rentals\Pages\EditRental;
use App\Filament\Resources\Rentals\Pages\ListRentals;
use App\Filament\Resources\Rentals\Schemas\RentalForm;
use App\Filament\Resources\Rentals\Tables\RentalsTable;
use App\Models\Rental;
use App\Models\ProductVariant;
use App\Models\RentalItem; 
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Card;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\Action;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\DatePicker;
use Illuminate\Support\Str;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Carbon\Carbon;

class RentalResource extends Resource
{
    protected static ?string $model = Rental::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'kode_booking';

    public static function form(Schema $schema): Schema
    {
        return RentalForm::configure($schema)
            ->components([
                Wizard::make([
                    // STEP 1: DATA PELANGGAN
                    Step::make('Data Pelanggan')
                        ->icon('heroicon-o-user')
                        ->schema([
                            Section::make()->schema([
                                Forms\Components\TextInput::make('kode_booking')
                                    ->default('BK-' . strtoupper(Str::random(6)))
                                    ->readonly(),
                                    
                                Forms\Components\TextInput::make('temp_nama')
                                    ->label('Nama Pelanggan')
                                    ->required()
                                    ->afterStateHydrated(function ($state, $set, $record) {
                                        // Saat edit, ambil nama dari relasi customer
                                        if ($record && $record->customer) {
                                            $set('temp_nama', $record->customer->nama);
                                        }
                                    }),

                                Forms\Components\TextInput::make('temp_whatsapp')
                                    ->label('Nomor WhatsApp')
                                    ->required()
                                    ->afterStateHydrated(function ($state, $set, $record) {
                                        // Saat edit, ambil whatsapp dari relasi customer
                                        if ($record && $record->customer) {
                                            $set('temp_whatsapp', $record->customer->whatsapp);
                                        }
                                    }),

                                Forms\Components\FileUpload::make('temp_foto_ktp')
                                    ->label('Foto KTP')
                                    ->image()
                                    ->imageEditor()
                                    ->disk('public')
                                    ->directory('customer-ktp')
                                    ->helperText('Status rental akan otomatis berubah menjadi "DIAMBIL" setelah foto KTP disimpan.')
                                    ->visibility('public')
                                    ->columnSpanFull()
                                    // Mengambil data dari relasi customer saat form dimuat
                                    ->formatStateUsing(function ($record) {
                                        // Jika record Rental ada dan punya relasi customer
                                        if ($record && $record->customer) {
                                            $path = $record->customer->foto_ktp;
                                            // Kembalikan dalam format array agar preview muncul
                                            return $path ? [$path] : [];
                                        }
                                        return [];
                                    })
                                    // Agar tidak mengganggu proses simpan otomatis ke tabel rentals
                                    ->dehydrated(false),
                            ])
                        ]),

                    // STEP 2: ITEM PENYEWAAN
                    Step::make('Item Penyewaan')
                        ->icon('heroicon-o-shopping-cart')
                        ->schema([
                            
                            Section::make('Waktu Sewa')
                                ->schema([
                                    Forms\Components\DatePicker::make('tgl_sewa')
                                        ->required()
                                        ->live()
                                        ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotalHarga($get, $set)),
                                    Forms\Components\DatePicker::make('tgl_kembali')
                                        ->required()
                                        ->live()
                                        ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotalHarga($get, $set)),
                                ])->columns(2),
                            
                            Forms\Components\Repeater::make('items')
                                ->relationship('items')
                                ->live()
                                ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotalHarga($get, $set))
                                ->schema([
                                    Forms\Components\Select::make('variant_id')
                                        ->label('Alat')
                                        ->options(ProductVariant::with('product')->get()->mapWithKeys(fn ($v) => [
                                            $v->id => "{$v->product->nama_alat} ({$v->size})"
                                        ]))
                                        ->required()
                                        ->live()
                                        ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                            $variant = ProductVariant::find($state);
                                            $set('harga_unit', $variant?->harga_per_hari ?? 0);
                                            self::updateTotalHarga($get, $set);
                                        }),

                                    Forms\Components\TextInput::make('qty')
                                        ->label('Jumlah')
                                        ->numeric()
                                        ->default(1)
                                        ->required()
                                        ->live()
                                        ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotalHarga($get, $set))
                                        ->rules([
                                            fn (Get $get): \Closure => function (string $attribute, $value, \Closure $fail) use ($get) {
                                                $variantId = $get('variant_id');
                                                $tglSewa = $get('../../tgl_sewa');
                                                $tglKembali = $get('../../tgl_kembali');
                                                // Ambil ID rental yang sedang diedit (null kalau lagi Create)
                                                $currentRentalId = $get('../../id'); 

                                                if (!$variantId || !$tglSewa || !$tglKembali) return;

                                                $variant = ProductVariant::find($variantId);
                                                if (!$variant) return;

                                                $tersewa = RentalItem::where('variant_id', $variantId)
                                                    ->whereHas('rental', function ($query) use ($tglSewa, $tglKembali, $currentRentalId) {
                                                        $query->whereIn('status', ['booking', 'diambil'])
                                                            // PENTING: Jangan hitung pesanan ini sendiri!
                                                            ->when($currentRentalId, fn($q) => $q->where('id', '!=', $currentRentalId))
                                                            ->where(function ($q) use ($tglSewa, $tglKembali) {
                                                                $q->whereBetween('tgl_sewa', [$tglSewa, $tglKembali])
                                                                  ->orWhereBetween('tgl_kembali', [$tglSewa, $tglKembali]);
                                                            });
                                                    })->sum('qty');

                                                $stokTersedia = $variant->stok_total - $tersewa;

                                                if ($value > $stokTersedia) {
                                                    $fail("Stok tidak cukup. Tersedia: {$stokTersedia} unit.");
                                                }
                                            },
                                        ])
                                        ->helperText(function (Get $get) {
                                            $variantId = $get('variant_id');
                                            $tglSewa = $get('../../tgl_sewa');
                                            $tglKembali = $get('../../tgl_kembali');
                                            $currentRentalId = $get('../../id');

                                            if (!$variantId) return "Pilih alat terlebih dahulu.";
                                            
                                            $variant = ProductVariant::find($variantId);
                                            if (!$variant) return null;

                                            $tersewa = RentalItem::where('variant_id', $variantId)
                                                ->whereHas('rental', function ($query) use ($currentRentalId) {
                                                    $query->whereIn('status', ['booking', 'diambil'])
                                                        ->when($currentRentalId, fn($q) => $q->where('id', '!=', $currentRentalId));
                                                })->sum('qty');

                                            $sisa = $variant->stok_total - $tersewa;
                                            return "Tersedia di tanggal tsb: {$sisa} unit (Gudang: {$variant->stok_total})";
                                        }),
                                    Forms\Components\Hidden::make('harga_unit')->dehydrated(),
                                    Forms\Components\Hidden::make('subtotal')->dehydrated(),
                                ])->columns(2),

                            Forms\Components\Placeholder::make('display_total')
                                ->label('Total Biaya Sementara')
                                ->content(fn (Get $get) => 'Rp ' . number_format($get('total_bayar') ?? 0, 0, ',', '.')),
                        ]),

                    // STEP 3: STATUS & PEMBAYARAN
                    Step::make('Status Akhir')
                        ->icon('heroicon-o-check-circle')
                        ->schema([
                            Section::make()->schema([
                                Forms\Components\Select::make('status')
                                    ->options([
                                        'booking' => 'Booking',
                                        'diambil' => 'Diambil',
                                        'kembali' => 'Kembali',
                                        'selesai' => 'Selesai',
                                        'cancel' => 'Cancel',
                                    ])->default('booking')->required(),
                                Forms\Components\Select::make('payment_status')
                                    ->options([
                                        'belum_bayar' => 'Belum Bayar',
                                        'sudah_bayar' => 'Sudah Bayar',
                                    ])->default('belum_bayar')->required(),
                                Forms\Components\TextInput::make('total_bayar')
                                    ->label('Total Biaya Sewa (Final)')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->readonly()
                                    ->dehydrated(),
                            ])->columns(2)
                        ]),
                ])->columnSpanFull()->skippable()
            ]);
    }

    public static function table(Table $table): Table
    {
        return RentalsTable::configure($table)
            ->defaultGroup('status')
            // Tetap kosongkan recordClasses agar background full sebarisnya hilang
            ->recordClasses(fn (Rental $record) => null)
            ->columns([
                Tables\Columns\TextColumn::make('kode_booking')
                    ->label('Booking Code')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('customer.nama')
                    ->label('Pelanggan')
                    ->description(fn ($record): string => "WA: " . $record->customer->whatsapp),
                
                TextColumn::make('tgl_sewa')
                    ->label('Tgl Sewa')
                    ->date('d M Y'),

                TextColumn::make('tgl_kembali')
                    ->label('Tgl Kembali')
                    ->date('d M Y'),
                
                TextColumn::make('items_summary')
                    ->label('Items')
                    ->state(function (Rental $record) {
                        return $record->items->map(function ($item) {
                            $namaAlat = $item->variant->product->nama_alat;
                            $size = $item->variant->size;
                            $qty = $item->qty;

                            return "{$namaAlat} [{$size}] ({$qty}x)";
                        })->toArray();
                    })
                    ->listWithLineBreaks()
                    ->bulleted(),

                // BAGIAN UTAMA DENGAN INLINE STYLE INJECTION
                Tables\Columns\SelectColumn::make('status')
                    ->label('Status Sewa')
                    ->options(function (Rental $record) {
                        return match ($record->status) {
                            'booking' => [
                                'booking' => 'Booking',
                                'diambil' => 'Diambil',
                                'cancel'  => 'Cancel',
                            ],
                            'diambil' => [
                                'diambil' => 'Diambil',
                                'kembali' => 'Kembali',
                            ],
                            'kembali' => [ 'kembali' => 'Kembali'],
                            'selesai' => ['selesai' => 'Selesai'],
                            'cancel'  => ['cancel' => 'Cancel'],
                            default   => [],
                        };
                    })
                    ->disabled(fn (Rental $record) => in_array($record->status, ['kembali', 'selesai', 'cancel']))
                    ->selectablePlaceholder(false)
                    
                    // 1. Bersihkan pembungkus luar
                    ->extraAttributes([
                        'style' => 'padding: 0 !important; background: transparent !important; border: none !important;'
                    ])
                    
                    // 2. Warnai LANGSUNG bagian dalam kotak input select-nya
                    ->extraInputAttributes(function (Rental $record) {
                        $bgColor = match ($record->status) {
                            'booking' => '#f59e0b',   // Oranye
                            'diambil' => '#2563eb',   // Biru
                            'kembali' => '#14940d',   // Toska
                            'selesai' => '#0891b2',   // Hijau
                            'cancel'  => '#e11d48',   // Merah
                            default   => '#6b7280',
                        };

                        return [
                            'style' => "
                                background-color: {$bgColor} !important;
                                color: #ffffff !important;
                                font-weight: 600 !important;
                                border-color: {$bgColor} !important;
                                border-radius: 0.375rem !important;
                                cursor: pointer;
                                opacity: 1 !important;
                                -webkit-text-fill-color: #ffffff !important;
                            ",
                        ];
                    }),

                Tables\Columns\TextColumn::make('total_bayar')
                    ->label('Total')
                    ->money('IDR')
                    ->description(fn () => new \Illuminate\Support\HtmlString("
                        <style>
                            .fi-ta-table select option,
                            table select option,
                            .fi-ta-record select option {
                                color: #111827 !important;
                                background-color: #ffffff !important;
                                -webkit-text-fill-color: #111827 !important;
                            }
                        </style>
                    ")),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'booking' => 'Booking',
                        'diambil' => 'Diambil',
                        'kembali' => 'Kembali',
                        'selesai' => 'Selesai',
                        'cancel'  => 'Cancel',
                    ]),
            ]);
    }
    
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->orderByRaw("CASE 
                WHEN status = 'booking' THEN 1 
                WHEN status = 'diambil' THEN 2 
                WHEN status = 'kembali' THEN 3 
                WHEN status = 'selesai' THEN 4 
                WHEN status = 'cancel' THEN 5 
                ELSE 6 END")
            ->orderBy('updated_at', 'desc');
    }

    public static function updateTotalHarga(Get $get, Set $set): void
    {
        $tglSewa = $get('tgl_sewa');
        $tglKembali = $get('tgl_kembali');

        if (!$tglSewa || !$tglKembali) {
            $set('total_bayar', 0);
            return;
        }

        $durasi = Carbon::parse($tglSewa)->diffInDays(Carbon::parse($tglKembali));
        $durasi = $durasi < 1 ? 1 : $durasi; 

        $items = $get('items') ?? [];
        $totalKeseluruhan = 0;

        foreach ($items as $key => $item) {
            if (!empty($item['variant_id'])) {
                $variant = ProductVariant::find($item['variant_id']);
                if ($variant) {
                    $qty = (int)($item['qty'] ?? 1);
                    $hargaUnit = $variant->harga_per_hari;
                    $subtotal = ($hargaUnit * $qty) * $durasi;
                    
                    $set("items.{$key}.subtotal", $subtotal);
                    $set("items.{$key}.harga_unit", $hargaUnit);
                    
                    $totalKeseluruhan += $subtotal;
                }
            }
        }

        $set('total_bayar', $totalKeseluruhan);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'booking')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRentals::route('/'),
            'create' => CreateRental::route('/create'),
            'edit' => EditRental::route('/{record}/edit'),
        ];
    }
}