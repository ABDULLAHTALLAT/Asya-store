<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

// A raw material or accessory with its stock and unit cost.
class Material extends Model
{
    public const TYPES = ['fabric' => 'خامة قماش', 'accessory' => 'إكسسوار', 'packaging' => 'تغليف', 'other' => 'أخرى'];

    public const UNITS = ['متر', 'قطعة', 'كيلو', 'رول', 'علبة', 'سم'];

    protected $fillable = ['name', 'type', 'unit', 'stock', 'cost', 'min_stock', 'supplier', 'notes'];

    protected $casts = ['stock' => 'float', 'cost' => 'float', 'min_stock' => 'float'];

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->withPivot('qty');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class)->latest('id');
    }

    // Money tied up in this material right now.
    public function value(): float
    {
        return round($this->stock * $this->cost, 2);
    }

    // Stock is at or under the alert level.
    public function isLow(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    // Add a purchase: stock goes up and the unit cost becomes the weighted average of old and new.
    public function purchase(float $qty, float $totalPrice, ?string $note = null): void
    {
        $newStock = $this->stock + $qty;
        $this->cost = $newStock > 0 ? round(($this->stock * $this->cost + $totalPrice) / $newStock, 2) : $this->cost;
        $this->stock = $newStock;
        $this->save();

        StockMovement::create(['material_id' => $this->id, 'kind' => 'purchase', 'qty' => $qty, 'amount' => $totalPrice, 'note' => $note]);
    }
}
