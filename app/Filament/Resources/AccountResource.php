<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AccountResource\Pages;
use App\Models\Account;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AccountResource extends Resource
{
    protected static ?string $model = Account::class;

    protected static ?string $navigationIcon = 'heroicon-o-wallet';

    protected static ?string $navigationLabel = 'Akun Pembayaran';

    protected static ?string $modelLabel = 'Akun';

    protected static ?string $pluralModelLabel = 'Akun Pembayaran';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationGroup = 'Keuangan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Akun')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Contoh: BCA Admin 1, Dana Admin 2')
                            ->helperText('Nama untuk mengidentifikasi akun ini'),

                        Forms\Components\Select::make('type')
                            ->label('Tipe')
                            ->options([
                                'bank' => 'Bank',
                                'ewallet' => 'E-Wallet',
                                'cash' => 'Cash',
                            ])
                            ->required()
                            ->native(false),

                        Forms\Components\TextInput::make('holder_name')
                            ->label('Nama Pemegang')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Nama pemilik rekening/akun'),

                        Forms\Components\Select::make('user_id')
                            ->label('Admin Pemegang')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText('Admin yang bertanggung jawab atas akun ini'),
                    ])
                    ->columns(2),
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

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Akun')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\BadgeColumn::make('type')
                    ->label('Tipe')
                    ->colors([
                        'primary' => 'bank',
                        'success' => 'ewallet',
                        'warning' => 'cash',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'bank' => 'Bank',
                        'ewallet' => 'E-Wallet',
                        'cash' => 'Cash',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('holder_name')
                    ->label('Pemegang')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Admin')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Tipe')
                    ->options([
                        'bank' => 'Bank',
                        'ewallet' => 'E-Wallet',
                        'cash' => 'Cash',
                    ]),

                Tables\Filters\SelectFilter::make('user')
                    ->label('Admin')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAccounts::route('/'),
            'create' => Pages\CreateAccount::route('/create'),
            'edit' => Pages\EditAccount::route('/{record}/edit'),
        ];
    }
}
