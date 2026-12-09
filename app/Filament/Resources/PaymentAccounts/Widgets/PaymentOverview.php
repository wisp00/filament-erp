<?php

namespace App\FIlament\Resources\PaymentAccounts\Widgets;

use App\Models\PaymentAccount;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PaymentOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Akun', PaymentAccount::count())
                ->description('Seluruh Akun')
                ->color('info'),
            Stat::make('Total Aset', 'Rp ' . number_format(PaymentAccount::sum('current_balance'), 0, ',', '.'))
                ->description('Total keseluruhan saldo')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            Stat::make('Saldo Rekening', 'RP '. number_format(PaymentAccount::where('type', '=', 'bank')->sum('current_balance'), 0,',','.'))
                ->description('Total keseluruhan saldo bank')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
        ];
    }
}