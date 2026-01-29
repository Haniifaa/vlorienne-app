<?php

namespace App\Filament\Widgets;

use App\Models\CashIn;
use App\Models\CashOut;
use App\Models\Order;
use App\Models\Account;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // Calculate totals
        $totalCashIn = CashIn::sum('amount');
        $totalCashOut = CashOut::sum('amount');
        $profit = $totalCashIn - $totalCashOut;

        // Calculate this month
        $thisMonthCashIn = CashIn::whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('amount');
        $thisMonthCashOut = CashOut::whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('amount');
        $thisMonthProfit = $thisMonthCashIn - $thisMonthCashOut;

        // Total orders
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'belum_dibayar')->count();

        return [
            Stat::make('Total Pemasukan', 'Rp ' . number_format($totalCashIn, 0, ',', '.'))
                ->description('Bulan ini: Rp ' . number_format($thisMonthCashIn, 0, ',', '.'))
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart([7000000, 8000000, 7500000, 9000000, $thisMonthCashIn]),

            Stat::make('Total Pengeluaran', 'Rp ' . number_format($totalCashOut, 0, ',', '.'))
                ->description('Bulan ini: Rp ' . number_format($thisMonthCashOut, 0, ',', '.'))
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger')
                ->chart([5000000, 6000000, 5500000, 6500000, $thisMonthCashOut]),

            Stat::make('Laba Bersih', 'Rp ' . number_format($profit, 0, ',', '.'))
                ->description('Bulan ini: Rp ' . number_format($thisMonthProfit, 0, ',', '.'))
                ->descriptionIcon($thisMonthProfit >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($profit >= 0 ? 'success' : 'danger')
                ->chart([2000000, 2500000, 2000000, 2500000, $thisMonthProfit]),

            Stat::make('Total Pesanan', $totalOrders)
                ->description($pendingOrders . ' pesanan belum dibayar')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info')
                ->chart([10, 15, 20, 25, $totalOrders]),
        ];
    }
}
