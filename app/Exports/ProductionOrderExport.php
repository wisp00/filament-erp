<?php

namespace App\Exports;

use App\Models\ProductionOrder;
use App\Support\ChartPeriod;
use App\Support\ProductionStages;
use Carbon\CarbonImmutable;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ProductionOrderExport
{
    /** Which date the period filter applies to. */
    public const DATE_FIELDS = [
        'start_date'            => 'Tanggal mulai',
        'estimated_finish_date' => 'Estimasi selesai',
        'actual_finish_date'    => 'Selesai aktual',
    ];

    private const CSV_SHEETS = ['orders', 'outputs', 'materials', 'tasks'];

    private ?Collection $loaded = null;

    /** @param array<int, string> $stages canonical stages, see ProductionStages::FLOW */
    public function __construct(
        public readonly CarbonImmutable $from,
        public readonly CarbonImmutable $until,
        public readonly string $dateField,
        public readonly array $stages,
        public readonly ?int $productId = null,
        public readonly string $format = 'xlsx',
        public readonly string $csvSheet = 'orders',
        public readonly string $delimiter = ';',
    ) {}

    public static function fromForm(array $data): self
    {
        // these are hidden (so absent) depending on the chosen format
        $csvSheet = $data['csv_sheet'] ?? 'orders';
        $dateField = $data['date_field'] ?? 'start_date';

        return new self(
            from: CarbonImmutable::parse($data['from'], ChartPeriod::TZ)->startOfDay(),
            until: CarbonImmutable::parse($data['until'], ChartPeriod::TZ)->startOfDay(),
            dateField: array_key_exists($dateField, self::DATE_FIELDS) ? $dateField : 'start_date',
            stages: array_values(array_intersect(ProductionStages::FLOW, (array) ($data['stages'] ?? []))),
            productId: filled($data['product_id'] ?? null) ? (int) $data['product_id'] : null,
            format: ($data['format'] ?? 'xlsx') === 'csv' ? 'csv' : 'xlsx',
            csvSheet: in_array($csvSheet, self::CSV_SHEETS, true) ? $csvSheet : 'orders',
            delimiter: ($data['delimiter'] ?? ';') === ',' ? ',' : ';',
        );
    }

    public function filename(): string
    {
        $base = 'laporan-produksi_' . $this->from->format('Y-m-d') . '_' . $this->until->format('Y-m-d');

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
        $sheets = $this->sheetsFor($this->orders());

        if ($this->format === 'csv') {
            SalesReportWriter::csv($path, $sheets[$this->csvSheet], $this->delimiter);

            return;
        }

        SalesReportWriter::xlsx($path, $sheets);
    }

    // ------------------------------------------------------------------
    // Loading (the only part that touches the database)
    // ------------------------------------------------------------------

    private function orders(): Collection
    {
        return $this->loaded ??= $this->query()
            ->with([
                'product:id,name',
                'sale:id,sku,customer_id',
                'sale.customer:id,name',
                'outputs.productVariant:id,sku,size,color',
                'materialUsages.material:id,name,uom',
                'tasks.employee:id,name',
                'tasks.payroll:id,period',
                'costs',
            ])
            ->orderBy($this->dateField)
            ->orderBy('order_number')
            ->get();
    }

    private function query(): Builder
    {
        $query = ProductionOrder::query()->whereIn('status', ProductionStages::values($this->stages));

        if ($this->productId) {
            $query->where('product_id', $this->productId);
        }

        return ChartPeriod::inRange($query, $this->dateField, $this->from, $this->until);
    }

    // ------------------------------------------------------------------
    // Sheets (plain PHP over already-loaded orders)
    // ------------------------------------------------------------------

    /** @return array<string, array> */
    public function sheetsFor(Collection $orders): array
    {
        return [
            'orders'    => $this->ordersSheet($orders),
            'outputs'   => $this->outputsSheet($orders),
            'materials' => $this->materialsSheet($orders),
            'tasks'     => $this->tasksSheet($orders),
        ];
    }

    private function ordersSheet(Collection $orders): array
    {
        $t = array_fill_keys(['count', 'target', 'good', 'bad', 'material', 'labor', 'other', 'total', 'unpaid'], 0.0);

        $rows = function () use ($orders, &$t) {
            foreach ($orders as $order) {
                $stage = ProductionStages::stageOf($order->status);

                $target = (int) $order->planned_quantity;
                $good = (int) $order->outputs->sum('quantity');
                $bad = (int) $order->outputs->sum('defective_quantity');

                // a finalized cost row wins; otherwise estimate from what has been entered so far
                $final = $order->costs->sortByDesc('id')->first();

                if ($final) {
                    $material = (float) $final->material_cost;
                    $labor = (float) $final->labor_cost;
                    $other = (float) $final->other_cost + (float) $final->overhead_cost;
                    $total = (float) $final->total_cost;
                    $perUnit = (float) $final->cost_per_unit;
                    $source = 'Final';
                } else {
                    $material = (float) $order->materialUsages->sum(fn ($u) => (float) $u->actual_quantity * (float) $u->unit_cost);
                    $labor = (float) $order->tasks->sum('total_amount');
                    $other = 0.0;
                    $total = $material + $labor;
                    $perUnit = $good > 0 ? $total / $good : null;
                    $source = 'Estimasi';
                }

                $unpaid = (float) $order->tasks->whereNull('payroll_id')->sum('total_amount');

                $t['count']++;
                $t['target'] += $target;
                $t['good'] += $good;
                $t['bad'] += $bad;
                $t['material'] += $material;
                $t['labor'] += $labor;
                $t['other'] += $other;
                $t['total'] += $total;
                $t['unpaid'] += $unpaid;

                yield [
                    self::orderLabel($order),
                    $order->product?->name,
                    $order->sale?->sku,
                    $order->sale?->customer?->name,
                    ProductionStages::label($order->status),
                    $order->start_date,
                    $order->estimated_finish_date,
                    $order->actual_finish_date,
                    self::lateDays($order, $stage),
                    $target,
                    $good,
                    $bad,
                    self::fraction($bad, $good + $bad),
                    self::fraction($good, $target),
                    $material,
                    $labor,
                    $other,
                    $total,
                    $perUnit,
                    $source,
                    $unpaid,
                    $order->note,
                ];
            }
        };

        return [
            'name'    => 'Order Produksi',
            'columns' => [
                ['No. Produksi', 'text', 14],
                ['Produk', 'text', 28],
                ['No. Pesanan', 'text', 18],
                ['Pelanggan', 'text', 26],
                ['Status', 'text', 14],
                ['Tanggal Mulai', 'date', 14],
                ['Estimasi Selesai', 'date', 16],
                ['Selesai Aktual', 'date', 14],
                ['Terlambat (hari)', 'int', 16],
                ['Target (pcs)', 'int', 13],
                ['Hasil Bagus (pcs)', 'int', 17],
                ['Cacat (pcs)', 'int', 12],
                ['Reject (%)', 'percent', 11],
                ['Pencapaian (%)', 'percent', 14],
                ['Biaya Bahan (Rp)', 'money', 17],
                ['Biaya Upah (Rp)', 'money', 16],
                ['Biaya Lain (Rp)', 'money', 15],
                ['Total Biaya (Rp)', 'money', 17],
                ['Biaya / Pcs (Rp)', 'money', 16],
                ['Sumber Biaya', 'text', 13],
                ['Upah Belum Dibayar (Rp)', 'money', 23],
                ['Catatan', 'text', 30],
            ],
            'rows'   => $rows(),
            // by reference: an arrow fn would copy $t before any row was counted
            'totals' => function () use (&$t) {
                return [
                    'TOTAL (' . (int) $t['count'] . ' order)', null, null, null, null, null, null, null, null,
                    (int) $t['target'], (int) $t['good'], (int) $t['bad'],
                    self::fraction($t['bad'], $t['good'] + $t['bad']),
                    self::fraction($t['good'], $t['target']),
                    $t['material'], $t['labor'], $t['other'], $t['total'],
                    null,   // no blended cost/pcs: it would mix finished and unfinished orders
                    null, $t['unpaid'], null,
                ];
            },
        ];
    }

    private function outputsSheet(Collection $orders): array
    {
        $t = ['good' => 0, 'bad' => 0];

        $rows = function () use ($orders, &$t) {
            foreach ($orders as $order) {
                foreach ($order->outputs->sortBy('id') as $output) {
                    $variant = $output->productVariant;
                    $good = (int) $output->quantity;
                    $bad = (int) $output->defective_quantity;

                    $t['good'] += $good;
                    $t['bad'] += $bad;

                    yield [
                        self::orderLabel($order),
                        $order->product?->name,
                        $output->produced_date,
                        $variant?->sku,
                        $variant?->size,
                        $variant?->color,
                        $good,
                        $bad,
                        self::fraction($bad, $good + $bad),
                    ];
                }
            }
        };

        return [
            'name'    => 'Hasil Produksi',
            'columns' => [
                ['No. Produksi', 'text', 14],
                ['Produk', 'text', 28],
                ['Tanggal Produksi', 'date', 16],
                ['SKU Varian', 'text', 18],
                ['Ukuran', 'text', 10],
                ['Warna', 'text', 14],
                ['Qty Bagus (pcs)', 'int', 16],
                ['Qty Cacat (pcs)', 'int', 16],
                ['Reject (%)', 'percent', 11],
            ],
            'rows'   => $rows(),
            'totals' => function () use (&$t) {
                return ['TOTAL', null, null, null, null, null, $t['good'], $t['bad'], self::fraction($t['bad'], $t['good'] + $t['bad'])];
            },
        ];
    }

    private function materialsSheet(Collection $orders): array
    {
        $t = ['planned' => 0.0, 'actual' => 0.0];

        $rows = function () use ($orders, &$t) {
            foreach ($orders as $order) {
                foreach ($order->materialUsages->sortBy('id') as $usage) {
                    $planned = (float) $usage->planned_quantity;
                    $actual = (float) $usage->actual_quantity;
                    $unitCost = (float) $usage->unit_cost;

                    $t['planned'] += $planned * $unitCost;
                    $t['actual'] += $actual * $unitCost;

                    yield [
                        self::orderLabel($order),
                        $order->product?->name,
                        $usage->material?->name,
                        $usage->material?->uom,
                        $planned,
                        $actual,
                        $actual > 0 ? $actual - $planned : null,   // blank until an actual quantity is entered
                        $unitCost,
                        $planned * $unitCost,
                        $actual * $unitCost,
                    ];
                }
            }
        };

        return [
            'name'    => 'Pemakaian Bahan',
            'columns' => [
                ['No. Produksi', 'text', 14],
                ['Produk', 'text', 28],
                ['Bahan', 'text', 28],
                ['Satuan', 'text', 10],
                ['Rencana', 'decimal', 12],
                ['Aktual', 'decimal', 12],
                ['Selisih', 'decimal', 12],
                ['Harga Satuan (Rp)', 'money', 18],
                ['Biaya Rencana (Rp)', 'money', 19],
                ['Biaya Aktual (Rp)', 'money', 18],
            ],
            'rows'   => $rows(),
            'totals' => function () use (&$t) {
                return ['TOTAL', null, null, null, null, null, null, null, $t['planned'], $t['actual']];
            },
        ];
    }

    private function tasksSheet(Collection $orders): array
    {
        $t = ['qty' => 0, 'amount' => 0.0];

        $rows = function () use ($orders, &$t) {
            foreach ($orders as $order) {
                foreach ($order->tasks->sortBy([['task_date', 'asc'], ['id', 'asc']]) as $task) {
                    $t['qty'] += (int) $task->quantity;
                    $t['amount'] += (float) $task->total_amount;

                    yield [
                        self::orderLabel($order),
                        $order->product?->name,
                        $task->task_date,
                        $task->employee?->name,
                        $task->task_type,
                        (int) $task->quantity,
                        (float) $task->rate,
                        (float) $task->total_amount,
                        $task->payroll_id ? 'Sudah dibayar' : 'Belum dibayar',
                        $task->payroll?->period,
                    ];
                }
            }
        };

        return [
            'name'    => 'Upah Tugas',
            'columns' => [
                ['No. Produksi', 'text', 14],
                ['Produk', 'text', 28],
                ['Tanggal', 'date', 14],
                ['Karyawan', 'text', 22],
                ['Tahap', 'text', 12],
                ['Qty (pcs)', 'int', 11],
                ['Upah / pcs (Rp)', 'money', 16],
                ['Total Upah (Rp)', 'money', 16],
                ['Status Bayar', 'text', 15],
                ['Periode Slip', 'text', 13],
            ],
            'rows'   => $rows(),
            'totals' => function () use (&$t) {
                return ['TOTAL', null, null, null, null, $t['qty'], null, $t['amount'], null, null];
            },
        ];
    }

    // ------------------------------------------------------------------

    private static function orderLabel($order): string
    {
        return 'PO-' . str_pad((string) $order->order_number, 4, '0', STR_PAD_LEFT);
    }

    /** part / whole as a fraction (0.032 = 3.2%), 0 when there is no whole. */
    private static function fraction(float|int $part, float|int $whole): float
    {
        return $whole > 0 ? $part / $whole : 0.0;
    }

    /** Days past the estimated finish: for open orders until today, for finished ones until the actual finish. */
    private static function lateDays($order, string $stage): int
    {
        if ($stage === 'canceled' || ! $order->estimated_finish_date) {
            return 0;
        }

        $due = self::day($order->estimated_finish_date);

        $end = match (true) {
            $stage === 'completed' => $order->actual_finish_date ? self::day($order->actual_finish_date) : null,
            default                => self::day((new DateTimeImmutable('now', new DateTimeZone(ChartPeriod::TZ)))->format('Y-m-d')),
        };

        return ($end && $end > $due) ? (int) $due->diff($end)->days : 0;
    }

    private static function day(DateTimeInterface|string $date): DateTimeImmutable
    {
        return new DateTimeImmutable($date instanceof DateTimeInterface ? $date->format('Y-m-d') : substr($date, 0, 10));
    }
}