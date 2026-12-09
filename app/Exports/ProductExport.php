<?php

namespace App\Exports;

use App\Models\Product;
use App\Support\ChartPeriod;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Product catalog snapshot (as of now): products, variants (price / stock / cost) and bill of materials.
 */
class ProductExport
{
    private const CSV_SHEETS = ['products', 'variants', 'bom'];

    public function __construct(
        public readonly ?int $categoryId = null,
        public readonly bool $includeInactive = false,
        public readonly string $format = 'xlsx',
        public readonly string $csvSheet = 'products',
        public readonly string $delimiter = ';',
    ) {}

    public static function fromForm(array $data): self
    {
        // csv_sheet / delimiter are hidden (so absent) when the format is Excel
        $csvSheet = $data['csv_sheet'] ?? 'products';

        return new self(
            categoryId: filled($data['category_id'] ?? null) ? (int) $data['category_id'] : null,
            includeInactive: (bool) ($data['include_inactive'] ?? false),
            format: ($data['format'] ?? 'xlsx') === 'csv' ? 'csv' : 'xlsx',
            csvSheet: in_array($csvSheet, self::CSV_SHEETS, true) ? $csvSheet : 'products',
            delimiter: ($data['delimiter'] ?? ';') === ',' ? ',' : ';',
        );
    }

    public function filename(): string
    {
        $base = 'laporan-produk_' . CarbonImmutable::now(ChartPeriod::TZ)->format('Y-m-d');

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
        $sheets = $this->sheetsFor($this->products(), MaterialExport::purchasePrices());

        if ($this->format === 'csv') {
            SalesReportWriter::csv($path, $sheets[$this->csvSheet], $this->delimiter);

            return;
        }

        SalesReportWriter::xlsx($path, $sheets);
    }

    // ------------------------------------------------------------------
    // Loading (the only part that touches the database)
    // ------------------------------------------------------------------

    private function products(): Collection
    {
        return Product::query()
            ->when(! $this->includeInactive, fn ($q) => $q->where('status', true))
            ->when($this->categoryId, fn ($q) => $q->where('product_categories_id', $this->categoryId))
            ->with(['category:id,name,model', 'variants', 'productMaterials.material:id,code,name,uom'])
            ->orderBy('name')
            ->get();
    }

    // ------------------------------------------------------------------
    // Sheets (plain PHP over already-loaded data)
    // ------------------------------------------------------------------

    /**
     * @param  array<int, array{last: float, avg: float|null}>  $prices
     * @return array<string, array>
     */
    public function sheetsFor(Collection $products, array $prices): array
    {
        return [
            'products' => $this->productsSheet($products, $prices),
            'variants' => $this->variantsSheet($products),
            'bom'      => $this->bomSheet($products, $prices),
        ];
    }

    /** Variants that belong in the report (inactive ones only when asked for). */
    private function variantsOf($product): Collection
    {
        return $product->variants
            ->filter(fn ($v) => $this->includeInactive || $v->is_active)
            ->sortBy('id')
            ->values();
    }

    private function productsSheet(Collection $products, array $prices): array
    {
        $t = ['count' => 0, 'variants' => 0, 'stock' => 0, 'value' => 0.0];

        $rows = function () use ($products, $prices, &$t) {
            foreach ($products as $product) {
                $variants = $this->variantsOf($product);
                $stock = (int) $variants->sum('current_stock');
                $value = (float) $variants->sum(fn ($v) => (int) $v->current_stock * (float) $v->avg_cost);
                $base = (float) $product->base_price;

                // material cost per pcs from the BOM; unknown (blank) if any material has no purchase price yet
                $bomCost = self::bomCost($product, $prices);

                $t['count']++;
                $t['variants'] += $variants->count();
                $t['stock'] += $stock;
                $t['value'] += $value;

                yield [
                    $product->name,
                    $product->category?->name,
                    $product->category?->model,
                    $base,
                    $variants->count(),
                    $stock,
                    $value,
                    $bomCost,
                    ($bomCost !== null && $base > 0) ? ($base - $bomCost) / $base : null,
                    $product->status ? 'Aktif' : 'Nonaktif',
                    $product->description,
                ];
            }
        };

        return [
            'name'    => 'Produk',
            'columns' => [
                ['Produk', 'text', 30],
                ['Kategori', 'text', 18],
                ['Model', 'text', 18],
                ['Harga Dasar (Rp)', 'money', 17],
                ['Jumlah Varian', 'int', 14],
                ['Stok Total (pcs)', 'int', 16],
                ['Nilai Stok (Rp)', 'money', 16],
                ['Biaya Bahan / Pcs (Rp)', 'money', 22],
                ['Margin atas Bahan (%)', 'percent', 21],
                ['Status', 'text', 11],
                ['Deskripsi', 'text', 40],
            ],
            'rows'   => $rows(),
            // by reference: an arrow fn would copy $t before any row was counted
            'totals' => function () use (&$t) {
                return ['TOTAL (' . (int) $t['count'] . ' produk)', null, null, null, (int) $t['variants'], (int) $t['stock'], $t['value'], null, null, null, null];
            },
        ];
    }

    private function variantsSheet(Collection $products): array
    {
        $t = ['stock' => 0, 'value' => 0.0];

        $rows = function () use ($products, &$t) {
            foreach ($products as $product) {
                foreach ($this->variantsOf($product) as $variant) {
                    $own = $variant->price !== null;
                    $price = $own ? (float) $variant->price : (float) $product->base_price;
                    $cost = (float) $variant->avg_cost;
                    $stock = (int) $variant->current_stock;

                    $t['stock'] += $stock;
                    $t['value'] += $stock * $cost;

                    yield [
                        $product->name,
                        $variant->sku,
                        $variant->size,
                        $variant->color,
                        $price,
                        $own ? 'Harga varian' : 'Harga dasar',
                        $stock,
                        $cost,
                        $stock * $cost,
                        ($cost > 0 && $price > 0) ? ($price - $cost) / $price : null,   // blank until a cost exists
                        $variant->is_active ? 'Aktif' : 'Nonaktif',
                    ];
                }
            }
        };

        return [
            'name'    => 'Varian & Stok',
            'columns' => [
                ['Produk', 'text', 30],
                ['SKU', 'text', 18],
                ['Ukuran', 'text', 10],
                ['Warna', 'text', 14],
                ['Harga Jual (Rp)', 'money', 16],
                ['Sumber Harga', 'text', 14],
                ['Stok (pcs)', 'int', 11],
                ['HPP Rata-rata (Rp)', 'money', 18],
                ['Nilai Stok (Rp)', 'money', 16],
                ['Margin (%)', 'percent', 11],
                ['Status', 'text', 11],
            ],
            'rows'   => $rows(),
            'totals' => function () use (&$t) {
                return ['TOTAL', null, null, null, null, null, $t['stock'], null, $t['value'], null, null];
            },
        ];
    }

    private function bomSheet(Collection $products, array $prices): array
    {
        $rows = function () use ($products, $prices) {
            foreach ($products as $product) {
                foreach ($product->productMaterials->sortBy('id') as $pm) {
                    $qty = (float) $pm->quantity_per_unit;
                    $avg = $prices[(int) $pm->material_id]['avg'] ?? null;

                    yield [
                        $product->name,
                        $pm->material?->code,
                        $pm->material?->name,
                        $pm->material?->uom,
                        $qty,
                        $avg,
                        $avg !== null ? $qty * $avg : null,
                        $pm->note,
                    ];
                }
            }
        };

        return [
            'name'    => 'Kebutuhan Bahan (BOM)',
            'columns' => [
                ['Produk', 'text', 30],
                ['Kode Bahan', 'text', 16],
                ['Nama Bahan', 'text', 30],
                ['Satuan', 'text', 10],
                ['Kebutuhan / Pcs', 'decimal', 16],
                ['Rata-rata Harga Beli (Rp)', 'money', 23],
                ['Biaya Bahan / Pcs (Rp)', 'money', 21],
                ['Catatan', 'text', 30],
            ],
            'rows' => $rows(),
        ];
    }

    /** Sum of quantity x average purchase price over the BOM, or null when there is no BOM or a price is missing. */
    private static function bomCost($product, array $prices): ?float
    {
        if ($product->productMaterials->isEmpty()) {
            return null;
        }

        $total = 0.0;

        foreach ($product->productMaterials as $pm) {
            $avg = $prices[(int) $pm->material_id]['avg'] ?? null;

            if ($avg === null) {
                return null;
            }

            $total += (float) $pm->quantity_per_unit * $avg;
        }

        return $total;
    }
}