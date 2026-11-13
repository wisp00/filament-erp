<?php

namespace App\Filament\Resources\Sales\Widgets;

use App\Models\Sale;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SaleOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Transaksi', Sale::count())
                ->description('Seluruh pesanan')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info'),

            Stat::make('Total Pendapatan', 'Rp ' . number_format(Sale::sum('total'), 0, ',', '.'))
                ->description('Total kotor penjualan')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Belum Lunas', 'Rp ' . number_format(Sale::where('payment_status', '!=', 'paid')->sum('total') - Sale::where('payment_status', '!=', 'paid')->sum('amount_paid'), 0, ',', '.'))
                ->description('Sisa tagihan pelanggan')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color('danger'),
        ];
    }
}