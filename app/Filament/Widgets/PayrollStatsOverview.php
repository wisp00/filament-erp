<?php

namespace App\Filament\Widgets;

use App\Models\Employee;
use App\Support\ChartPeriod;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class PayrollStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 13;

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        $period = now(ChartPeriod::TZ)->format('Y-m');

        $paid = DB::table('payrolls')
            ->where('period', $period)
            ->selectRaw('COALESCE(SUM(total_paid), 0) as total, COALESCE(SUM(base_salary), 0) as base, COALESCE(SUM(production_wages), 0) as wages, COUNT(DISTINCT employee_id) as employees')
            ->first();

        $unpaid = DB::table('production_tasks')
            ->whereNull('payroll_id')
            ->selectRaw('COALESCE(SUM(total_amount), 0) as amount, COUNT(*) as tasks, COUNT(DISTINCT employee_id) as employees')
            ->first();

        $active = Employee::query()->where('is_active', true)->count();
        $paidEmployees = (int) $paid->employees;
        $remaining = max(0, $active - $paidEmployees);

        return [
            Stat::make('Total Gaji Bulan Ini', ChartPeriod::rupiah($paid->total))
                ->description('Pokok ' . ChartPeriod::rupiah($paid->base) . ' · Borongan ' . ChartPeriod::rupiah($paid->wages))
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary'),

            Stat::make('Upah Borongan Belum Dibayar', ChartPeriod::rupiah($unpaid->amount))
                ->description((int) $unpaid->employees . ' karyawan · ' . (int) $unpaid->tasks . ' tugas menunggu')
                ->descriptionIcon('heroicon-m-clock')
                ->color((float) $unpaid->amount > 0 ? 'warning' : 'success'),

            Stat::make('Karyawan Sudah Digaji (Bulan Ini)', $paidEmployees . ' / ' . $active)
                ->description($remaining > 0 ? $remaining . ' karyawan belum digaji' : 'Semua karyawan aktif sudah digaji')
                ->descriptionIcon($remaining > 0 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle')
                ->color($remaining > 0 ? 'warning' : 'success'),
        ];
    }
}