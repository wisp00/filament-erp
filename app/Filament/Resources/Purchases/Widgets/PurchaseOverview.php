<?php

namespace App\Filament\Resources\Purchases\Widgets;

use App\Models\Purchase;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PurchaseOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Transaksi', Purchase::count())
                ->description('Seluruh Pembelian')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info'),

            Stat::make('Total Pembelian', 'Rp ' . number_format(Purchase::sum('total'), 0, ',', '.'))
                ->description('Total Pembelian Bahan dan Material')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Belum Lunas', 'Rp ' . number_format(Purchase::where('payment_status', '!=', 'paid')->sum('total') - Purchase::where('payment_status', '!=', 'paid')->sum('amount_paid'), 0, ',', '.'))
                ->description('Sisa tagihan Bahan')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color('danger'),
        ];
    }
}