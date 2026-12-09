<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

class ChartPeriod
{
    public const TZ = 'Asia/Jakarta';

    private const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    /**
     * @return array{0: CarbonImmutable, 1: CarbonImmutable, 2: \Closure, 3: array<string, string>}
     *                                                                                              start, end, (date => bucket key), (bucket key => label)
     */
    public static function resolve(string $filter): array
    {
        $now = CarbonImmutable::now(self::TZ);

        if ($filter === 'this_month') {
            $start = $now->startOfMonth();
            $end = $now->endOfMonth();
            $buckets = [];

            for ($week = $start->startOfWeek(); $week->lte($end); $week = $week->addWeek()) {
                $from = $week->max($start);
                $to = $week->endOfWeek()->min($end);

                $buckets[$week->toDateString()] = $from->format('d').'–'.$to->format('d').' '.self::MONTHS[$to->month - 1];
            }

            return [
                $start,
                $end,
                fn ($date) => Carbon::parse($date)->startOfWeek()->toDateString(),
                $buckets,
            ];
        }

        if ($filter === 'last_6_months') {
            $start = $now->subMonthsNoOverflow(5)->startOfMonth();
            $end = $now->endOfMonth();
        } else { // this_year
            $start = $now->startOfYear();
            $end = $now->endOfYear();
        }

        $buckets = [];

        for ($month = $start; $month->lte($end); $month = $month->addMonthNoOverflow()) {
            $buckets[$month->format('Y-m')] = self::MONTHS[$month->month - 1]
                .($filter === 'last_6_months' ? ' '.$month->format('y') : '');
        }

        return [
            $start,
            $end,
            fn ($date) => Carbon::parse($date)->format('Y-m'),
            $buckets,
        ];
    }

    /**
     * >= start and < the day after end: works for both DATE and DATETIME columns.
     */
    public static function inRange($query, string $column, CarbonInterface $start, CarbonInterface $end)
    {
        return $query
            ->where($column, '>=', $start->toDateString())
            ->where($column, '<', $end->copy()->addDay()->toDateString());
    }

    /**
     * Sum $valueColumn of each row into the bucket its $dateColumn falls in.
     * Returns the sums in the same order as $keys.
     */
    public static function sumByBucket(iterable $rows, string $dateColumn, string $valueColumn, \Closure $keyOf, array $keys): array
    {
        $sums = array_fill_keys($keys, 0);

        foreach ($rows as $row) {
            $key = $keyOf($row->{$dateColumn});

            if (array_key_exists($key, $sums)) {
                $sums[$key] += (float) $row->{$valueColumn};
            }
        }

        return array_values($sums);
    }

    public static function rupiah(float|int|string|null $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}
