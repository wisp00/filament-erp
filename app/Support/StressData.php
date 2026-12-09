<?php

namespace App\Support;

use DateTimeImmutable;

/**
 * Generates realistic-looking rows for load testing, without Faker.
 * Pure PHP (no database access): StressSeed reads the masters, calls this, and inserts the rows.
 *
 * Every money value is a whole number of Rupiah, so the CHECK constraints
 * (total = subtotal - discount + shipping, ...) hold exactly.
 */
final class StressData
{
    // ---- vocabulary: edit these to the spellings your forms really store ----------------
    public const SALE_STATUSES     = ['completed' => 40, 'delivered' => 15, 'shipped' => 10, 'confirmed' => 10, 'pending' => 10, 'draft' => 5, 'canceled' => 10];
    public const PURCHASE_STATUSES = ['received' => 60, 'ordered' => 20, 'draft' => 10, 'canceled' => 10];
    public const ORDER_STATUSES    = ['Draft' => 10, 'Potong' => 15, 'Jahit' => 20, 'Finishing' => 15, 'Selesai' => 35, 'canceled' => 5];
    public const TASK_TYPES        = ['Potong' => 1000, 'Jahit' => 2500, 'Finishing' => 800];   // type => wage per pcs, in flow order
    public const PAY_METHODS       = ['cash', 'bank_transfer'];

    private const FIRST = ['Budi', 'Siti', 'Agus', 'Dewi', 'Rizki', 'Putri', 'Andi', 'Wulan', 'Hendra', 'Rina', 'Joko', 'Sari', 'Eko', 'Maya', 'Dimas', 'Lestari', 'Fajar', 'Ayu', 'Bayu', 'Nur'];
    private const LAST  = ['Santoso', 'Wijaya', 'Pratama', 'Hidayat', 'Saputra', 'Kusuma', 'Nugroho', 'Setiawan', 'Rahayu', 'Hakim', 'Firmansyah', 'Utami', 'Permana', 'Susanto', 'Maulana'];
    private const SHOP  = ['Toko', 'CV', 'UD', 'PT', 'Butik', 'Grosir'];
    private const WORD  = ['Maju', 'Jaya', 'Abadi', 'Sentosa', 'Makmur', 'Berkah', 'Mulia', 'Sejahtera', 'Lancar', 'Prima', 'Karya', 'Mandiri', 'Sukses', 'Utama'];
    private const CITY  = ['Jakarta', 'Bandung', 'Surabaya', 'Semarang', 'Medan', 'Makassar', 'Yogyakarta', 'Bekasi', 'Tangerang', 'Depok'];

    private DateTimeImmutable $today;

    /**
     * @param  array<int, array{id: int, price: int}>  $variants   sellable variants (price already falls back to the product's base price)
     * @param  array<int, array{id: int, price: int}>  $materials  materials with a typical purchase price
     * @param  array<int, array{variants: int[], bom: array<int, array{0: int, 1: float}>}>  $products  product_id => variants + BOM [material_id, qty per pcs]
     * @param  int[]  $customers
     * @param  int[]  $vendors
     * @param  int[]  $employees
     * @param  int[]  $accounts   payment_accounts ids
     */
    public function __construct(
        int $seed,
        private array $variants = [],
        private array $materials = [],
        private array $products = [],
        private array $customers = [],
        private array $vendors = [],
        private array $employees = [],
        private array $accounts = [],
        private int $months = 12,
        private bool $actualFinishRequired = false,   // the table's actual_finish_date is NOT NULL
        ?DateTimeImmutable $today = null,
    ) {
        mt_srand($seed);
        $this->today = ($today ?? new DateTimeImmutable('today'))->setTime(0, 0);
    }

    // ------------------------------------------------------------------ masters

    /** @return array<int, array<string, mixed>> */
    public function customerRows(int $count): array
    {
        $rows = [];

        for ($i = 0; $i < $count; $i++) {
            $rows[] = $this->contact($this->pick(self::SHOP) . ' ' . $this->pick(self::WORD) . ' ' . $this->pick(self::WORD));
        }

        return $rows;
    }

    /** @return array<int, array<string, mixed>> */
    public function vendorRows(int $count): array
    {
        $rows = [];

        for ($i = 0; $i < $count; $i++) {
            $rows[] = $this->contact('CV ' . $this->pick(self::WORD) . ' ' . $this->pick(['Tekstil', 'Kain', 'Aksesoris', 'Benang', 'Garment']));
        }

        return $rows;
    }

    private function contact(string $name): array
    {
        $person = $this->pick(self::FIRST) . ' ' . $this->pick(self::LAST);
        $stamp = $this->today->format('Y-m-d H:i:s');

        return [
            'name'           => $name,
            'address'        => 'Jl. ' . $this->pick(self::WORD) . ' No. ' . $this->int(1, 200) . ', ' . $this->pick(self::CITY),
            'phone_number'   => '08' . $this->int(11, 99) . $this->int(1000000, 9999999),
            'email'          => null,
            'contact_person' => $person,
            'is_active'      => 1,
            'created_at'     => $stamp,
            'updated_at'     => $stamp,
        ];
    }

    // ------------------------------------------------------------------ sales

    /**
     * One sale with its items and payments. 'sale' carries '_ref' => sku; items / payments carry the same '_ref'.
     *
     * @return array{sale: array, items: array[], payments: array[]}
     */
    public function sale(int $n): array
    {
        $sku = sprintf('STR-%07d', $n);
        $orderDate = $this->daysAgo($this->int(0, $this->months * 30));
        $delivery = $orderDate->modify('+' . $this->int(7, 21) . ' days');
        $status = $this->weighted(self::SALE_STATUSES);
        $stamp = $orderDate->format('Y-m-d') . ' 09:00:00';

        $items = [];
        $subtotal = 0;

        foreach ($this->pickMany($this->variants, $this->int(1, 5)) as $variant) {
            $qty = $this->int(1, 40);
            $price = $variant['price'];
            $lineDiscount = $this->chance(20) ? $this->roundK($qty * $price * $this->int(1, 8) / 100) : 0;
            $lineTotal = $qty * $price - $lineDiscount;

            $items[] = [
                '_ref'               => $sku,
                'product_variant_id' => $variant['id'],
                'quantity'           => $qty,
                'unit_price'         => $price,
                'discount'           => $lineDiscount,
                'line_total'         => $lineTotal,
                'created_at'         => $stamp,
                'updated_at'         => $stamp,
            ];
            $subtotal += $lineTotal;
        }

        $discount = $this->chance(15) ? $this->roundK($subtotal * $this->int(1, 5) / 100) : 0;
        $shipping = $this->chance(60) ? $this->int(2, 20) * 5000 : 0;
        $total = $subtotal - $discount + $shipping;

        [$paymentStatus, $paid, $splits] = $this->payment(
            $total,
            match ($status) {
                'draft', 'canceled'      => ['unpaid' => 100],
                'completed', 'delivered' => ['paid' => 85, 'partial' => 10, 'unpaid' => 5],
                default                  => ['unpaid' => 40, 'partial' => 40, 'paid' => 20],
            },
        );

        $payments = [];

        foreach ($splits as $i => [$amount, $type]) {
            $date = $this->capped($orderDate->modify('+' . ($this->int(0, 10) + $i) . ' days'));

            $payments[] = [
                '_ref'               => $sku,
                'payment_account_id' => $this->accounts ? $this->pick($this->accounts) : null,
                'amount'             => $amount,
                'payment_date'       => $date->format('Y-m-d'),
                'payment_type'       => $type,
                'payment_method'     => $this->pick(self::PAY_METHODS),
                'reference'          => null,
                'note'               => null,
                'created_at'         => $stamp,
                'updated_at'         => $stamp,
            ];
        }

        return [
            'sale' => [
                '_ref'           => $sku,
                'sku'            => $sku,
                'customer_id'    => $this->pick($this->customers),
                'employee_id'    => $this->pick($this->employees),
                'order_date'     => $orderDate->format('Y-m-d'),
                'delivery_date'  => $delivery->format('Y-m-d'),
                'status'         => $status,
                'payment_status' => $paymentStatus,
                'subtotal'       => $subtotal,
                'discount'       => $discount,
                'shipping_fee'   => $shipping,
                'total'          => $total,
                'amount_paid'    => $paid,
                'note'           => null,
                'created_at'     => $stamp,
                'updated_at'     => $stamp,
            ],
            'items'    => $items,
            'payments' => $this->accounts ? $payments : [],
        ];
    }

    // ------------------------------------------------------------------ purchases

    /** @return array{purchase: array, items: array[], payments: array[]} */
    public function purchase(int $n): array
    {
        $number = sprintf('STR-PO-%07d', $n);
        $date = $this->daysAgo($this->int(0, $this->months * 30));
        $due = $date->modify($this->chance(50) ? '+14 days' : '+30 days');
        $status = $this->weighted(self::PURCHASE_STATUSES);
        $stamp = $date->format('Y-m-d') . ' 10:00:00';

        $items = [];
        $subtotal = 0;

        foreach ($this->pickMany($this->materials, $this->int(1, 4)) as $material) {
            $qty = $this->int(5, 300);
            $price = max(100, $this->roundK($material['price'] * $this->int(90, 110) / 100, 100));
            $lineTotal = $qty * $price;

            $items[] = [
                '_ref'        => $number,
                'material_id' => $material['id'],
                'quantity'    => $qty,
                'unit_price'  => $price,
                'line_total'  => $lineTotal,
                'created_at'  => $stamp,
                'updated_at'  => $stamp,
            ];
            $subtotal += $lineTotal;
        }

        $discount = $this->chance(10) ? $this->roundK($subtotal * $this->int(1, 3) / 100) : 0;
        $shipping = $this->chance(50) ? $this->int(1, 10) * 10000 : 0;
        $total = $subtotal - $discount + $shipping;

        [$paymentStatus, $paid, $splits] = $this->payment(
            $total,
            match ($status) {
                'draft', 'canceled' => ['unpaid' => 100],
                'received'          => ['paid' => 70, 'partial' => 15, 'unpaid' => 15],
                default             => ['unpaid' => 80, 'partial' => 10, 'paid' => 10],
            },
            fullType: 'payment',
        );

        $payments = [];

        foreach ($splits as $i => [$amount]) {
            $payments[] = [
                '_ref'               => $number,
                'payment_account_id' => $this->pick($this->accounts ?: [1]),
                'amount'             => $amount,
                'payment_method'     => $this->pick(self::PAY_METHODS),
                'reference'          => null,
                'payment_date'       => $this->capped($date->modify('+' . ($this->int(0, 20) + $i) . ' days'))->format('Y-m-d'),
                'note'               => null,
                'created_at'         => $stamp,
                'updated_at'         => $stamp,
            ];
        }

        return [
            'purchase' => [
                '_ref'                  => $number,
                'purchase_number'       => $number,
                'vendor_id'             => $this->pick($this->vendors),
                'vendor_invoice_number' => $this->chance(70) ? 'INV-' . $this->int(10000, 99999) : null,
                'purchase_date'         => $date->format('Y-m-d'),
                'due_date'              => $due->format('Y-m-d'),
                'subtotal'              => $subtotal,
                'discount'              => $discount,
                'status'                => $status,
                'payment_status'        => $paymentStatus,
                'shipping_cost'         => $shipping,
                'tax'                   => 0,
                'total'                 => $total,
                'amount_paid'           => $paid,
                'note'                  => null,
                'created_at'            => $stamp,
                'updated_at'            => $stamp,
            ],
            'items'    => $items,
            'payments' => $this->accounts ? $payments : [],
        ];
    }

    // ------------------------------------------------------------------ production

    /**
     * One production order with usages, outputs, tasks and (when finished) its cost row.
     * Children carry '_ref' => order_number.
     *
     * @return array{order: array, usages: array[], outputs: array[], tasks: array[], costs: array[]}
     */
    public function productionOrder(int $number, int $saleId, string $saleDate): array
    {
        $productId = $this->pick(array_keys($this->products));
        $product = $this->products[$productId];

        $planned = $this->int(2, 20) * 10;
        $status = $this->weighted(self::ORDER_STATUSES);
        $step = array_search($status, array_keys(self::ORDER_STATUSES), true);   // 0 Draft .. 4 Selesai, 5 canceled
        $finished = $status === 'Selesai';
        $running = $step >= 1 && $step <= 4;

        $start = $this->capped((new DateTimeImmutable($saleDate))->modify('+' . $this->int(1, 5) . ' days'));
        $estimated = $start->modify('+' . $this->int(10, 25) . ' days');
        $actual = null;

        if ($finished) {
            $actual = $estimated->modify($this->int(-2, 6) . ' days');
            $actual = max($start, min($actual, $this->today));
        }

        $stamp = $start->format('Y-m-d') . ' 08:00:00';
        $base = ['_ref' => $number, 'created_at' => $stamp, 'updated_at' => $stamp];

        // materials: the product's BOM when it has one, otherwise a few random ones
        $bom = $product['bom'] ?: array_map(
            fn ($m) => [$m['id'], round($this->int(50, 300) / 100, 2)],
            $this->pickMany($this->materials, $this->int(2, 3)),
        );
        $priceOf = array_column($this->materials, 'price', 'id');

        $usages = [];
        $materialCost = 0.0;

        if ($running || $finished) {
            foreach ($bom as [$materialId, $perPcs]) {
                $plan = round($planned * (float) $perPcs, 2);
                $used = $step >= 3 ? round($plan * $this->int(95, 110) / 100, 2) : 0.0;   // early stages: nothing recorded yet
                $cost = (int) ($priceOf[$materialId] ?? 25000);

                $usages[] = $base + ['material_id' => $materialId, 'planned_quantity' => $plan, 'actual_quantity' => $used, 'unit_cost' => $cost];
                $materialCost += $used * $cost;
            }
        }

        $tasks = [];
        $labor = 0;

        foreach (array_keys(self::TASK_TYPES) as $i => $type) {
            if (! $running && ! $finished) {
                break;
            }
            if ($step < $i + 1) {
                break;   // this stage has not started
            }

            $done = ($step > $i + 1) ? $planned : (int) round($planned * $this->int(30, 90) / 100);   // current stage: partly done
            $rate = self::TASK_TYPES[$type];

            $tasks[] = $base + [
                'employee_id'  => $this->pick($this->employees),
                'task_type'    => $type,
                'quantity'     => $done,
                'rate'         => $rate,
                'total_amount' => $done * $rate,
                'task_date'    => $this->capped($start->modify('+' . ($i * 4 + $this->int(1, 4)) . ' days'))->format('Y-m-d'),
                'payroll_id'   => null,
            ];
            $labor += $done * $rate;
        }

        $outputs = [];
        $costs = [];

        if ($finished) {
            $bad = (int) round($planned * $this->int(0, 6) / 100);
            $good = $planned - $bad;
            $variantIds = $product['variants'] ?: [$this->variants[0]['id'] ?? 1];
            $parts = array_slice($variantIds, 0, $this->int(1, min(2, count($variantIds))));

            foreach ($parts as $k => $variantId) {
                $last = $k === count($parts) - 1;
                $qty = $last ? $good : intdiv($good, count($parts));
                $good -= $last ? 0 : $qty;
                $badPart = $last ? $bad : intdiv($bad, count($parts));
                $bad -= $last ? 0 : $badPart;

                $outputs[] = $base + ['product_variant_id' => $variantId, 'quantity' => $qty, 'defective_quantity' => $badPart, 'produced_date' => $actual->format('Y-m-d')];
            }

            $material = (int) round($materialCost);
            $other = $this->int(0, 5) * 10000;
            $overhead = $this->int(0, 5) * 10000;
            $total = $material + $labor + $other + $overhead;
            $goodTotal = max(1, array_sum(array_column($outputs, 'quantity')));

            $costs[] = $base + [
                'material_cost' => $material, 'labor_cost' => $labor, 'other_cost' => $other, 'overhead_cost' => $overhead,
                'total_cost'    => $total, 'cost_per_unit' => (int) round($total / $goodTotal), 'finalized_at' => $actual->format('Y-m-d'),
            ];
        }

        return [
            'order' => $base + [
                'order_number'          => $number,
                'product_id'            => $productId,
                'sale_id'               => $saleId,
                'planned_quantity'      => $planned,
                'start_date'            => $start->format('Y-m-d'),
                'estimated_finish_date' => $estimated->format('Y-m-d'),
                'actual_finish_date'    => ($actual ?? ($this->actualFinishRequired ? $estimated : null))?->format('Y-m-d'),
                'status'                => $status,
                'note'                  => null,
            ],
            'usages'  => $usages,
            'outputs' => $outputs,
            'tasks'   => $tasks,
            'costs'   => $costs,
        ];
    }

    // ------------------------------------------------------------------ helpers

    /**
     * Decide the payment state and split the paid amount into payment rows.
     *
     * @param  array<string, int>  $weights  paid / partial / unpaid
     * @return array{0: string, 1: int, 2: array<int, array{0: int, 1: string}>}
     */
    private function payment(int $total, array $weights, string $fullType = 'full_paid'): array
    {
        $state = $this->weighted($weights);

        if ($state === 'partial' && $total < 3000) {
            $state = 'paid';
        }

        return match ($state) {
            'unpaid'  => ['unpaid', 0, []],
            'partial' => (function () use ($total) {
                $part = max(1000, min($total - 1000, $this->roundK($total * $this->int(30, 70) / 100)));

                return ['partial', $part, [[$part, 'dp']]];
            })(),
            default   => (function () use ($total, $fullType) {
                if ($total >= 4000 && $this->chance(30)) {   // down payment first, the rest later
                    $dp = max(1000, $this->roundK($total * $this->int(30, 50) / 100));

                    return ['paid', $total, [[$dp, 'dp'], [$total - $dp, 'payment']]];
                }

                return ['paid', $total, [[$total, $fullType]]];
            })(),
        };
    }

    private function daysAgo(int $days): DateTimeImmutable
    {
        return $this->today->modify("-{$days} days");
    }

    /** No row is dated in the future. */
    private function capped(DateTimeImmutable $date): DateTimeImmutable
    {
        return $date > $this->today ? $this->today : $date;
    }

    private function roundK(float|int $value, int $step = 1000): int
    {
        return (int) (round($value / $step) * $step);
    }

    private function int(int $min, int $max): int
    {
        return mt_rand($min, $max);
    }

    private function chance(int $percent): bool
    {
        return mt_rand(1, 100) <= $percent;
    }

    private function pick(array $list): mixed
    {
        return $list[array_rand($list)];
    }

    /** @return array<int, mixed> up to $count distinct items */
    private function pickMany(array $list, int $count): array
    {
        $count = min($count, count($list));
        $keys = (array) array_rand($list, $count);
        shuffle($keys);

        return array_map(fn ($k) => $list[$k], $keys);
    }

    /** @param array<string, int> $weights */
    private function weighted(array $weights): string
    {
        $roll = mt_rand(1, array_sum($weights));

        foreach ($weights as $key => $weight) {
            if (($roll -= $weight) <= 0) {
                return (string) $key;
            }
        }

        return (string) array_key_first($weights);
    }
}