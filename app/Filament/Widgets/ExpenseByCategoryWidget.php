<?php

namespace App\Filament\Widgets;

use App\Models\CashOut;
use Filament\Widgets\ChartWidget;

class ExpenseByCategoryWidget extends ChartWidget
{
    protected static ?string $heading = '📈 Pengeluaran per Kategori (Bulan Ini)';

    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $categories = [
            'Bahan Baku',
            'Operasional',
            'Gaji',
            'Transportasi',
            'Utilitas',
            'Pemasaran',
            'Peralatan',
            'Lainnya',
        ];

        $data = [];
        $colors = [
            '#ec4899', // pink
            '#f472b6', // light pink
            '#fb7185', // rose
            '#fda4af', // light rose
            '#fbbf24', // yellow
            '#60a5fa', // blue
            '#34d399', // green
            '#a78bfa', // purple
        ];

        foreach ($categories as $category) {
            $amount = CashOut::where('category', $category)
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->sum('amount');
            $data[] = $amount;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pengeluaran',
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $categories,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'right',
                ],
                'tooltip' => [
                    'callbacks' => [
                        'label' => 'function(context) {
                            return context.label + ": Rp " + context.parsed.toLocaleString("id-ID");
                        }',
                    ],
                ],
            ],
        ];
    }
}
