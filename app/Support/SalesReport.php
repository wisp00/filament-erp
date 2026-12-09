<?php

namespace App\Support;

use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class SalesReport
{
    public const TZ = 'Asia/Jakarta';

    /** Revenue column: 'total' (billed) or 'amount_paid' (cash received). */
    public const REVENUE = 'total';

    public const PERIODS = [
        'today' => 'Hari Ini',
        'week'  => 'Minggu Ini',
        'month' => 'Bulan Ini',
        'year'  => 'Tahun Ini',
    ];

    /** Sales that count: not canceled, not draft. */
    public static function query(): Builder
    {
        return Sale::query()->whereNotIn('status', ['canceled', 'draft']);
    }

    /** @return array{0: Carbon, 1: Carbon} */
    public static function range(string $period): array
    {
        $now = now(self::TZ);

        return match ($period) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            'week'  => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
            'year'  => [$now->copy()->startOfYear(), $now->copy()->endOfYear()],
            default => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
        };
    }

    public static function between(string $period): Builder
    {
        [$start, $end] = self::range($period);

        return self::query()->whereBetween('order_date', [$start->toDateString(), $end->toDateString()]);
    }

    public static function rupiah(float|int|string|null $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}