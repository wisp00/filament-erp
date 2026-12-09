<?php

namespace App\Filament\Widgets;

use App\Support\ChartPeriod;
use App\Support\ProductionStages;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ProductionOutputChart extends ChartWidget
{
    protected ?string $heading = 'Hasil Produksi (Bagus vs Reject)';

    protected static ?int $sort = 10;

    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '300px';

    public ?string $filter = 'last_6_months';

    protected function getFilters(): ?array
    {
        return [
            'this_month'    => 'Bulan ini (per minggu)',
            'last_6_months' => '6 bulan terakhir',
            'this_year'     => 'Tahun ini (per bulan)',
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        [$start, $end, $keyOf, $buckets] = ChartPeriod::resolve($this->filter ?? 'last_6_months');
        $keys = array_keys($buckets);

        $rows = ChartPeriod::inRange(
            DB::table('production_outputs')
                ->join('production_orders', 'production_orders.id', '=', 'production_outputs.production_order_id')
                ->whereIn('production_orders.status', ProductionStages::doneValues()),
            'production_outputs.produced_date', $start, $end,
        )->get([
            'production_outputs.produced_date as d',
            'production_outputs.quantity as good',
            'production_outputs.defective_quantity as bad',
        ]);

        return [
            'datasets' => [
                ['label' => 'Bagus', 'data' => ChartPeriod::sumByBucket($rows, 'd', 'good', $keyOf, $keys), 'backgroundColor' => '#10b981'],
                ['label' => 'Reject', 'data' => ChartPeriod::sumByBucket($rows, 'd', 'bad', $keyOf, $keys), 'backgroundColor' => '#ef4444'],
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
                y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } },
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        footer: (items) => {
                            const i = items[0].dataIndex;
                            const sets = items[0].chart.data.datasets;
                            const total = sets[0].data[i] + sets[1].data[i];
                            return total ? 'Reject: ' + (sets[1].data[i] / total * 100).toFixed(1) + '%' : '';
                        },
                    },
                },
            },
        }
        JS);
    }
}