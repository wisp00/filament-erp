<?php

namespace App\Models;

use App\Models\Material;
use App\Models\ProductionMaterialUsage;
use App\Models\ProductMaterial;
use App\Models\PurchaseItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Material extends Model
{
    protected $fillable = [
        'name',
        'code',
        'category',
        'material_type',
        'variety',
        'color',
        'gsm',
        'uom',
        'min_stock',
        'stock_on_hand',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'gsm' => 'integer',
            'min_stock' => 'decimal:2',
            'stock_on_hand' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    
    protected static function booted(): void
    {
        // Last line of defence: fill or regenerate the code if it is blank or already taken
        static::creating(function (Material $material) {
            if (blank($material->code) || static::where('code', $material->code)->exists()) {
                $material->code = static::generateCode($material->name);
            }
        });
    }

    public static function generateCode(string $name): string
    {
        $base = Str::limit(Str::slug($name) ?: 'material', 40, '');

        $max = static::where('code', 'like', $base . '-%')
            ->pluck('code')
            ->map(fn (string $code) => preg_match('/^' . preg_quote($base, '/') . '-(\d+)$/', $code, $m) ? (int) $m[1] : 0)
            ->max() ?? 0;

        return $base . '-' . ($max + 1);
    }


    public function productMaterials(): HasMany
    {
        return $this->hasMany(ProductMaterial::class);
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function productionMaterialUsages(): HasMany
    {
        return $this->hasMany(ProductionMaterialUsage::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(MaterialStockMovement::class);
    }

    public function recentMovements(): HasMany
    {
        return $this->stockMovements()
            ->latest('moved_at')
            ->latest('id')
            ->limit(20);
    }
}