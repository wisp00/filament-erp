<?php

namespace App\Filament\Widgets;

use App\Support\SalesReport;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SaleStatsOverview extends StatsOverviewWidget
{
    use HasWidgetShield;

    protected static ?int $sort = 1;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $revenue = SalesReport::REVENUE;
        $stats = [];

        foreach (SalesReport::PERIODS as $period => $label) {
            $row = SalesReport::between($period)
                ->selectRaw("COUNT(*) as sale_count, COALESCE(SUM({$revenue}), 0) as sale_revenue")
                ->first();

            $stats[] = Stat::make($label, SalesReport::rupiah($row->sale_revenue))
                ->description(number_format((int) $row->sale_count, 0, ',', '.') . ' penjualan')
                ->descriptionIcon('heroicon-m-shopping-cart');
        }

        return $stats;
    }
}