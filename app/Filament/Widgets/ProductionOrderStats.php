<?php

namespace App\Filament\Widgets;

use App\Models\ProductionOrder;
use App\Support\ChartPeriod;
use App\Support\ProductionStages;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class ProductionOrderStats extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;   // shown on the Production Order list page only

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $now = now(ChartPeriod::TZ);
        $today = $now->toDateString();
        $weekEndExclusive = $now->copy()->addDays(8)->toDateString();   // today + 7 days, inclusive
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();

        $active = fn () => ProductionOrder::query()->whereIn('status', ProductionStages::activeValues());

        $activeCount = $active()->count();
        $activePcs = (int) $active()->sum('planned_quantity');
        $late = $active()->where('estimated_finish_date', '<', $today)->count();
        $dueSoon = $active()
            ->where('estimated_finish_date', '>=', $today)
            ->where('estimated_finish_date', '<', $weekEndExclusive)
            ->count();

        $output = ChartPeriod::inRange(
            DB::table('production_outputs')
                ->join('production_orders', 'production_orders.id', '=', 'production_outputs.production_order_id')
                ->whereIn('production_orders.status', ProductionStages::doneValues()),
            'production_outputs.produced_date', $monthStart, $monthEnd,
        )->selectRaw('COALESCE(SUM(production_outputs.quantity), 0) as good, COALESCE(SUM(production_outputs.defective_quantity), 0) as bad')->first();

        $good = (int) $output->good;
        $bad = (int) $output->bad;
        $rejectRate = ($good + $bad) > 0 ? round($bad / ($good + $bad) * 100, 1) : 0;

        return [
            Stat::make('Order Aktif', number_format($activeCount, 0, ',', '.'))
                ->description(number_format($activePcs, 0, ',', '.') . ' pcs target')
                ->descriptionIcon('heroicon-m-scissors'),

            Stat::make('Terlambat', number_format($late, 0, ',', '.'))
                ->description($late > 0 ? 'Lewat estimasi selesai' : 'Semua sesuai jadwal')
                ->descriptionIcon($late > 0 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle')
                ->color($late > 0 ? 'danger' : 'success'),

            Stat::make('Jatuh Tempo 7 Hari', number_format($dueSoon, 0, ',', '.'))
                ->description('Estimasi selesai minggu ini')
                ->descriptionIcon('heroicon-m-clock')
                ->color($dueSoon > 0 ? 'warning' : 'gray'),

            Stat::make('Hasil Bulan Ini', number_format($good, 0, ',', '.') . ' pcs')
                ->description('Reject ' . $rejectRate . '% · ' . number_format($bad, 0, ',', '.') . ' pcs cacat')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color($rejectRate > 5 ? 'warning' : 'success'),
        ];
    }
}