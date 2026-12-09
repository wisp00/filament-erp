<?php

namespace App\Support;

class ProductionStages
{
    /** Canonical stages in workflow order. */
    public const FLOW = ['planned', 'cutting', 'sewing', 'finishing', 'completed', 'canceled'];

    /** Stages that still need work. */
    public const ACTIVE = ['planned', 'cutting', 'sewing', 'finishing'];

    public const LABELS = [
        'planned'   => 'Draft',
        'cutting'   => 'Potong',
        'sewing'    => 'Jahit',
        'finishing' => 'Finishing',
        'completed' => 'Selesai',
        'canceled'  => 'Dibatalkan',
    ];

    public const COLORS = [
        'planned'   => 'gray',
        'cutting'   => 'info',
        'sewing'    => 'warning',
        'finishing' => 'primary',
        'completed' => 'success',
        'canceled'  => 'danger',
    ];

    public const HEX = [
        'planned'   => '#9ca3af',
        'cutting'   => '#3b82f6',
        'sewing'    => '#f59e0b',
        'finishing' => '#8b5cf6',
        'completed' => '#10b981',
        'canceled'  => '#ef4444',
    ];

    /** Every spelling a stage may be stored as (works on case-sensitive SQLite too). */
    private const ALIASES = [
        'planned'   => ['planned', 'Planned', 'draft', 'Draft'],
        'cutting'   => ['cutting', 'Cutting', 'potong', 'Potong'],
        'sewing'    => ['sewing', 'Sewing', 'jahit', 'Jahit'],
        'finishing' => ['finishing', 'Finishing'],
        'completed' => ['completed', 'Completed', 'selesai', 'Selesai'],
        'canceled'  => ['canceled', 'Canceled', 'cancelled', 'Cancelled', 'batal', 'Batal'],
    ];

    /** Raw database values for one or more canonical stages. */
    public static function values(string|array $stages): array
    {
        $values = [];

        foreach ((array) $stages as $stage) {
            foreach (self::ALIASES[$stage] ?? [$stage] as $value) {
                $values[] = $value;
            }
        }

        return array_values(array_unique($values));
    }

    public static function activeValues(): array
    {
        return self::values(self::ACTIVE);
    }

    public static function doneValues(): array
    {
        return self::values('completed');
    }

    /** Raw status as stored -> canonical stage. */
    public static function stageOf(?string $status): string
    {
        $needle = strtolower(trim((string) $status));

        foreach (self::ALIASES as $stage => $values) {
            foreach ($values as $value) {
                if (strtolower($value) === $needle) {
                    return $stage;
                }
            }
        }

        return $needle;
    }

    public static function label(?string $status): string
    {
        return self::LABELS[self::stageOf($status)] ?? (string) $status;
    }

    public static function color(?string $status): string
    {
        return self::COLORS[self::stageOf($status)] ?? 'gray';
    }
}