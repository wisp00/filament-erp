<?php

namespace App\Filament\Widgets;

use App\Support\ChartPeriod;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PayrollExpenseChart extends ChartWidget
{
    protected ?string $heading = 'Pengeluaran Gaji & Upah Produksi';

    protected static ?int $sort = 15;

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '320px';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        [$start, $end, , $buckets] = ChartPeriod::resolve('this_year');

        $rows = DB::table('payrolls')
            ->whereBetween('period', [$start->format('Y-m'), $end->format('Y-m')])
            ->selectRaw('period, COALESCE(SUM(base_salary), 0) as base, COALESCE(SUM(production_wages), 0) as wages, COALESCE(SUM(bonus), 0) as bonus')
            ->groupBy('period')
            ->get()
            ->keyBy('period');

        $series = fn (string $column) => collect(array_keys($buckets))
            ->map(fn (string $key) => (float) ($rows[$key]->{$column} ?? 0))
            ->all();

        return [
            'datasets' => [
                ['label' => 'Gaji Pokok', 'data' => $series('base'), 'backgroundColor' => '#3b82f6'],
                ['label' => 'Upah Produksi', 'data' => $series('wages'), 'backgroundColor' => '#f59e0b'],
                ['label' => 'Bonus', 'data' => $series('bonus'), 'backgroundColor' => '#10b981'],
            ],
            'labels' => array_values($buckets),
        ];
    }

    protected function getOptions(): array|RawJs|null
    {
        return RawJs::make(<<<'JS'
        {
            scales: {
                x: { stacked: true },
                y: {
                    stacked: true,
                    beginAtZero: true,
                    ticks: {
                        callback: (value) => value >= 1000000
                            ? 'Rp ' + (value / 1000000).toLocaleString('id-ID') + ' jt'
                            : 'Rp ' + Number(value).toLocaleString('id-ID'),
                    },
                },
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: (ctx) => ctx.dataset.label + ': Rp ' + Number(ctx.parsed.y).toLocaleString('id-ID'),
                        footer: (items) => 'Total: Rp ' + items.reduce((sum, i) => sum + i.parsed.y, 0).toLocaleString('id-ID'),
                    },
                },
            },
        }
        JS);
    }
}
