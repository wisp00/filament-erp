<?php

namespace App\Filament\Widgets;

use App\Models\ProductionOrder;
use App\Support\ChartPeriod;
use App\Support\ProductionStages;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class ProductionStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 8;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $now = now(ChartPeriod::TZ);
        $today = $now->toDateString();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();

        $active = fn () => ProductionOrder::query()->whereIn('status', ProductionStages::activeValues());

        $activeCount = $active()->count();
        $activePcs = (int) $active()->sum('planned_quantity');
        $late = $active()->where('estimated_finish_date', '<', $today)->count();

        $doneCount = ChartPeriod::inRange(
            ProductionOrder::query()->whereIn('status', ProductionStages::doneValues()),
            'actual_finish_date', $monthStart, $monthEnd,
        )->count();

        $output = ChartPeriod::inRange(
            DB::table('production_outputs')
                ->join('production_orders', 'production_orders.id', '=', 'production_outputs.production_order_id')
                ->whereIn('production_orders.status', ProductionStages::doneValues()),
            'production_outputs.produced_date', $monthStart, $monthEnd,
        )->selectRaw('COALESCE(SUM(production_outputs.quantity), 0) as good, COALESCE(SUM(production_outputs.defective_quantity), 0) as bad')->first();

        $good = (int) $output->good;
        $bad = (int) $output->bad;
        $rejectRate = ($good + $bad) > 0 ? round($bad / ($good + $bad) * 100, 1) : 0;

        $unpaid = DB::table('production_tasks')
            ->whereNull('payroll_id')
            ->selectRaw('COALESCE(SUM(total_amount), 0) as amount, COUNT(*) as tasks')
            ->first();

        return [
            Stat::make('Order Aktif', number_format($activeCount, 0, ',', '.'))
                ->description(number_format($activePcs, 0, ',', '.') . ' pcs direncanakan')
                ->descriptionIcon('heroicon-m-scissors'),

            Stat::make('Order Terlambat', number_format($late, 0, ',', '.'))
                ->description($late > 0 ? 'Lewat estimasi selesai' : 'Semua sesuai jadwal')
                ->descriptionIcon($late > 0 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle')
                ->color($late > 0 ? 'danger' : 'success'),

            Stat::make('Selesai Bulan Ini', number_format($doneCount, 0, ',', '.') . ' order')
                ->description(number_format($good, 0, ',', '.') . ' pcs bagus · reject ' . $rejectRate . '%')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color($rejectRate > 5 ? 'warning' : 'success'),

            Stat::make('Upah Belum Dibayar', ChartPeriod::rupiah($unpaid->amount))
                ->description(number_format((int) $unpaid->tasks, 0, ',', '.') . ' tugas belum masuk gaji')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color((float) $unpaid->amount > 0 ? 'warning' : 'success'),
        ];
    }
}