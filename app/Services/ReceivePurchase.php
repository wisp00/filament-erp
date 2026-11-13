<?php

namespace App\Services;

use App\Models\Purchase;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ReceivePurchase
{
    public function __construct(private StockService $stock) {}

    public function handle(Purchase $purchase): void
    {
        DB::transaction(function () use ($purchase) {
            $purchase = Purchase::with('items')->lockForUpdate()->findOrFail($purchase->id);

            if (in_array($purchase->status, ['received', 'canceled'], true)) {
                throw new RuntimeException('Pembelian ini sudah diterima atau dibatalkan.');
            }

            if ($purchase->items->isEmpty()) {
                throw new RuntimeException('Pembelian belum punya item.');
            }

            foreach ($purchase->items as $item) {
                $this->stock->materialIn(
                    $item->material_id,
                    (float) $item->quantity,
                    (float) $item->unit_price,
                    'purchase',
                    $purchase->id,
                    "Pembelian {$purchase->purchase_number}",
                    now()->toDateString(),
                );
            }

            $purchase->update(['status' => 'received']);

            $journal = app(\App\Services\JournalService::class);
            $journal->post(
                now()->toDateString(),
                "Penerimaan pembelian {$purchase->purchase_number}",
                [
                    ['account_id' => $journal->account('inventory_material'),  'debit'  => $purchase->subtotal],
                    ['account_id' => $journal->account('freight_in'),          'debit'  => $purchase->shipping_cost],
                    ['account_id' => $journal->account('vat_input'),           'debit'  => $purchase->tax ?? 0],
                    ['account_id' => $journal->account('purchase_discount'),   'credit' => $purchase->discount],
                    ['account_id' => $journal->account('accounts_payable'),    'credit' => $purchase->total],
                ],
                'purchase',
                $purchase->id,
            );
        });
    }
}