<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AccountTransactionResource\Pages;
use App\Models\AccountTransaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AccountTransactionResource extends Resource
{
    protected static ?string $model = AccountTransaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Laporan Transaksi';

    protected static ?string $modelLabel = 'Laporan';

    protected static ?string $pluralModelLabel = 'Laporan Transaksi';

    public static function canCreate(): bool
    {
        return false;
    }

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationGroup = 'Keuangan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Select::make('account_id')
                            ->label('Akun')
                            ->relationship('account', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText('Pilih akun untuk transaksi ini'),

                        Forms\Components\Select::make('order_id')
                            ->label('Order (Opsional)')
                            ->relationship('order', 'nama_pemesan')
                            ->searchable()
                            ->preload()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $order = \App\Models\Order::find($state);
                                    if ($order) {
                                        $set('amount', $order->total_harga);
                                        $set('description', 'Pembayaran pesanan #' . $order->id . ' - ' . $order->nama_pemesan);
                                        $set('type', 'in');
                                    }
                                }
                            })
                            ->helperText('Pilih jika transaksi terkait dengan pesanan'),

                        Forms\Components\Select::make('type')
                            ->label('Tipe Transaksi')
                            ->options([
                                'in' => 'Masuk (In)',
                                'out' => 'Keluar (Out)',
                            ])
                            ->required()
                            ->native(false)
                            ->reactive(),

                        Forms\Components\TextInput::make('amount')
                            ->label('Jumlah')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->step(0.01),

                        Forms\Components\DatePicker::make('transaction_date')
                            ->label('Tanggal Transaksi')
                            ->required()
                            ->default(now())
                            ->native(false),

                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->required()
                            ->maxLength(255)
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Contoh: Pembayaran pesanan, Pembelian bahan, Transfer ke supplier'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                // Query untuk menggabungkan cash in dan cash out
                $query->selectRaw("
                    account_transactions.id,
                    account_transactions.account_id,
                    account_transactions.order_id,
                    account_transactions.type,
                    account_transactions.amount,
                    account_transactions.description,
                    account_transactions.transaction_date,
                    account_transactions.created_at,
                    COALESCE(cash_in.description, cash_out.description, account_transactions.description) as source_description,
                    CASE
                        WHEN cash_in.id IS NOT NULL THEN 'Cash In'
                        WHEN cash_out.id IS NOT NULL THEN 'Cash Out'
                        ELSE 'Manual'
                    END as source_type
                ")
                ->leftJoin('cash_in', function($join) {
                    $join->on('account_transactions.account_id', '=', 'cash_in.account_id')
                         ->whereRaw('DATE(account_transactions.transaction_date) = DATE(cash_in.date)')
                         ->whereColumn('account_transactions.amount', 'cash_in.amount')
                         ->where('account_transactions.type', 'in');
                })
                ->leftJoin('cash_out', function($join) {
                    $join->on('account_transactions.account_id', '=', 'cash_out.account_id')
                         ->whereRaw('DATE(account_transactions.transaction_date) = DATE(cash_out.date)')
                         ->whereColumn('account_transactions.amount', 'cash_out.amount')
                         ->where('account_transactions.type', 'out');
                });
            })
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('account.name')
                    ->label('Akun')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\BadgeColumn::make('source_type')
                    ->label('Sumber')
                    ->colors([
                        'success' => 'Cash In',
                        'danger' => 'Cash Out',
                        'warning' => 'Manual',
                    ]),

                Tables\Columns\BadgeColumn::make('type')
                    ->label('Tipe')
                    ->colors([
                        'success' => 'in',
                        'danger' => 'out',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'in' => 'Masuk',
                        'out' => 'Keluar',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Jumlah')
                    ->sortable()
                    ->color(fn ($record) => $record->type === 'in' ? 'success' : 'danger')
                    ->formatStateUsing(fn ($record) => ($record->type === 'out' ? '- ' : '+ ') . 'Rp ' . number_format($record->amount, 0, ',', '.'))
                    ->summarize([
                        Tables\Columns\Summarizers\Summarizer::make()
                            ->label('Saldo')
                            ->using(function ($query) {
                                $in = $query->where('type', 'in')->sum('amount');
                                $out = $query->where('type', 'out')->sum('amount');
                                $balance = $in - $out;
                                return 'Rp ' . number_format($balance, 0, ',', '.');
                            }),
                    ]),

                Tables\Columns\TextColumn::make('description')
                    ->label('Deskripsi')
                    ->searchable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('transaction_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('account')
                    ->label('Akun')
                    ->relationship('account', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('type')
                    ->label('Tipe')
                    ->options([
                        'in' => 'Masuk',
                        'out' => 'Keluar',
                    ]),

                Tables\Filters\Filter::make('transaction_date')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn($q, $date) => $q->whereDate('account_transactions.transaction_date', '>=', $date))
                            ->when($data['until'], fn($q, $date) => $q->whereDate('account_transactions.transaction_date', '<=', $date));
                    }),
            ])
            ->actions([])
            ->bulkActions([])
            ->defaultSort('transaction_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAccountTransactions::route('/'),
            'create' => Pages\CreateAccountTransaction::route('/create'),
            'edit' => Pages\EditAccountTransaction::route('/{record}/edit'),
        ];
    }
}
