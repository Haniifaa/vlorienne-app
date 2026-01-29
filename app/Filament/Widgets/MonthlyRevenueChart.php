<?php

namespace App\Filament\Widgets;

use App\Models\CashIn;
use App\Models\CashOut;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class MonthlyRevenueChart extends ChartWidget
{
    protected static ?string $heading = '📊 Pemasukan & Pengeluaran (6 Bulan Terakhir)';

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        // Get last 6 months data
        $months = [];
        $cashInData = [];
        $cashOutData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');

            $cashIn = CashIn::whereYear('date', $date->year)
                ->whereMonth('date', $date->month)
                ->sum('amount');
            $cashInData[] = $cashIn;

            $cashOut = CashOut::whereYear('date', $date->year)
                ->whereMonth('date', $date->month)
                ->sum('amount');
            $cashOutData[] = $cashOut;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pemasukan',
                    'data' => $cashInData,
                    'backgroundColor' => 'rgba(34, 197, 94, 0.2)',
                    'borderColor' => 'rgb(34, 197, 94)',
                    'borderWidth' => 2,
                    'tension' => 0.3,
                    'fill' => true,
                ],
                [
                    'label' => 'Pengeluaran',
                    'data' => $cashOutData,
                    'backgroundColor' => 'rgba(239, 68, 68, 0.2)',
                    'borderColor' => 'rgb(239, 68, 68)',
                    'borderWidth' => 2,
                    'tension' => 0.3,
                    'fill' => true,
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'callback' => 'function(value) { return "Rp " + value.toLocaleString("id-ID"); }',
                    ],
                ],
            ],
        ];
    }
}
