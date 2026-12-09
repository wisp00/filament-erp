<?php

namespace App\Filament\Widgets;

use App\Support\SalesReport;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Carbon\CarbonPeriod;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class SalesRevenueChart extends ChartWidget
{
    use HasWidgetShield;

    protected ?string $heading = 'Tren Penjualan';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '320px';

    public ?string $filter = 'month';

    protected function getFilters(): ?array
    {
        return [
            'today' => 'Hari ini (per jam)',
            'week'  => 'Minggu ini (per hari)',
            'month' => 'Bulan ini (per hari)',
            'year'  => 'Tahun ini (per bulan)',
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $period = $this->filter ?? 'month';

        [$labels, $counts, $revenues] = match ($period) {
            'today' => $this->hourly(),
            'year'  => $this->monthly(),
            default => $this->daily($period),
        };

        return [
            'datasets' => [
                [
                    'type'            => 'bar',
                    'label'           => 'Jumlah Penjualan',
                    'data'            => $counts,
                    'yAxisID'         => 'y',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.45)',
                    'borderColor'     => '#3b82f6',
                    'order'           => 2,
                ],
                [
                    'type'            => 'line',
                    'label'           => 'Pendapatan',
                    'data'            => $revenues,
                    'yAxisID'         => 'y1',
                    'borderColor'     => '#10b981',
                    'backgroundColor' => '#10b981',
                    'tension'         => 0.3,
                    'order'           => 1,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array|RawJs|null
    {
        return RawJs::make(<<<'JS'
        {
            scales: {
                y: {
                    position: 'left',
                    beginAtZero: true,
                    title: { display: true, text: 'Jumlah' },
                    ticks: { precision: 0 },
                },
                y1: {
                    position: 'right',
                    beginAtZero: true,
                    grid: { drawOnChartArea: false },
                    title: { display: true, text: 'Pendapatan' },
                    ticks: { callback: (value) => 'Rp ' + Number(value).toLocaleString('id-ID') },
                },
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: (ctx) => ctx.dataset.yAxisID === 'y1'
                            ? ctx.dataset.label + ': Rp ' + Number(ctx.parsed.y).toLocaleString('id-ID')
                            : ctx.dataset.label + ': ' + ctx.parsed.y,
                    },
                },
            },
        }
        JS);
    }

    /** Week or month, one point per day (grouped by order_date). */
    private function daily(string $period): array
    {
        [$start, $end] = SalesReport::range($period);
        $revenue = SalesReport::REVENUE;

        $rows = SalesReport::between($period)
            ->selectRaw("order_date as d, COUNT(*) as c, COALESCE(SUM({$revenue}), 0) as r")
            ->groupBy('order_date')
            ->get()
            ->keyBy(fn ($row) => \Carbon\Carbon::parse($row->d)->toDateString());

        $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $labels = $counts = $revenues = [];

        foreach (CarbonPeriod::create($start, $end) as $day) {
            $row = $rows->get($day->toDateString());

            $labels[]   = $period === 'week' ? $dayNames[$day->dayOfWeek] . ' ' . $day->format('d') : $day->format('d/m');
            $counts[]   = (int) ($row->c ?? 0);
            $revenues[] = (float) ($row->r ?? 0);
        }

        return [$labels, $counts, $revenues];
    }

    /** Year, one point per month. */
    private function monthly(): array
    {
        $revenue = SalesReport::REVENUE;

        $rows = SalesReport::between('year')
            ->selectRaw("MONTH(order_date) as m, COUNT(*) as c, COALESCE(SUM({$revenue}), 0) as r")
            ->groupBy('m')
            ->get()
            ->keyBy('m');

        $names = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $labels = $counts = $revenues = [];

        foreach ($names as $i => $name) {
            $row = $rows->get($i + 1);

            $labels[]   = $name;
            $counts[]   = (int) ($row->c ?? 0);
            $revenues[] = (float) ($row->r ?? 0);
        }

        return [$labels, $counts, $revenues];
    }

    /** Today, one point per hour. order_date has no time, so this uses created_at. */
    private function hourly(): array
    {
        $revenue = SalesReport::REVENUE;

        $byHour = SalesReport::between('today')
            ->get(['created_at', $revenue])
            ->groupBy(fn ($sale) => (int) $sale->created_at?->copy()->setTimezone(SalesReport::TZ)->format('G'));

        $labels = $counts = $revenues = [];

        for ($hour = 0; $hour < 24; $hour++) {
            $sales = $byHour->get($hour, collect());

            $labels[]   = sprintf('%02d:00', $hour);
            $counts[]   = $sales->count();
            $revenues[] = (float) $sales->sum($revenue);
        }

        return [$labels, $counts, $revenues];
    }
}