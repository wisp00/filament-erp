<?php

namespace App\Exports;

use App\Models\Sale;
use App\Support\ChartPeriod;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class SalesReportExport
{
    /** Statuses that are not real sales yet / any more. */
    public const EXCLUDED_STATUSES = ['draft', 'canceled'];

    private const CSV_SHEETS = ['summary', 'items', 'products'];

    public function __construct(
        public readonly CarbonImmutable $from,
        public readonly CarbonImmutable $until,
        public readonly array $statuses,
        public readonly ?int $customerId = null,
        public readonly string $format = 'xlsx',
        public readonly string $csvSheet = 'summary',
        public readonly string $delimiter = ';',
    ) {}

    /** @param array{from: string, until: string, statuses: array, customer_id?: mixed, format?: string, csv_sheet?: string, delimiter?: string} $data */
    public static function fromForm(array $data): self
    {
        $csvSheet = $data['csv_sheet'] ?? 'summary';
        return new self(
            from: CarbonImmutable::parse($data['from'], ChartPeriod::TZ)->startOfDay(),
            until: CarbonImmutable::parse($data['until'], ChartPeriod::TZ)->startOfDay(),
            statuses: array_values((array) $data['statuses']),
            customerId: filled($data['customer_id'] ?? null) ? (int) $data['customer_id'] : null,
            format: ($data['format'] ?? 'xlsx') === 'csv' ? 'csv' : 'xlsx',
            csvSheet: in_array($csvSheet, self::CSV_SHEETS, true) ? $csvSheet : 'summary',
            delimiter: ($data['delimiter'] ?? ';') === ',' ? ',' : ';',
        );
    }

    public function filename(): string
    {
        $base = 'laporan-penjualan_' . $this->from->format('Y-m-d') . '_' . $this->until->format('Y-m-d');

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
        $sheets = $this->sheets();

        if ($this->format === 'csv') {
            SalesReportWriter::csv($path, $sheets[$this->csvSheet], $this->delimiter);

            return;
        }

        SalesReportWriter::xlsx($path, $sheets);
    }

    // ------------------------------------------------------------------

    /** The sales in scope: same period / status / customer for every sheet. */
    private function sales(): Builder
    {
        $query = Sale::query()->whereIn('status', $this->statuses);

        if ($this->customerId) {
            $query->where('customer_id', $this->customerId);
        }

        return ChartPeriod::inRange($query, 'order_date', $this->from, $this->until);
    }

    /** @return array<string, array> */
    private function sheets(): array
    {
        return [
            'summary'  => $this->summarySheet(),
            'items'    => $this->itemsSheet(),
            'products' => $this->productsSheet(),
        ];
    }

    private function summarySheet(): array
    {
        $totals = array_fill_keys(['count', 'qty', 'subtotal', 'discount', 'shipping', 'total', 'paid', 'remaining'], 0.0);

        $rows = function () use (&$totals) {
            $sales = $this->sales()
                ->with(['customer:id,name', 'employee:id,name', 'items:id,sale_id,quantity'])
                ->orderBy('order_date')
                ->orderBy('id')
                ->get();

            foreach ($sales as $sale) {
                $qty = (int) $sale->items->sum('quantity');
                $remaining = max(0.0, (float) $sale->total - (float) $sale->amount_paid);

                $totals['count']++;
                $totals['qty'] += $qty;
                $totals['subtotal'] += (float) $sale->subtotal;
                $totals['discount'] += (float) $sale->discount;
                $totals['shipping'] += (float) $sale->shipping_fee;
                $totals['total'] += (float) $sale->total;
                $totals['paid'] += (float) $sale->amount_paid;
                $totals['remaining'] += $remaining;

                yield [
                    $sale->sku,
                    $sale->order_date,
                    $sale->delivery_date,
                    $sale->customer?->name,
                    $sale->employee?->name,
                    $sale->status,
                    $sale->payment_status,
                    $qty,
                    (float) $sale->subtotal,
                    (float) $sale->discount,
                    (float) $sale->shipping_fee,
                    (float) $sale->total,
                    (float) $sale->amount_paid,
                    $remaining,
                    $sale->note,
                ];
            }
        };

        return [
            'name'    => 'Penjualan',
            'columns' => [
                ['No. Invoice', 'text', 20],
                ['Tanggal Order', 'date', 14],
                ['Tanggal Kirim', 'date', 14],
                ['Pelanggan', 'text', 28],
                ['Karyawan', 'text', 20],
                ['Status', 'text', 14],
                ['Status Bayar', 'text', 14],
                ['Qty (pcs)', 'int', 11],
                ['Subtotal (Rp)', 'money', 16],
                ['Diskon (Rp)', 'money', 14],
                ['Ongkir (Rp)', 'money', 14],
                ['Total (Rp)', 'money', 16],
                ['Dibayar (Rp)', 'money', 16],
                ['Sisa Tagihan (Rp)', 'money', 18],
                ['Catatan', 'text', 32],
            ],
            'rows'   => $rows(),
            // by reference: an arrow fn would copy $totals now, before any row was counted
            'totals' => function () use (&$totals) {
                return [
                    'TOTAL (' . (int) $totals['count'] . ' transaksi)', null, null, null, null, null, null,
                    (int) $totals['qty'], $totals['subtotal'], $totals['discount'], $totals['shipping'],
                    $totals['total'], $totals['paid'], $totals['remaining'], null,
                ];
            },
        ];
    }

    private function itemsSheet(): array
    {
        $totals = ['qty' => 0, 'amount' => 0.0];

        $rows = function () use (&$totals) {
            $sales = $this->sales()
                ->with(['customer:id,name', 'items.productVariant.product'])
                ->orderBy('order_date')
                ->orderBy('id')
                ->get();

            foreach ($sales as $sale) {
                foreach ($sale->items->sortBy('id') as $item) {
                    $variant = $item->productVariant;

                    $totals['qty'] += (int) $item->quantity;
                    $totals['amount'] += (float) $item->line_total;

                    yield [
                        $sale->sku,
                        $sale->order_date,
                        $sale->customer?->name,
                        $sale->status,
                        $variant?->product?->name,
                        $variant?->sku,
                        $variant?->size,
                        $variant?->color,
                        (int) $item->quantity,
                        (float) $item->unit_price,
                        (float) $item->discount,
                        (float) $item->line_total,
                    ];
                }
            }
        };

        return [
            'name'    => 'Detail Item',
            'columns' => [
                ['No. Invoice', 'text', 20],
                ['Tanggal Order', 'date', 14],
                ['Pelanggan', 'text', 28],
                ['Status', 'text', 14],
                ['Produk', 'text', 28],
                ['SKU Varian', 'text', 18],
                ['Ukuran', 'text', 10],
                ['Warna', 'text', 14],
                ['Qty (pcs)', 'int', 11],
                ['Harga Satuan (Rp)', 'money', 18],
                ['Diskon (Rp)', 'money', 14],
                ['Total Baris (Rp)', 'money', 18],
            ],
            'rows'   => $rows(),
            'totals' => function () use (&$totals) {
                return ['TOTAL', null, null, null, null, null, null, null, $totals['qty'], null, null, $totals['amount']];
            },
        ];
    }

    private function productsSheet(): array
    {
        $totals = ['qty' => 0, 'amount' => 0.0];

        $rows = function () use (&$totals) {
            $lines = DB::table('sale_items')
                ->join('product_variants', 'product_variants.id', '=', 'sale_items.product_variant_id')
                ->join('products', 'products.id', '=', 'product_variants.product_id')
                ->whereIn('sale_items.sale_id', $this->sales()->select('sales.id'))
                ->selectRaw('products.name as product, product_variants.sku as sku, product_variants.size as size, product_variants.color as color, COUNT(DISTINCT sale_items.sale_id) as orders, SUM(sale_items.quantity) as qty, SUM(sale_items.line_total) as revenue')
                ->groupBy('product_variants.id', 'products.name', 'product_variants.sku', 'product_variants.size', 'product_variants.color')
                ->orderByDesc('revenue')
                ->get();

            foreach ($lines as $line) {
                $qty = (int) $line->qty;
                $revenue = (float) $line->revenue;

                $totals['qty'] += $qty;
                $totals['amount'] += $revenue;

                yield [
                    $line->product,
                    $line->sku,
                    $line->size,
                    $line->color,
                    (int) $line->orders,
                    $qty,
                    $revenue,
                    $qty > 0 ? round($revenue / $qty, 2) : 0.0,
                ];
            }
        };

        return [
            'name'    => 'Rekap Produk',
            'columns' => [
                ['Produk', 'text', 28],
                ['SKU Varian', 'text', 18],
                ['Ukuran', 'text', 10],
                ['Warna', 'text', 14],
                ['Jumlah Order', 'int', 14],
                ['Qty Terjual (pcs)', 'int', 18],
                ['Omzet Item (Rp)', 'money', 18],
                ['Rata-rata Harga (Rp)', 'money', 20],
            ],
            'rows'   => $rows(),
            'totals' => function () use (&$totals) {
                return ['TOTAL', null, null, null, null, $totals['qty'], $totals['amount'], null];
            },
        ];
    }
}