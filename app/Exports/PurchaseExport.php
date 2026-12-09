<?php

namespace App\Exports;

use App\Models\Purchase;
use App\Support\ChartPeriod;
use Carbon\CarbonImmutable;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use Illuminate\Support\Collection;

class PurchaseExport
{
    /** Statuses that are not real purchases (yet / any more): no debt, no overdue. */
    public const NON_BINDING_STATUSES = ['draft', 'canceled', 'cancelled'];

    private const CSV_SHEETS = ['purchases', 'items', 'materials', 'vendors'];

    private ?Collection $loaded = null;

    public function __construct(
        public readonly CarbonImmutable $from,
        public readonly CarbonImmutable $until,
        public readonly array $statuses,
        public readonly ?int $vendorId = null,
        public readonly bool $onlyUnpaid = false,
        public readonly string $format = 'xlsx',
        public readonly string $csvSheet = 'purchases',
        public readonly string $delimiter = ';',
    ) {}

    public static function fromForm(array $data): self
    {
        // csv_sheet / delimiter are hidden (so absent) when the format is Excel
        $csvSheet = $data['csv_sheet'] ?? 'purchases';

        return new self(
            from: CarbonImmutable::parse($data['from'], ChartPeriod::TZ)->startOfDay(),
            until: CarbonImmutable::parse($data['until'], ChartPeriod::TZ)->startOfDay(),
            statuses: array_values((array) ($data['statuses'] ?? [])),
            vendorId: filled($data['vendor_id'] ?? null) ? (int) $data['vendor_id'] : null,
            onlyUnpaid: (bool) ($data['only_unpaid'] ?? false),
            format: ($data['format'] ?? 'xlsx') === 'csv' ? 'csv' : 'xlsx',
            csvSheet: in_array($csvSheet, self::CSV_SHEETS, true) ? $csvSheet : 'purchases',
            delimiter: ($data['delimiter'] ?? ';') === ',' ? ',' : ';',
        );
    }

    public function filename(): string
    {
        $base = 'laporan-pembelian_' . $this->from->format('Y-m-d') . '_' . $this->until->format('Y-m-d');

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
        $sheets = $this->sheetsFor($this->purchases());

        if ($this->format === 'csv') {
            SalesReportWriter::csv($path, $sheets[$this->csvSheet], $this->delimiter);

            return;
        }

        SalesReportWriter::xlsx($path, $sheets);
    }

    // ------------------------------------------------------------------
    // Loading (the only part that touches the database)
    // ------------------------------------------------------------------

    private function purchases(): Collection
    {
        if ($this->loaded) {
            return $this->loaded;
        }

        $query = Purchase::query()->whereIn('status', $this->statuses);

        if ($this->vendorId) {
            $query->where('vendor_id', $this->vendorId);
        }

        if ($this->onlyUnpaid) {
            $query->whereColumn('total', '>', 'amount_paid');
        }

        return $this->loaded = ChartPeriod::inRange($query, 'purchase_date', $this->from, $this->until)
            ->with(['vendor:id,name', 'creator:id,name', 'items.material:id,code,name,uom'])
            ->orderBy('purchase_date')
            ->orderBy('id')
            ->get();
    }

    // ------------------------------------------------------------------
    // Sheets (plain PHP over already-loaded purchases)
    // ------------------------------------------------------------------

    /** @return array<string, array> */
    public function sheetsFor(Collection $purchases): array
    {
        return [
            'purchases' => $this->purchasesSheet($purchases),
            'items'     => $this->itemsSheet($purchases),
            'materials' => $this->materialsSheet($purchases),
            'vendors'   => $this->vendorsSheet($purchases),
        ];
    }

    private function purchasesSheet(Collection $purchases): array
    {
        $t = array_fill_keys(['count', 'lines', 'subtotal', 'discount', 'shipping', 'tax', 'total', 'paid', 'remaining'], 0.0);

        $rows = function () use ($purchases, &$t) {
            foreach ($purchases as $purchase) {
                $remaining = self::remaining($purchase);
                $lines = $purchase->items->count();

                $t['count']++;
                $t['lines'] += $lines;
                $t['subtotal'] += (float) $purchase->subtotal;
                $t['discount'] += (float) $purchase->discount;
                $t['shipping'] += (float) $purchase->shipping_cost;
                $t['tax'] += (float) $purchase->tax;
                $t['total'] += (float) $purchase->total;
                $t['paid'] += (float) $purchase->amount_paid;
                $t['remaining'] += $remaining;

                yield [
                    $purchase->purchase_number,
                    $purchase->purchase_date,
                    $purchase->due_date,
                    $purchase->vendor?->name,
                    $purchase->vendor_invoice_number,
                    $purchase->status,
                    $purchase->payment_status,
                    $lines,
                    (float) $purchase->subtotal,
                    (float) $purchase->discount,
                    (float) $purchase->shipping_cost,
                    (float) $purchase->tax,
                    (float) $purchase->total,
                    (float) $purchase->amount_paid,
                    $remaining,
                    self::overdueDays($purchase, $remaining),
                    $purchase->creator?->name,
                    $purchase->note,
                ];
            }
        };

        return [
            'name'    => 'Pembelian',
            'columns' => [
                ['No. Pembelian', 'text', 18],
                ['Tanggal', 'date', 13],
                ['Jatuh Tempo', 'date', 13],
                ['Vendor', 'text', 28],
                ['No. Invoice Vendor', 'text', 20],
                ['Status', 'text', 12],
                ['Status Bayar', 'text', 13],
                ['Jumlah Item', 'int', 12],
                ['Subtotal (Rp)', 'money', 16],
                ['Diskon (Rp)', 'money', 14],
                ['Ongkir (Rp)', 'money', 14],
                ['Pajak (Rp)', 'money', 13],
                ['Total (Rp)', 'money', 16],
                ['Dibayar (Rp)', 'money', 16],
                ['Sisa Hutang (Rp)', 'money', 17],
                ['Terlambat (hari)', 'int', 16],
                ['Dibuat Oleh', 'text', 18],
                ['Catatan', 'text', 30],
            ],
            'rows'   => $rows(),
            // by reference: an arrow fn would copy $t before any row was counted
            'totals' => function () use (&$t) {
                return [
                    'TOTAL (' . (int) $t['count'] . ' pembelian)', null, null, null, null, null, null,
                    (int) $t['lines'], $t['subtotal'], $t['discount'], $t['shipping'], $t['tax'],
                    $t['total'], $t['paid'], $t['remaining'], null, null, null,
                ];
            },
        ];
    }

    private function itemsSheet(Collection $purchases): array
    {
        $t = ['amount' => 0.0];

        $rows = function () use ($purchases, &$t) {
            foreach ($purchases as $purchase) {
                foreach ($purchase->items->sortBy('id') as $item) {
                    $amount = self::lineTotal($item);
                    $t['amount'] += $amount;

                    yield [
                        $purchase->purchase_number,
                        $purchase->purchase_date,
                        $purchase->vendor?->name,
                        $purchase->status,
                        $item->material?->code,
                        $item->material?->name,
                        $item->material?->uom,
                        (int) $item->quantity,
                        (float) $item->unit_price,
                        $amount,
                    ];
                }
            }
        };

        return [
            'name'    => 'Detail Item',
            'columns' => [
                ['No. Pembelian', 'text', 18],
                ['Tanggal', 'date', 13],
                ['Vendor', 'text', 28],
                ['Status', 'text', 12],
                ['Kode Bahan', 'text', 16],
                ['Bahan', 'text', 30],
                ['Satuan', 'text', 10],
                ['Qty', 'int', 10],
                ['Harga Satuan (Rp)', 'money', 18],
                ['Total Baris (Rp)', 'money', 17],
            ],
            'rows'   => $rows(),
            // no qty total: it would add up meters, kilos and pieces
            'totals' => function () use (&$t) {
                return ['TOTAL', null, null, null, null, null, null, null, null, $t['amount']];
            },
        ];
    }

    private function materialsSheet(Collection $purchases): array
    {
        $t = ['amount' => 0.0];

        $rows = function () use ($purchases, &$t) {
            $groups = [];

            foreach ($purchases as $purchase) {
                foreach ($purchase->items as $item) {
                    $key = (int) $item->material_id;
                    $price = (float) $item->unit_price;

                    $groups[$key] ??= ['material' => $item->material, 'purchases' => [], 'qty' => 0, 'amount' => 0.0, 'min' => $price, 'max' => $price, 'last' => null];

                    $groups[$key]['purchases'][$purchase->id] = true;
                    $groups[$key]['qty'] += (int) $item->quantity;
                    $groups[$key]['amount'] += self::lineTotal($item);
                    $groups[$key]['min'] = min($groups[$key]['min'], $price);
                    $groups[$key]['max'] = max($groups[$key]['max'], $price);

                    $date = self::day($purchase->purchase_date);
                    if ($groups[$key]['last'] === null || $date > $groups[$key]['last']) {
                        $groups[$key]['last'] = $date;
                    }
                }
            }

            uasort($groups, fn ($a, $b) => $b['amount'] <=> $a['amount']);

            foreach ($groups as $g) {
                $t['amount'] += $g['amount'];

                yield [
                    $g['material']?->code,
                    $g['material']?->name,
                    $g['material']?->uom,
                    count($g['purchases']),
                    $g['qty'],
                    $g['amount'],
                    $g['qty'] > 0 ? round($g['amount'] / $g['qty'], 2) : 0.0,
                    $g['min'],
                    $g['max'],
                    $g['last'],
                ];
            }
        };

        return [
            'name'    => 'Rekap Bahan',
            'columns' => [
                ['Kode Bahan', 'text', 16],
                ['Bahan', 'text', 30],
                ['Satuan', 'text', 10],
                ['Jumlah Pembelian', 'int', 17],
                ['Qty', 'int', 10],
                ['Total Pembelian (Rp)', 'money', 21],
                ['Harga Rata-rata (Rp)', 'money', 20],
                ['Harga Terendah (Rp)', 'money', 20],
                ['Harga Tertinggi (Rp)', 'money', 20],
                ['Pembelian Terakhir', 'date', 18],
            ],
            'rows'   => $rows(),
            'totals' => function () use (&$t) {
                return ['TOTAL', null, null, null, null, $t['amount'], null, null, null, null];
            },
        ];
    }

    private function vendorsSheet(Collection $purchases): array
    {
        $t = ['count' => 0, 'total' => 0.0, 'paid' => 0.0, 'remaining' => 0.0];

        $rows = function () use ($purchases, &$t) {
            $groups = [];

            foreach ($purchases as $purchase) {
                $key = (int) $purchase->vendor_id;

                $groups[$key] ??= ['vendor' => $purchase->vendor?->name, 'count' => 0, 'total' => 0.0, 'paid' => 0.0, 'remaining' => 0.0, 'last' => null];

                $groups[$key]['count']++;
                $groups[$key]['total'] += (float) $purchase->total;
                $groups[$key]['paid'] += (float) $purchase->amount_paid;
                $groups[$key]['remaining'] += self::remaining($purchase);

                $date = self::day($purchase->purchase_date);
                if ($groups[$key]['last'] === null || $date > $groups[$key]['last']) {
                    $groups[$key]['last'] = $date;
                }
            }

            uasort($groups, fn ($a, $b) => $b['total'] <=> $a['total']);

            foreach ($groups as $g) {
                $t['count'] += $g['count'];
                $t['total'] += $g['total'];
                $t['paid'] += $g['paid'];
                $t['remaining'] += $g['remaining'];

                yield [$g['vendor'], $g['count'], $g['total'], $g['paid'], $g['remaining'], $g['last']];
            }
        };

        return [
            'name'    => 'Rekap Vendor',
            'columns' => [
                ['Vendor', 'text', 30],
                ['Jumlah Pembelian', 'int', 17],
                ['Total Pembelian (Rp)', 'money', 21],
                ['Dibayar (Rp)', 'money', 16],
                ['Sisa Hutang (Rp)', 'money', 17],
                ['Pembelian Terakhir', 'date', 18],
            ],
            'rows'   => $rows(),
            'totals' => function () use (&$t) {
                return ['TOTAL', (int) $t['count'], $t['total'], $t['paid'], $t['remaining'], null];
            },
        ];
    }

    // ------------------------------------------------------------------

    private static function lineTotal($item): float
    {
        return $item->line_total !== null
            ? (float) $item->line_total
            : (float) $item->quantity * (float) $item->unit_price;
    }

    /** What is still owed to the vendor: nothing for drafts and canceled purchases. */
    private static function remaining($purchase): float
    {
        if (in_array(strtolower((string) $purchase->status), self::NON_BINDING_STATUSES, true)) {
            return 0.0;
        }

        return max(0.0, (float) $purchase->total - (float) $purchase->amount_paid);
    }

    /** Days past the due date while something is still owed. */
    private static function overdueDays($purchase, float $remaining): int
    {
        if ($remaining <= 0 || ! $purchase->due_date) {
            return 0;
        }

        $due = self::day($purchase->due_date);
        $today = self::day((new DateTimeImmutable('now', new DateTimeZone(ChartPeriod::TZ)))->format('Y-m-d'));

        return $today > $due ? (int) $due->diff($today)->days : 0;
    }

    private static function day(DateTimeInterface|string $date): DateTimeImmutable
    {
        return new DateTimeImmutable($date instanceof DateTimeInterface ? $date->format('Y-m-d') : substr($date, 0, 10));
    }
}