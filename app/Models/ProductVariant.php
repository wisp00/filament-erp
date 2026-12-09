<?php

namespace App\Models;

use App\Models\Product;
use App\Models\ProductionOutput;
use App\Models\SaleItem;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ProductVariant extends Model
{
    protected $fillable =[
        'product_id',
        'sku',
        'size',
        'color',
        'price',
        'current_stock',
        'avg_cost',
        'is_active',
    ];

    protected function casts(): array{
        return[
        'price' => 'decimal:2',
        'current_stock' => 'integer',
        'avg_cost' => 'decimal:2',
        'is_active' => 'boolean',
        ];
    }
    protected function effectivePrice(): Attribute
    {
        return Attribute::get(fn () => $this->price ?? $this->product?->base_price);
    }
    public function product(): BelongsTo
    {
        return $this ->BelongsTo(Product::class);
    }

    public function saleItems(): HasMany
    {
        return $this ->HasMany(SaleItem::class);
    }

    public function productionOutputs(): HasMany
    {
        return $this->HasMany(ProductionOutput::class);
    }

    
    // public static function generateCode(string $name, ?string $size = null): string
    // {
    //     $base = Str::limit(Str::slug($name) ?: 'product', 40, '');
    //     $size = Str::limit(Str::slug((string) $size), 30, '' );

    //     $prefix = $size !== '' ? "{$base}-{$size}" : $base;

    //     $max = static::where('sku', 'like', $prefix . '-%')
    //         ->pluck('sku')
    //         ->map(fn (string $code) => preg_match('/^' . preg_quote($prefix, '/') . '-(\d+)$/', $sku    , $m) ? (int) $m[1] : 0)
    //         ->max() ?? 0;

    //     return $prefix;
    // }
}


