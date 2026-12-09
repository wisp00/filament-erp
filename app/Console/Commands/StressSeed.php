<?php

namespace App\Console\Commands;

use App\Support\StressData;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Fills the database with lots of fake-but-consistent rows to see how the app behaves with real volume.
 * Uses plain inserts (no model events), so it is fast but creates NO journal entries and does not touch stock.
 *
 *   php artisan stress:seed --sales=20000 --purchases=5000 --orders=3000
 */
class StressSeed extends Command
{
    protected $signature = 'stress:seed
        {--sales=10000 : number of sales (with items and payments)}
        {--purchases=3000 : number of purchases (with items and payments)}
        {--orders=1500 : number of production orders (with usages, outputs, tasks, costs)}
        {--customers=300 : make sure at least this many customers exist}
        {--vendors=40 : make sure at least this many vendors exist}
        {--months=12 : spread the dates over this many months back from today}
        {--seed= : random seed, same seed = same data}
        {--force : do not ask for confirmation}';

    protected $description = 'Generate load-test data (no Faker). Use a COPY of your database, never the real one.';

    private const CHUNK = 500;

    public function handle(): int
    {
        if (app()->isProduction()) {
            $this->components->error('Refusing to run in the production environment.');

            return self::FAILURE;
        }

        $database = DB::connection()->getDatabaseName();

        if (! $this->option('force') && ! $this->confirm("This will ADD thousands of rows to database [{$database}]. Is it a test copy?")) {
            return self::FAILURE;
        }

        $started = microtime(true);
        $seed = $this->option('seed') !== null ? (int) $this->option('seed') : random_int(1, 999999);
        $this->components->info("Database: {$database}   seed: {$seed}");

        $now = now()->format('Y-m-d H:i:s');

        // --- masters: top up customers / vendors, read everything else that already exists
        $gen = new StressData($seed);
        $this->topUp('customers', (int) $this->option('customers'), fn (int $n) => $gen->customerRows($n));
        $this->topUp('vendors', (int) $this->option('vendors'), fn (int $n) => $gen->vendorRows($n));

        $variants = DB::table('product_variants')
            ->join('products', 'products.id', '=', 'product_variants.product_id')
            ->get(['product_variants.id', 'product_variants.product_id', 'product_variants.price', 'products.base_price'])
            ->map(fn ($v) => ['id' => (int) $v->id, 'product_id' => (int) $v->product_id, 'price' => max(1000, (int) round((float) ($v->price ?? $v->base_price)))])
            ->all();

        $purchasePrices = DB::table('purchase_items')->selectRaw('material_id, AVG(unit_price) as price')->groupBy('material_id')->pluck('price', 'material_id');
        $materials = DB::table('materials')->pluck('id')
            ->map(fn ($id) => ['id' => (int) $id, 'price' => (int) round((float) ($purchasePrices[$id] ?? (10000 + ($id * 7919) % 90000)), -2) ?: 10000])
            ->all();

        $bom = DB::table('product_materials')->get(['product_id', 'material_id', 'quantity_per_unit'])->groupBy('product_id');
        $products = [];

        foreach (collect($variants)->groupBy('product_id') as $productId => $group) {
            $products[(int) $productId] = [
                'variants' => $group->pluck('id')->all(),
                'bom'      => ($bom[$productId] ?? collect())->map(fn ($r) => [(int) $r->material_id, (float) $r->quantity_per_unit])->all(),
            ];
        }

        $customers = DB::table('customers')->pluck('id')->all();
        $vendors = DB::table('vendors')->pluck('id')->all();
        $employees = DB::table('employees')->pluck('id')->all();
        $accounts = DB::table('payment_accounts')->pluck('id')->all();

        $actualRequired = collect(Schema::getColumns('production_orders'))->firstWhere('name', 'actual_finish_date')['nullable'] === false;

        $gen = new StressData(
            seed: $seed,
            variants: $variants,
            materials: $materials,
            products: $products,
            customers: $customers,
            vendors: $vendors,
            employees: $employees,
            accounts: $accounts,
            months: max(1, (int) $this->option('months')),
            actualFinishRequired: $actualRequired,
        );

        // --- sales
        $sales = (int) $this->option('sales');

        if ($sales > 0) {
            if (! $variants || ! $customers || ! $employees) {
                $this->components->warn('Sales skipped: you need at least one product variant, customer and employee.');
            } else {
                if (! $accounts) {
                    $this->components->warn('No payment accounts found: sales are created without payment rows.');
                }

                $this->generate('Sales', $sales, 'sales', 'sku', 'STR-', fn (int $n) => $gen->sale($n), [
                    'items'    => ['sale_items', 'sale_id'],
                    'payments' => ['sale_payments', 'sale_id'],
                ], parent: 'sale');
            }
        }

        // --- purchases
        $purchases = (int) $this->option('purchases');

        if ($purchases > 0) {
            if (! $materials || ! $vendors) {
                $this->components->warn('Purchases skipped: you need at least one material and vendor.');
            } else {
                $this->generate('Purchases', $purchases, 'purchases', 'purchase_number', 'STR-PO-', fn (int $n) => $gen->purchase($n), [
                    'items'    => ['purchase_items', 'purchase_id'],
                    'payments' => ['purchase_payments', 'purchase_id'],
                ], parent: 'purchase');
            }
        }

        // --- production orders: attached to the most recent real (not draft / canceled) sales
        $orders = (int) $this->option('orders');

        if ($orders > 0) {
            $pool = DB::table('sales')->whereNotIn('status', ['draft', 'canceled'])->orderByDesc('id')->limit($orders)->get(['id', 'order_date'])->all();

            if (! $pool || ! $products || ! $employees) {
                $this->components->warn('Production orders skipped: you need sales, products with variants, and employees.');
            } else {
                $children = [
                    'usages'  => ['production_material_usages', 'production_order_id', ['production_order_id', 'material_id']],
                    'outputs' => ['production_outputs', 'production_order_id', ['production_order_id', 'product_variant_id']],
                    'tasks'   => ['production_tasks', 'production_order_id', []],
                    'costs'   => ['production_costs', 'production_order_id', []],
                ];

                foreach ($children as $key => [$table, , $columns]) {
                    foreach ($columns as $column) {
                        if ($this->hasSingleColumnUnique($table, $column)) {
                            $this->components->warn("{$table} has a UNIQUE index on {$column} alone, so only one row per {$column} is possible. Skipping {$key}. Make that index composite (production_order_id + material / variant) to allow several.");
                            unset($children[$key]);

                            break;
                        }
                    }
                }

                $next = (int) DB::table('production_orders')->max('order_number') + 1;
                $pool = array_slice($pool, 0, $orders);
                $cursor = 0;

                $this->generate('Production orders', count($pool), 'production_orders', 'order_number', '', function (int $n) use ($gen, $pool, $next, &$cursor) {
                    $sale = $pool[$cursor++];

                    return $gen->productionOrder($next + $n - 1, (int) $sale->id, substr((string) $sale->order_date, 0, 10));
                }, array_map(fn ($c) => [$c[0], $c[1]], $children), parent: 'order', numeric: true);
            }
        }

        $this->newLine();
        $this->components->info(sprintf('Done in %.1f s. No journal entries were created and stock was not touched.', microtime(true) - $started));

        return self::SUCCESS;
    }

    /**
     * Insert $total parents in chunks, then their children with the parent id filled in.
     *
     * @param  callable(int): array  $make      builds one document: [parent key => row, child key => rows[]]
     * @param  array<string, array{0: string, 1: string}>  $children  child key => [table, foreign key column]
     */
    private function generate(string $label, int $total, string $table, string $refColumn, string $prefix, callable $make, array $children, string $parent, bool $numeric = false): void
    {
        $start = $this->nextNumber($table, $refColumn, $prefix);
        $bar = $this->output->createProgressBar($total);
        $bar->setFormat("  {$label}: %current%/%max% [%bar%] %percent:3s%%  %elapsed:6s%");

        for ($done = 0; $done < $total; $done += self::CHUNK) {
            $docs = [];

            for ($i = $done; $i < min($total, $done + self::CHUNK); $i++) {
                $docs[] = $make($start + $i);
            }

            DB::transaction(function () use ($docs, $table, $refColumn, $children, $parent, $numeric) {
                $parents = array_map(fn ($d) => $this->strip($d[$parent]), $docs);
                DB::table($table)->insert($parents);

                $ids = DB::table($table)->whereIn($refColumn, array_column($parents, $refColumn))->pluck('id', $refColumn);

                foreach ($children as $key => [$childTable, $foreignKey]) {
                    $rows = [];

                    foreach ($docs as $doc) {
                        foreach ($doc[$key] ?? [] as $row) {
                            $ref = $row['_ref'];
                            unset($row['_ref']);
                            $rows[] = [$foreignKey => $ids[$numeric ? (int) $ref : $ref]] + $row;
                        }
                    }

                    foreach (array_chunk($rows, self::CHUNK) as $part) {
                        DB::table($childTable)->insert($part);
                    }
                }
            });

            $bar->advance(min(self::CHUNK, $total - $done));
        }

        $bar->finish();
        $this->newLine();
    }

    /** Remove the helper key used to link children to their parent. */
    private function strip(array $row): array
    {
        unset($row['_ref']);

        return $row;
    }

    /** Next free number for sku / purchase_number / order_number so the command can be run again. */
    private function nextNumber(string $table, string $column, string $prefix): int
    {
        if ($prefix === '') {
            return 1;   // production orders: StressSeed passes explicit numbers
        }

        $last = DB::table($table)->where($column, 'like', $prefix . '%')->orderByDesc($column)->value($column);

        return $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;
    }

    private function topUp(string $table, int $wanted, callable $make): void
    {
        $missing = $wanted - DB::table($table)->count();

        if ($missing > 0) {
            foreach (array_chunk($make($missing), self::CHUNK) as $part) {
                DB::table($table)->insert($part);
            }

            $this->components->info("Added {$missing} {$table}.");
        }
    }

    private function hasSingleColumnUnique(string $table, string $column): bool
    {
        return collect(Schema::getIndexes($table))->contains(fn ($index) => ($index['unique'] ?? false) && ! ($index['primary'] ?? false) && $index['columns'] === [$column]);
    }
}