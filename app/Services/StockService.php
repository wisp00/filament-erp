<?php

namespace App\Services;

use App\Models\Material;
use App\Models\MaterialStockMovement;
use App\Models\ProductStockMovement;
use App\Models\ProductVariant;
use RuntimeException;

/**
 * Call these inside DB::transaction(): the row locks only last
 * for the duration of a transaction.
 */
class StockService
{
    // Change if your CHECK constraints expect other values.
    public const IN = 'in';
    public const OUT = 'out';

    public function materialIn(int $materialId, float $qty, float $unitCost, string $refType, int $refId, string $note, ?string $date = null): void
    {
        $material = Material::lockForUpdate()->findOrFail($materialId);
        $material->increment('stock_on_hand', $qty);

        MaterialStockMovement::create([
            'material_id'    => $material->id,
            'movement_type'  => self::IN,
            'quantity'       => $qty,
            'unit_cost'      => $unitCost,
            'reference_type' => $refType,
            'reference_id'   => $refId,
            'moved_at'       => $date ?? now()->toDateString(),
            'note'           => $note,
        ]);
    }

    public function materialOut(int $materialId, float $qty, float $unitCost, string $refType, int $refId, string $note, ?string $date = null): void
    {
        $material = Material::lockForUpdate()->findOrFail($materialId);

        if ((float) $material->stock_on_hand < $qty) {
            throw new RuntimeException(
                "Stok {$material->name} tidak cukup (sisa {$material->stock_on_hand} {$material->uom}, butuh {$qty})."
            );
        }

        $material->decrement('stock_on_hand', $qty);

        MaterialStockMovement::create([
            'material_id'    => $material->id,
            'movement_type'  => self::OUT,
            'quantity'       => $qty,
            'unit_cost'      => $unitCost,
            'reference_type' => $refType,
            'reference_id'   => $refId,
            'moved_at'       => $date ?? now()->toDateString(),
            'note'           => $note,
        ]);
    }

    public function productIn(int $variantId, int $qty, float $unitCost, string $refType, int $refId, string $note, ?string $date = null): void
    {
        $variant = ProductVariant::lockForUpdate()->findOrFail($variantId);

        $newStock = $variant->current_stock + $qty;
        $newAvg = round(
            (($variant->current_stock * (float) $variant->avg_cost) + ($qty * $unitCost)) / $newStock,
            2
        );

        $variant->update([
            'current_stock' => $newStock,
            'avg_cost'      => $newAvg,
        ]);

        ProductStockMovement::create([
            'product_variant_id' => $variant->id,
            'movement_type'      => self::IN,
            'quantity'           => $qty,
            'unit_cost'          => $unitCost,
            'reference_type'     => $refType,
            'reference_id'       => $refId,
            'moved_at'           => $date ?? now()->toDateString(),
            'note'               => $note,
        ]);
    }

    //sale stock out gondek
    public function productOut(int $variantId, int $qty, string $refType, int $refId, string $note, ?string $date = null): void
    {
        $variant = ProductVariant::lockForUpdate()->findOrFail($variantId);

        if ($variant->current_stock < $qty) {
            throw new RuntimeException(
                "Stok {$variant->sku} tidak cukup (sisa {$variant->current_stock}, butuh {$qty})."
            );
        }

        $variant->decrement('current_stock', $qty);

        ProductStockMovement::create([
            'product_variant_id' => $variant->id,
            'movement_type'      => self::OUT,
            'quantity'           => $qty,
            'unit_cost'          => $variant->avg_cost, // cost of goods sold at this moment
            'reference_type'     => $refType,
            'reference_id'       => $refId,
            'moved_at'           => $date ?? now()->toDateString(),
            'note'               => $note,
        ]);
    }
}