<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationLabel = 'Pesanan';

    protected static ?string $modelLabel = 'Pesanan';

    protected static ?string $pluralModelLabel = 'Pesanan';

    protected static ?int $navigationSort = 0;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Pemesan')
                    ->schema([
                        Forms\Components\TextInput::make('nama_pemesan')
                            ->label('Nama Pemesan')
                            ->required()
                            ->maxLength(100),

                        Forms\Components\TextInput::make('no_hp')
                            ->label('No HP')
                            ->tel()
                            ->required()
                            ->maxLength(20),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Detail Pesanan')
                    ->schema([
                        Forms\Components\Select::make('catalog_id')
                            ->label('Katalog')
                            ->relationship('catalog', 'name')
                            ->searchable()
                            ->preload()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $catalog = \App\Models\Catalog::find($state);
                                    if ($catalog) {
                                        $set('total_harga', $catalog->price);
                                        $set('pesanan', $catalog->name);
                                    }
                                }
                            }),

                        Forms\Components\Select::make('account_id')
                            ->label('Akun Bank Tujuan')
                            ->relationship('account', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\Textarea::make('pesanan')
                            ->label('Pesanan (Tulis sesuai Catalog)')
                            ->rows(2)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('request')
                            ->label('Request (jika ada)')
                            ->rows(2)
                            ->placeholder('Contoh: anniversary 2th')
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('ucapan')
                            ->label('Ucapan (jika ada)')
                            ->rows(3)
                            ->placeholder('Contoh: ucapan pke anniv itu aja kak')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('total_harga')
                            ->label('Total Harga')
                            ->numeric()
                            ->prefix('Rp')
                            ->step(0.01),
                    ]),

                Forms\Components\Section::make('Jadwal Pengambilan')
                    ->schema([
                        Forms\Components\DatePicker::make('tanggal_pengambilan')
                            ->label('Tanggal Pengambilan')
                            ->required()
                            ->native(false),

                        Forms\Components\TimePicker::make('waktu_pengambilan')
                            ->label('Waktu Pengambilan')
                            ->seconds(false),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Metode Pengiriman')
                    ->schema([
                        Forms\Components\Select::make('metode_pengambilan')
                            ->label('Metode Pengambilan')
                            ->options([
                                'COD' => 'COD',
                                'Self Pickup' => 'Self Pickup',
                                'Gojek' => 'Gojek',
                                'Grab' => 'Grab',
                            ])
                            ->default('COD')
                            ->required()
                            ->reactive()
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('nama_penerima')
                            ->label('Nama Penerima')
                            ->maxLength(100)
                            ->visible(fn ($get) => in_array($get('metode_pengambilan'), ['Gojek', 'Grab'])),

                        Forms\Components\TextInput::make('no_hp_penerima')
                            ->label('No HP Penerima')
                            ->tel()
                            ->maxLength(20)
                            ->visible(fn ($get) => in_array($get('metode_pengambilan'), ['Gojek', 'Grab'])),

                        Forms\Components\Textarea::make('alamat_gosend')
                            ->label('Alamat Gosend')
                            ->rows(3)
                            ->columnSpanFull()
                            ->visible(fn ($get) => in_array($get('metode_pengambilan'), ['Gojek', 'Grab'])),

                        Forms\Components\TimePicker::make('jam_gosend')
                            ->label('Jam Gosend')
                            ->seconds(false)
                            ->visible(fn ($get) => in_array($get('metode_pengambilan'), ['Gojek', 'Grab'])),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Status & Catatan')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status Pesanan')
                            ->options([
                                'pending' => 'Pending',
                                'confirmed' => 'Confirmed',
                                'processing' => 'Processing',
                                'ready' => 'Ready',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ])
                            ->default('pending')
                            ->required(),

                        Forms\Components\Textarea::make('catatan_admin')
                            ->label('Catatan Admin')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('nama_pemesan')
                    ->label('Nama Pemesan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('no_hp')
                    ->label('No HP')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('catalog.name')
                    ->label('Katalog')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('tanggal_pengambilan')
                    ->label('Tgl Ambil')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('metode_pengambilan')
                    ->label('Metode')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'COD' => 'warning',
                        'Self Pickup' => 'info',
                        'Gojek' => 'success',
                        'Grab' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'danger' => 'cancelled',
                        'warning' => 'pending',
                        'info' => 'confirmed',
                        'primary' => 'processing',
                        'success' => fn ($state) => in_array($state, ['ready', 'completed']),
                    ]),

                Tables\Columns\TextColumn::make('total_harga')
                    ->label('Total')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'processing' => 'Processing',
                        'ready' => 'Ready',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),

                Tables\Filters\SelectFilter::make('metode_pengambilan')
                    ->label('Metode')
                    ->options([
                        'COD' => 'COD',
                        'Self Pickup' => 'Self Pickup',
                        'Gojek' => 'Gojek',
                        'Grab' => 'Grab',
                    ]),

                Tables\Filters\Filter::make('tanggal_pengambilan')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn($q, $date) => $q->whereDate('tanggal_pengambilan', '>=', $date))
                            ->when($data['until'], fn($q, $date) => $q->whereDate('tanggal_pengambilan', '<=', $date));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Data Pemesan')
                    ->schema([
                        Infolists\Components\TextEntry::make('nama_pemesan')->label('Nama'),
                        Infolists\Components\TextEntry::make('no_hp')->label('No HP'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Detail Pesanan')
                    ->schema([
                        Infolists\Components\TextEntry::make('catalog.name')->label('Katalog'),
                        Infolists\Components\TextEntry::make('pesanan')->label('Pesanan'),
                        Infolists\Components\TextEntry::make('request')->label('Request'),
                        Infolists\Components\TextEntry::make('ucapan')->label('Ucapan'),
                        Infolists\Components\TextEntry::make('total_harga')->label('Total Harga')->money('IDR'),
                    ]),

                Infolists\Components\Section::make('Jadwal Pengambilan')
                    ->schema([
                        Infolists\Components\TextEntry::make('tanggal_pengambilan')->label('Tanggal')->date('d M Y'),
                        Infolists\Components\TextEntry::make('waktu_pengambilan')->label('Waktu')->time('H:i'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Metode Pengiriman')
                    ->schema([
                        Infolists\Components\TextEntry::make('metode_pengambilan')->label('Metode')->badge(),
                        Infolists\Components\TextEntry::make('nama_penerima')->label('Nama Penerima'),
                        Infolists\Components\TextEntry::make('no_hp_penerima')->label('No HP Penerima'),
                        Infolists\Components\TextEntry::make('alamat_gosend')->label('Alamat')->columnSpanFull(),
                        Infolists\Components\TextEntry::make('jam_gosend')->label('Jam Gosend')->time('H:i'),
                    ]),

                Infolists\Components\Section::make('Status')
                    ->schema([
                        Infolists\Components\TextEntry::make('status')->label('Status')->badge(),
                        Infolists\Components\TextEntry::make('catatan_admin')->label('Catatan Admin')->columnSpanFull(),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
