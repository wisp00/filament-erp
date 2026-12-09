<?php

namespace App\Exports;

use App\Models\Material;
use App\Support\ChartPeriod;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Material stock snapshot (as of now) + which products use each material.
 */
class MaterialExport
{
    /** Purchases in these statuses are not real purchases: they never count towards prices. */
    public const IGNORED_PURCHASE_STATUSES = ['draft', 'canceled', 'cancelled'];

    public const STOCK_FILTERS = [
        'all' => 'Semua bahan',
        'low' => 'Menipis atau habis',
        'out' => 'Habis saja',
    ];

    private const CSV_SHEETS = ['stock', 'bom'];

    public function __construct(
        public readonly ?string $category = null,
        public readonly string $stockFilter = 'all',
        public readonly bool $includeInactive = false,
        public readonly string $format = 'xlsx',
        public readonly string $csvSheet = 'stock',
        public readonly string $delimiter = ';',
    ) {}

    public static function fromForm(array $data): self
    {
        // csv_sheet / delimiter are hidden (so absent) when the format is Excel
        $csvSheet = $data['csv_sheet'] ?? 'stock';
        $stockFilter = $data['stock_filter'] ?? 'all';

        return new self(
            category: filled($data['category'] ?? null) ? (string) $data['category'] : null,
            stockFilter: array_key_exists($stockFilter, self::STOCK_FILTERS) ? $stockFilter : 'all',
            includeInactive: (bool) ($data['include_inactive'] ?? false),
            format: ($data['format'] ?? 'xlsx') === 'csv' ? 'csv' : 'xlsx',
            csvSheet: in_array($csvSheet, self::CSV_SHEETS, true) ? $csvSheet : 'stock',
            delimiter: ($data['delimiter'] ?? ';') === ',' ? ',' : ';',
        );
    }

    public function filename(): string
    {
        $base = 'laporan-bahan_' . CarbonImmutable::now(ChartPeriod::TZ)->format('Y-m-d');

        return $this->format === 'csv'
            ? $base . '_' . $this->csvSheet . '.csv'
            : $base . '.xlsx';
    }

    public function contentType(): string
    {
        return $this->format === 'csv'
            ? 'text/csv; charset=UTF-8'
            : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
    }

    public function write(string $path): void
    {
        $sheets = $this->sheetsFor($this->materials(), self::purchasePrices());

        if ($this->format === 'csv') {
            SalesReportWriter::csv($path, $sheets[$this->csvSheet], $this->delimiter);

            return;
        }

        SalesReportWriter::xlsx($path, $sheets);
    }

    // ------------------------------------------------------------------
    // Loading (the only part that touches the database)
    // ------------------------------------------------------------------

    private function materials(): Collection
    {
        return $this->query()
            ->with('productMaterials.product:id,name')
            ->orderBy('category')
            ->orderBy('name')
            ->get();
    }

    private function query(): Builder
    {
        $query = Material::query();

        if (! $this->includeInactive) {
            $query->where('is_active', true);
        }

        if ($this->category !== null) {
            $query->where('category', $this->category);
        }

        return match ($this->stockFilter) {
            'out'   => $query->where('stock_on_hand', '<=', 0),
            'low'   => $query->where(fn (Builder $q) => $q
                ->where('stock_on_hand', '<=', 0)
                ->orWhere(fn (Builder $q) => $q->where('min_stock', '>', 0)->whereColumn('stock_on_hand', '<=', 'min_stock'))),
            default => $query,
        };
    }

    /**
     * Last and weighted-average purchase price per material, from every purchase
     * that is not a draft or canceled. Also used by ProductExport for BOM costs.
     *
     * @return array<int, array{last: float, avg: float|null}>
     */
    public static function purchasePrices(): array
    {
        $rows = DB::table('purchase_items')
            ->join('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->whereRaw('LOWER(purchases.status) NOT IN (?, ?, ?)', self::IGNORED_PURCHASE_STATUSES)
            ->orderBy('purchases.purchase_date')
            ->orderBy('purchases.id')
            ->orderBy('purchase_items.id')
            ->get(['purchase_items.material_id', 'purchase_items.quantity', 'purchase_items.unit_price', 'purchase_items.line_total']);

        return self::priceStats($rows);
    }

    /**
     * @param  iterable<object>  $rows  oldest first
     * @return array<int, array{last: float, avg: float|null}>
     */
    public static function priceStats(iterable $rows): array
    {
        $stats = [];

        foreach ($rows as $row) {
            $id = (int) $row->material_id;
            $qty = (float) $row->quantity;
            $amount = $row->line_total !== null ? (float) $row->line_total : $qty * (float) $row->unit_price;

            $stats[$id] ??= ['qty' => 0.0, 'amount' => 0.0, 'last' => 0.0];
            $stats[$id]['qty'] += $qty;
            $stats[$id]['amount'] += $amount;
            $stats[$id]['last'] = (float) $row->unit_price;   // rows are oldest first, so the last one wins
        }

        return array_map(fn (array $s) => [
            'last' => $s['last'],
            'avg'  => $s['qty'] > 0 ? $s['amount'] / $s['qty'] : null,
        ], $stats);
    }

    // ------------------------------------------------------------------
    // Sheets (plain PHP over already-loaded data)
    // ------------------------------------------------------------------

    /**
     * @param  array<int, array{last: float, avg: float|null}>  $prices
     * @return array<string, array>
     */
    public function sheetsFor(Collection $materials, array $prices): array
    {
        return [
            'stock' => $this->stockSheet($materials, $prices),
            'bom'   => $this->bomSheet($materials, $prices),
        ];
    }

    private function stockSheet(Collection $materials, array $prices): array
    {
        $t = ['count' => 0, 'value' => 0.0];

        $rows = function () use ($materials, $prices, &$t) {
            foreach ($materials as $material) {
                $stock = (float) $material->stock_on_hand;
                $min = (float) $material->min_stock;
                $price = $prices[(int) $material->id] ?? null;
                $avg = $price['avg'] ?? null;

                // value only where a price is known: an unknown price is not a zero price
                $value = $avg !== null ? max(0.0, $stock) * $avg : null;

                $t['count']++;
                $t['value'] += $value ?? 0.0;

                yield [
                    $material->code,
                    $material->name,
                    $material->category,
                    $material->material_type,
                    $material->variety,
                    $material->color,
                    $material->gsm !== null ? (int) $material->gsm : null,
                    $material->uom,
                    $stock,
                    $min,
                    self::stockStatus($stock, $min),
                    $price['last'] ?? null,
                    $avg,
                    $value,
                    $material->is_active ? 'Aktif' : 'Nonaktif',
                ];
            }
        };

        return [
            'name'    => 'Stok Bahan',
            'columns' => [
                ['Kode', 'text', 16],
                ['Nama Bahan', 'text', 30],
                ['Kategori', 'text', 16],
                ['Jenis', 'text', 16],
                ['Varian', 'text', 16],
                ['Warna', 'text', 14],
                ['GSM', 'int', 8],
                ['Satuan', 'text', 10],
                ['Stok', 'decimal', 12],
                ['Stok Minimum', 'decimal', 14],
                ['Status Stok', 'text', 13],
                ['Harga Beli Terakhir (Rp)', 'money', 22],
                ['Rata-rata Harga Beli (Rp)', 'money', 23],
                ['Nilai Stok (Rp)', 'money', 16],
                ['Status', 'text', 11],
            ],
            'rows'   => $rows(),
            // by reference: an arrow fn would copy $t before any row was counted
            'totals' => function () use (&$t) {
                return ['TOTAL (' . (int) $t['count'] . ' bahan)', null, null, null, null, null, null, null, null, null, null, null, null, $t['value'], null];
            },
        ];
    }

    private function bomSheet(Collection $materials, array $prices): array
    {
        $rows = function () use ($materials, $prices) {
            foreach ($materials as $material) {
                $avg = $prices[(int) $material->id]['avg'] ?? null;

                foreach ($material->productMaterials->sortBy(fn ($pm) => $pm->product?->name) as $pm) {
                    $qty = (float) $pm->quantity_per_unit;

                    yield [
                        $material->code,
                        $material->name,
                        $material->uom,
                        $pm->product?->name,
                        $qty,
                        $avg,
                        $avg !== null ? $qty * $avg : null,
                        $pm->note,
                    ];
                }
            }
        };

        return [
            'name'    => 'Dipakai di Produk',
            'columns' => [
                ['Kode', 'text', 16],
                ['Nama Bahan', 'text', 30],
                ['Satuan', 'text', 10],
                ['Produk', 'text', 28],
                ['Kebutuhan / Pcs', 'decimal', 16],
                ['Rata-rata Harga Beli (Rp)', 'money', 23],
                ['Biaya Bahan / Pcs (Rp)', 'money', 21],
                ['Catatan', 'text', 30],
            ],
            'rows' => $rows(),
        ];
    }

    private static function stockStatus(float $stock, float $min): string
    {
        return match (true) {
            $stock <= 0                  => 'Habis',
            $min > 0 && $stock <= $min   => 'Menipis',
            default                      => 'Aman',
        };
    }
}