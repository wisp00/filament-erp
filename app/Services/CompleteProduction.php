<?php

namespace App\Services;

use App\Models\Material;
use App\Models\MaterialStockMovement;
use App\Models\ProductionCost;
use App\Models\ProductionOrder;
use App\Models\ProductStockMovement;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CompleteProduction
{
    // Change these if your CHECK constraints on the movement tables expect other values.
    private const MOVE_IN = 'in';
    private const MOVE_OUT = 'out';
    private const REFERENCE = 'production_order';

    public function handle(ProductionOrder $order): ProductionCost
    {
        return DB::transaction(function () use ($order) {
            $order = ProductionOrder::query()
                ->with(['materialUsages', 'outputs', 'tasks'])
                ->lockForUpdate()
                ->findOrFail($order->id);

            if (in_array($order->status, ['completed', 'canceled'], true)) {
                throw new RuntimeException('Produksi ini sudah selesai atau dibatalkan.');
            }

            $goodQty = (int) $order->outputs->sum('quantity');

            if ($goodQty <= 0) {
                throw new RuntimeException('Isi hasil produksi (qty bagus) dulu.');
            }

            $today = now()->toDateString();
            $note = "Produksi #{$order->order_number}";

            // 1. Materials go out of stock
            $materialCost = 0.0;

            foreach ($order->materialUsages as $usage) {
                $qty = (float) $usage->actual_quantity;

                if ($qty <= 0) {
                    continue;
                }

                $material = Material::lockForUpdate()->findOrFail($usage->material_id);

                if ((float) $material->stock_on_hand < $qty) {
                    throw new RuntimeException(
                        "Stok {$material->name} tidak cukup (sisa {$material->stock_on_hand} {$material->uom}, butuh {$qty})."
                    );
                }

                $material->decrement('stock_on_hand', $qty);

                MaterialStockMovement::create([
                    'material_id'    => $material->id,
                    'movement_type'  => self::MOVE_OUT,
                    'quantity'       => $qty,
                    'unit_cost'      => $usage->unit_cost,
                    'reference_type' => self::REFERENCE,
                    'reference_id'   => $order->id,
                    'moved_at'       => $today,
                    'note'           => $note,
                ]);

                $materialCost += $qty * (float) $usage->unit_cost;
            }

            // 2. Cost: total must equal the sum of its parts (DB check constraint)
            $materialCost = round($materialCost, 2);
            $laborCost = round((float) $order->tasks->sum('total_amount'), 2);
            $totalCost = round($materialCost + $laborCost, 2);
            $costPerUnit = round($totalCost / $goodQty, 2);

            $cost = ProductionCost::create([
                'production_order_id' => $order->id,
                'material_cost'       => $materialCost,
                'labor_cost'          => $laborCost,
                'other_cost'          => 0,
                'overhead_cost'       => 0,
                'total_cost'          => $totalCost,
                'cost_per_unit'       => $costPerUnit,
                'finalized_at'        => $today,
            ]);

            // 3. Good pieces enter stock, moving-average cost updated
            foreach ($order->outputs as $output) {
                $qty = (int) $output->quantity;

                if ($qty <= 0) {
                    continue;
                }

                $variant = ProductVariant::lockForUpdate()->findOrFail($output->product_variant_id);

                $newStock = $variant->current_stock + $qty;
                $newAvg = round(
                    (($variant->current_stock * (float) $variant->avg_cost) + ($qty * $costPerUnit)) / $newStock,
                    2
                );

                $variant->update([
                    'current_stock' => $newStock,
                    'avg_cost'      => $newAvg,
                ]);

                ProductStockMovement::create([
                    'product_variant_id' => $variant->id,
                    'movement_type'      => self::MOVE_IN,
                    'quantity'           => $qty,
                    'unit_cost'          => $costPerUnit,
                    'reference_type'     => self::REFERENCE,
                    'reference_id'       => $order->id,
                    'moved_at'           => $output->produced_date ?? $today,
                    'note'               => $note,
                ]);
            }

            $order->update([
                'status'             => 'completed',
                'actual_finish_date' => $order->actual_finish_date ?? $today,
            ]);

            return $cost;
        });
    }
}