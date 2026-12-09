<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseItem extends Model
{
    protected $fillable = [
        'purchase_id',
        'material_id',
        'quantity',
        'unit_price',
        'line_total',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public static function latestPriceFor(int|string|null $materialId): float
    {
        if (! $materialId) {
            return 0;
        }

        return (float) static::query()
            ->where('material_id', $materialId)
            ->whereHas('purchase', fn ($query) => $query->where('status', 'received'))
            ->latest('id')
            ->value('unit_price');
    }
}
