<?php

namespace App\Filament\Widgets;

use App\Models\Salary;
use Filament\Widgets\ChartWidget;

class SalaryTrendChart extends ChartWidget
{
    protected static ?string $heading = '💰 Trend Gaji Karyawan (6 Bulan Terakhir)';

    protected static ?int $sort = 6;

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $months = [];
        $salaryData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');

            $total = Salary::where('year', $date->year)
                ->where('month', $date->month)
                ->sum('total_salary');
            $salaryData[] = $total;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Gaji',
                    'data' => $salaryData,
                    'backgroundColor' => 'rgba(236, 72, 153, 0.2)',
                    'borderColor' => 'rgb(236, 72, 153)',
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
