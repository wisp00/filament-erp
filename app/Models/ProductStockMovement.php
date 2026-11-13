<?php

namespace App\Models;

use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ProductStockMovement extends Model
{
        protected $fillable = [
        'product_variant_id',
        'movement_type',
        'quantity',
        'unit_cost',
        'reference_type',
        'reference_id',
        'moved_at',
        'note',
    ];

    protected function casts() : array{
        return [
        'quantity'=>'integer',
        'unit_cost'=>'decimal:2',
        'reference_id'=> 'integer',
        'move_at'=> 'datetime',
        ];
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
    
}
