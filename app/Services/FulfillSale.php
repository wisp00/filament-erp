<?php

namespace App\Services;

use App\Models\ProductStockMovement;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class FulfillSale
{
    public function __construct(private StockService $stock, private JournalService $journal) {}

    public function handle(Sale $sale): void
    {
        DB::transaction(function () use ($sale) {
            $sale = Sale::with('items')->lockForUpdate()->findOrFail($sale->id);

            if (in_array($sale->status, ['shipped', 'completed', 'canceled'], true)) {
                throw new RuntimeException('Pesanan ini sudah dikirim, selesai, atau dibatalkan.');
            }

            if ($sale->items->isEmpty()) {
                throw new RuntimeException('Penjualan belum punya item.');
            }

            foreach ($sale->items as $item) {
                $this->stock->productOut(
                    $item->product_variant_id,
                    (int) $item->quantity,
                    'sale',
                    $sale->id,
                    "Penjualan {$sale->sku}",
                    now()->toDateString(),
                );
            }

            $sale->update(['status' => 'shipped']);

            // Cost of goods sold = quantity x average cost recorded on each stock-out movement
            $cogs = round((float) ProductStockMovement::query()
                ->where('reference_type', 'sale')
                ->where('reference_id', $sale->id)
                ->where('movement_type', StockService::OUT)
                ->selectRaw('SUM(quantity * unit_cost) as cost')
                ->value('cost'), 2);

            $j = $this->journal;

            $j->post(
                now()->toDateString(),
                "Penjualan {$sale->sku}",
                [
                    ['account_id' => $j->account('accounts_receivable'), 'debit'  => $sale->total],
                    ['account_id' => $j->account('sales_discount'),      'debit'  => $sale->discount],
                    ['account_id' => $j->account('sales_revenue'),       'credit' => $sale->subtotal],
                    ['account_id' => $j->account('shipping_income'),     'credit' => $sale->shipping_fee],
                    ['account_id' => $j->account('cogs'),                'debit'  => $cogs],
                    ['account_id' => $j->account('inventory_goods'),     'credit' => $cogs],
                ],
                'sale',
                $sale->id,
            );
        });
    }
}