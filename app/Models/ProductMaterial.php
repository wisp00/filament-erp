<?php

namespace App\Models;

use App\Models\Material;
use App\Models\ProductionOrder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductMaterial extends Model
{
    protected $fillable =
    [
        'production_order_id',
        'material_id',
        'planned_quantity', //needed change or remove
        'actual_quantity',
        'unit_cost',
    ];

    protected function casts(): array{
        return[
        'unit_cost'=> 'decimal:2',
        'quantity_per_unit' => 'decimal:2',
        ];
    }

    public function productionOrders(): BelongsTo
    {
        return $this->belongsTo(ProductionOrder::class);
    }

    public function materials(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}
