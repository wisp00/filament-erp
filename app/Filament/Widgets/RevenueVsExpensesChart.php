<?php

// namespace App\Filament\Widgets;

// use App\Models\OperationalExpense;
// use App\Models\Purchase;
// use App\Models\Sale;
// use Carbon\Carbon;
// use Filament\Support\RawJs;
// use Filament\Widgets\ChartWidget;

// class RevenueVsExpensesChart extends ChartWidget
// {
//     private const TZ = 'Asia/Jakarta';

//     protected ?string $heading = 'Pendapatan vs Pengeluaran';

//     protected static ?int $sort = 5;

//     protected int|string|array $columnSpan = 'full';

//     protected ?string $maxHeight = '340px';

//     public ?string $filter = 'this_year';

//     protected function getFilters(): ?array
//     {
//         return [
//             'this_year'     => 'Tahun ini (per bulan)',
//             'last_6_months' => '6 bulan terakhir (per bulan)',
//             'this_month'    => 'Bulan ini (per minggu)',
//         ];
//     }

//     protected function getType(): string
//     {
//         return 'bar';
//     }

//     protected function getData(): array
//     {
//         [$start, $end, $keyOf, $buckets] = $this->period($this->filter ?? 'this_year');
//         $keys = array_keys($buckets);

//         $revenue = $this->sumByBucket(
//             $this->inRange(Sale::query()->where('status', '!=', 'canceled'), 'order_date', $start, $end)->get(['order_date', 'total']),
//             'order_date', 'total', $keyOf, $keys,
//         );

//         $purchases = $this->sumByBucket(
//             $this->inRange(Purchase::query()->where('status', '!=', 'canceled'), 'purchase_date', $start, $end)->get(['purchase_date', 'total']),
//             'purchase_date', 'total', $keyOf, $keys,
//         );

//         $operational = $this->sumByBucket(
//             $this->inRange(OperationalExpense::query(), 'expense_date', $start, $end)->get(['expense_date', 'amount']),
//             'expense_date', 'amount', $keyOf, $keys,
//         );

//         $expenses = array_map(fn ($p, $o) => $p + $o, $purchases, $operational);
//         $net = array_map(fn ($r, $e) => $r - $e, $revenue, $expenses);

//         return [
//             'datasets' => [
//                 ['label' => 'Pendapatan', 'data' => $revenue, 'backgroundColor' => '#10b981'],
//                 ['label' => 'Pengeluaran', 'data' => $expenses, 'backgroundColor' => '#ef4444'],
//                 ['label' => 'Arus Kas Bersih', 'data' => $net, 'backgroundColor' => '#3b82f6'],
//             ],
//             'labels' => array_values($buckets),
//         ];
//     }

//     protected function getOptions(): array|RawJs|null
//     {
//         return RawJs::make(<<<'JS'
//         {
//             scales: {
//                 y: {
//                     ticks: { callback: (value) => 'Rp ' + Number(value).toLocaleString('id-ID') },
//                 },
//             },
//             plugins: {
//                 tooltip: {
//                     callbacks: {
//                         label: (ctx) => ctx.dataset.label + ': Rp ' + Number(ctx.parsed.y).toLocaleString('id-ID'),
//                     },
//                 },
//             },
//         }
//         JS);
//     }

//     /**
//      * @return array{0: Carbon, 1: Carbon, 2: \Closure, 3: array<string, string>} start, end, date => bucket key, key => label
//      */
//     private function period(string $filter): array
//     {
//         $now = now(self::TZ);
//         $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

//         if ($filter === 'this_month') {
//             $start = $now->copy()->startOfMonth();
//             $end = $now->copy()->endOfMonth();
//             $buckets = [];

//             for ($week = $start->copy()->startOfWeek(); $week->lte($end); $week->addWeek()) {
//                 $from = $week->copy()->max($start);
//                 $to = $week->copy()->endOfWeek()->min($end);

//                 $buckets[$week->toDateString()] = $from->format('d') . '–' . $to->format('d') . ' ' . $months[$to->month - 1];
//             }

//             return [$start, $end, fn ($date) => Carbon::parse($date)->startOfWeek()->toDateString(), $buckets];
//         }

//         if ($filter === 'last_6_months') {
//             $start = $now->copy()->subMonths(5)->startOfMonth();
//             $end = $now->copy()->endOfMonth();
//         } else {
//             $start = $now->copy()->startOfYear();
//             $end = $now->copy()->endOfYear();
//         }

//         $buckets = [];
//         for ($month = $start->copy(); $month->lte($end); $month->addMonthNoOverflow()) {
//             $buckets[$month->format('Y-m')] = $months[$month->month - 1] . ($filter === 'last_6_months' ? ' ' . $month->format('y') : '');
//         }

//         return [$start, $end, fn ($date) => Carbon::parse($date)->format('Y-m'), $buckets];
//     }

//     /** >= start and < the day after end, which works for both DATE and DATETIME storage. */
//     private function inRange($query, string $column, Carbon $start, Carbon $end)
//     {
//         return $query
//             ->where($column, '>=', $start->toDateString())
//             ->where($column, '<', $end->copy()->addDay()->toDateString());
//     }

//     private function sumByBucket($rows, string $dateColumn, string $amountColumn, \Closure $keyOf, array $keys): array
//     {
//         $sums = array_fill_keys($keys, 0.0);

//         foreach ($rows as $row) {
//             $key = $keyOf($row->{$dateColumn});

//             if (isset($sums[$key])) {
//                 $sums[$key] += (float) $row->{$amountColumn};
//             }
//         }

//         return array_values($sums);
//     }
// }
