<?php

namespace App\Filament\Widgets;

use App\Models\Account;
use App\Models\AccountTransaction;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class AccountBalanceWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('💰 Saldo Akun')
            ->query(
                Account::query()
                    ->with(['user', 'accountTransactions'])
                    ->withCount('accountTransactions')
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Akun')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->icon(fn (Account $record) => match($record->type) {
                        'bank' => 'heroicon-o-building-library',
                        'ewallet' => 'heroicon-o-device-phone-mobile',
                        'cash' => 'heroicon-o-banknotes',
                        default => 'heroicon-o-wallet',
                    })
                    ->iconColor('primary'),

                Tables\Columns\BadgeColumn::make('type')
                    ->label('Tipe')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'bank' => 'Bank',
                        'ewallet' => 'E-Wallet',
                        'cash' => 'Cash',
                        default => $state,
                    })
                    ->colors([
                        'info' => 'bank',
                        'success' => 'ewallet',
                        'warning' => 'cash',
                    ]),

                Tables\Columns\TextColumn::make('holder_name')
                    ->label('Pemilik')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Admin')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('balance')
                    ->label('Saldo')
                    ->getStateUsing(function (Account $record) {
                        $cashIn = AccountTransaction::where('account_id', $record->id)
                            ->where('type', 'in')
                            ->sum('amount');
                        $cashOut = AccountTransaction::where('account_id', $record->id)
                            ->where('type', 'out')
                            ->sum('amount');
                        return $cashIn - $cashOut;
                    })
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->weight('bold')
                    ->size('lg')
                    ->color(fn ($state) => $state >= 0 ? 'success' : 'danger'),

                Tables\Columns\TextColumn::make('account_transactions_count')
                    ->label('Transaksi')
                    ->alignCenter()
                    ->badge()
                    ->color('info'),
            ])
            ->defaultSort('name', 'asc');
    }
}
