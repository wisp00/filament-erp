<?php

namespace App\Filament\Widgets;

use App\Models\ProductVariant;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TopSellingVariantsChart extends ChartWidget
{
    private const TZ = 'Asia/Jakarta';

    protected ?string $heading = '10 Varian Terlaris';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '320px';

    public ?string $filter = 'this_month';

    protected function getFilters(): ?array
    {
        return [
            'this_month' => 'Bulan ini',
            'this_year'  => 'Tahun ini',
            'all_time'   => 'Semua waktu',
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $now = now(self::TZ);

        $query = DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->where('sales.status', '!=', 'canceled')
            ->selectRaw('sale_items.product_variant_id as variant_id, SUM(sale_items.quantity) as qty, SUM(sale_items.line_total) as revenue')
            ->groupBy('sale_items.product_variant_id')
            ->orderByDesc('qty')
            ->limit(10);

        match ($this->filter ?? 'this_month') {
            'this_month' => $query
                ->where('sales.order_date', '>=', $now->copy()->startOfMonth()->toDateString())
                ->where('sales.order_date', '<', $now->copy()->startOfMonth()->addMonth()->toDateString()),
            'this_year' => $query
                ->where('sales.order_date', '>=', $now->copy()->startOfYear()->toDateString())
                ->where('sales.order_date', '<', $now->copy()->startOfYear()->addYear()->toDateString()),
            default => $query,
        };

        $rows = $query->get();

        $variants = ProductVariant::with('product')
            ->whereIn('id', $rows->pluck('variant_id'))
            ->get()
            ->keyBy('id');

        return [
            'datasets' => [[
                'label'           => 'Qty Terjual',
                'data'            => $rows->map(fn ($row) => (int) $row->qty)->all(),
                'revenue'         => $rows->map(fn ($row) => (float) $row->revenue)->all(),
                'backgroundColor' => '#3b82f6',
            ]],
            'labels' => $rows->map(function ($row) use ($variants) {
                $variant = $variants->get($row->variant_id);

                return $variant
                    ? "{$variant->product?->name} (" . strtoupper((string) $variant->size) . "/{$variant->color})"
                    : "Varian #{$row->variant_id}";
            })->all(),
        ];
    }

    protected function getOptions(): array|RawJs|null
    {
        return RawJs::make(<<<'JS'
        {
            indexAxis: 'y',
            scales: {
                x: { beginAtZero: true, ticks: { precision: 0 } },
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => 'Terjual: ' + ctx.parsed.x + ' pcs',
                        afterLabel: (ctx) => 'Pendapatan: Rp ' + Number(ctx.dataset.revenue[ctx.dataIndex]).toLocaleString('id-ID'),
                    },
                },
            },
        }
        JS);
    }
}