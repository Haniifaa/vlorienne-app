<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SalaryResource\Pages;
use App\Models\Salary;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SalaryResource extends Resource
{
    protected static ?string $model = Salary::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationLabel = 'Gaji Karyawan';

    protected static ?string $modelLabel = 'Gaji';

    protected static ?string $pluralModelLabel = 'Gaji Karyawan';

    protected static ?string $navigationGroup = 'Keuangan';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Karyawan')
                    ->schema([
                        Forms\Components\TextInput::make('employee_name')
                            ->label('Nama Karyawan')
                            ->required()
                            ->maxLength(100),

                        Forms\Components\TextInput::make('position')
                            ->label('Posisi/Jabatan')
                            ->maxLength(100)
                            ->placeholder('Misal: Staff Toko, Driver, dll'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Periode Gaji')
                    ->schema([
                        Forms\Components\Select::make('month')
                            ->label('Bulan')
                            ->required()
                            ->options([
                                1 => 'Januari',
                                2 => 'Februari',
                                3 => 'Maret',
                                4 => 'April',
                                5 => 'Mei',
                                6 => 'Juni',
                                7 => 'Juli',
                                8 => 'Agustus',
                                9 => 'September',
                                10 => 'Oktober',
                                11 => 'November',
                                12 => 'Desember',
                            ])
                            ->default(now()->month)
                            ->native(false)
                            ->searchable(),

                        Forms\Components\TextInput::make('year')
                            ->label('Tahun')
                            ->required()
                            ->numeric()
                            ->default(now()->year)
                            ->minValue(2020)
                            ->maxValue(2100),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Rincian Gaji')
                    ->schema([
                        Forms\Components\TextInput::make('base_salary')
                            ->label('Gaji Pokok')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->step(0.01)
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $total = ($state ?? 0) + ($get('bonus') ?? 0) - ($get('deductions') ?? 0);
                                $set('total_salary', $total);
                            }),

                        Forms\Components\TextInput::make('bonus')
                            ->label('Bonus')
                            ->numeric()
                            ->prefix('Rp')
                            ->step(0.01)
                            ->default(0)
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $total = ($get('base_salary') ?? 0) + ($state ?? 0) - ($get('deductions') ?? 0);
                                $set('total_salary', $total);
                            })
                            ->helperText('Bonus lembur, THR, dll'),

                        Forms\Components\TextInput::make('deductions')
                            ->label('Potongan')
                            ->numeric()
                            ->prefix('Rp')
                            ->step(0.01)
                            ->default(0)
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $total = ($get('base_salary') ?? 0) + ($get('bonus') ?? 0) - ($state ?? 0);
                                $set('total_salary', $total);
                            })
                            ->helperText('Potongan BPJS, kasbon, dll'),

                        Forms\Components\TextInput::make('total_salary')
                            ->label('Total Gaji')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->step(0.01)
                            ->readOnly()
                            ->extraInputAttributes(['class' => 'font-bold text-lg'])
                            ->columnSpanFull(),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Status Pembayaran')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->required()
                            ->options([
                                'belum_dibayar' => 'Belum Dibayar',
                                'dibayar' => 'Sudah Dibayar',
                            ])
                            ->default('belum_dibayar')
                            ->native(false)
                            ->reactive(),

                        Forms\Components\DatePicker::make('paid_date')
                            ->label('Tanggal Bayar')
                            ->visible(fn (callable $get) => $get('status') === 'dibayar')
                            ->default(now()),

                        Forms\Components\Select::make('user_id')
                            ->label('Admin')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->default(auth()->id()),

                        Forms\Components\Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(3)
                            ->placeholder('Catatan tambahan jika ada')
                            ->columnSpanFull(),
                    ])
                    ->columns(3),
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

                Tables\Columns\TextColumn::make('employee_name')
                    ->label('Karyawan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->icon('heroicon-o-user')
                    ->iconColor('primary'),

                Tables\Columns\TextColumn::make('position')
                    ->label('Posisi')
                    ->searchable()
                    ->badge()
                    ->color('gray')
                    ->default('-'),

                Tables\Columns\TextColumn::make('period')
                    ->label('Periode')
                    ->searchable(['month', 'year'])
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->icon('heroicon-o-calendar'),

                Tables\Columns\TextColumn::make('base_salary')
                    ->label('Gaji Pokok')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('bonus')
                    ->label('Bonus')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->color('success')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('deductions')
                    ->label('Potongan')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->color('danger')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('total_salary')
                    ->label('Total Gaji')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->weight('bold')
                    ->color('success')
                    ->summarize([
                        Tables\Columns\Summarizers\Sum::make()
                            ->formatStateUsing(fn ($state) => 'Total: Rp ' . number_format($state, 0, ',', '.')),
                    ]),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'danger' => 'belum_dibayar',
                        'success' => 'dibayar',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'belum_dibayar' => 'Belum Dibayar',
                        'dibayar' => 'Sudah Dibayar',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('paid_date')
                    ->label('Tgl Bayar')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable()
                    ->default('-'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Admin')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('month')
                    ->label('Bulan')
                    ->options([
                        1 => 'Januari',
                        2 => 'Februari',
                        3 => 'Maret',
                        4 => 'April',
                        5 => 'Mei',
                        6 => 'Juni',
                        7 => 'Juli',
                        8 => 'Agustus',
                        9 => 'September',
                        10 => 'Oktober',
                        11 => 'November',
                        12 => 'Desember',
                    ]),

                Tables\Filters\SelectFilter::make('year')
                    ->label('Tahun')
                    ->options(function () {
                        $years = range(now()->year, 2020);
                        return array_combine($years, $years);
                    }),

                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'belum_dibayar' => 'Belum Dibayar',
                        'dibayar' => 'Sudah Dibayar',
                    ]),

                Tables\Filters\Filter::make('employee_name')
                    ->form([
                        Forms\Components\TextInput::make('employee_name')
                            ->label('Nama Karyawan'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['employee_name'], fn($q, $name) => $q->where('employee_name', 'like', "%{$name}%"));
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
            ->defaultSort('year', 'desc')
            ->defaultSort('month', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSalaries::route('/'),
            'create' => Pages\CreateSalary::route('/create'),
            'edit' => Pages\EditSalary::route('/{record}/edit'),
        ];
    }
}
