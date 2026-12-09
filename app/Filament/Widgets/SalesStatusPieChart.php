<?php

namespace App\Filament\Widgets;

use App\Support\SalesReport;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\ChartWidget;

class SalesStatusPieChart extends ChartWidget
{
    use HasWidgetShield;

    /** 'payment_status' or 'status' */
    private const GROUP_BY = 'payment_status';

    protected ?string $heading = 'Status Pembayaran Penjualan';

    protected static ?int $sort = 3;

    protected ?string $maxHeight = '300px';

    public ?string $filter = 'month';

    private const SLICES = [
        'payment_status' => [
            'unpaid'  => ['Belum Dibayar', '#ef4444'],
            'partial' => ['Sebagian', '#f59e0b'],
            'paid'    => ['Lunas', '#10b981'],
            'giro'    => ['Giro', '#3b82f6'],
        ],
        'status' => [
            'confirmed' => ['Dikonfirmasi', '#3b82f6'],
            'shipped'   => ['Dikirim', '#f59e0b'],
            'completed' => ['Selesai', '#10b981'],
        ],
    ];

    protected function getFilters(): ?array
    {
        return SalesReport::PERIODS;
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $column = self::GROUP_BY;
        $slices = self::SLICES[$column];

        $counts = SalesReport::between($this->filter ?? 'month')
            ->selectRaw("{$column} as k, COUNT(*) as c")
            ->groupBy('k')
            ->pluck('c', 'k');

        return [
            'datasets' => [[
                'label'           => 'Jumlah Penjualan',
                'data'            => collect($slices)->keys()->map(fn ($key) => (int) ($counts[$key] ?? 0))->all(),
                'backgroundColor' => collect($slices)->pluck(1)->all(),
            ]],
            'labels' => collect($slices)->pluck(0)->all(),
        ];
    }
}