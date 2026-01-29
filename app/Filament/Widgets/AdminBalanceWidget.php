<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\CashIn;
use App\Models\CashOut;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class AdminBalanceWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('👥 Saldo per Admin')
            ->query(
                User::query()
                    ->with(['cashIns', 'cashOuts'])
                    ->withCount(['cashIns', 'cashOuts'])
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Admin')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->icon('heroicon-o-user-circle')
                    ->iconColor('primary'),

                Tables\Columns\BadgeColumn::make('role')
                    ->label('Role')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'superadmin' => 'Super Admin',
                        'admin' => 'Admin',
                        default => $state,
                    })
                    ->colors([
                        'danger' => 'superadmin',
                        'info' => 'admin',
                    ]),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->icon('heroicon-o-envelope')
                    ->color('gray'),

                Tables\Columns\TextColumn::make('total_cash_in')
                    ->label('Total Pemasukan')
                    ->getStateUsing(function (User $record) {
                        return CashIn::where('user_id', $record->id)->sum('amount');
                    })
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->color('success')
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('total_cash_out')
                    ->label('Total Pengeluaran')
                    ->getStateUsing(function (User $record) {
                        return CashOut::where('user_id', $record->id)->sum('amount');
                    })
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->color('danger')
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('balance')
                    ->label('Saldo')
                    ->getStateUsing(function (User $record) {
                        $cashIn = CashIn::where('user_id', $record->id)->sum('amount');
                        $cashOut = CashOut::where('user_id', $record->id)->sum('amount');
                        return $cashIn - $cashOut;
                    })
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->weight('bold')
                    ->size('lg')
                    ->color(fn ($state) => $state >= 0 ? 'success' : 'danger'),

                Tables\Columns\TextColumn::make('cash_ins_count')
                    ->label('Transaksi Masuk')
                    ->alignCenter()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('cash_outs_count')
                    ->label('Transaksi Keluar')
                    ->alignCenter()
                    ->badge()
                    ->color('danger'),
            ])
            ->defaultSort('name', 'asc');
    }
}
