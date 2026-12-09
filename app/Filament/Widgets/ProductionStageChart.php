<?php

namespace App\Filament\Widgets;

use App\Support\ProductionStages;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ProductionStageChart extends ChartWidget
{
    protected ?string $heading = 'Order Aktif per Tahap';

    protected static ?int $sort = 9;

    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $rows = DB::table('production_orders')
            ->whereIn('status', ProductionStages::activeValues())
            ->selectRaw('status, COUNT(*) as orders, COALESCE(SUM(planned_quantity), 0) as pcs')
            ->groupBy('status')
            ->get();

        // Fold every stored spelling (Draft / planned, Potong / cutting, ...) into one stage.
        $orders = array_fill_keys(ProductionStages::ACTIVE, 0);
        $pcs = array_fill_keys(ProductionStages::ACTIVE, 0);

        foreach ($rows as $row) {
            $stage = ProductionStages::stageOf($row->status);

            if (isset($orders[$stage])) {
                $orders[$stage] += (int) $row->orders;
                $pcs[$stage] += (int) $row->pcs;
            }
        }

        return [
            'datasets' => [[
                'label'           => 'Order',
                'data'            => array_values($orders),
                'pcs'             => array_values($pcs),
                'backgroundColor' => array_map(fn ($s) => ProductionStages::HEX[$s], ProductionStages::ACTIVE),
            ]],
            'labels' => array_map(fn ($s) => ProductionStages::LABELS[$s], ProductionStages::ACTIVE),
        ];
    }

    protected function getOptions(): array|RawJs|null
    {
        return RawJs::make(<<<'JS'
        {
            plugins: {
                tooltip: {
                    callbacks: {
                        label: (ctx) => ctx.label + ': ' + ctx.parsed + ' order',
                        afterLabel: (ctx) => Number(ctx.dataset.pcs[ctx.dataIndex]).toLocaleString('id-ID') + ' pcs',
                    },
                },
            },
        }
        JS);
    }
}