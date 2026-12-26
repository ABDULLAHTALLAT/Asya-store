<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    public const STATUSES = ['new' => 'جديد', 'confirmed' => 'مؤكد', 'cancelled' => 'ملغي'];

    protected $fillable = ['product_id', 'product_name', 'price', 'status', 'quantity', 'cost', 'stock_applied'];

    protected $casts = ['price' => 'float', 'cost' => 'float', 'stock_applied' => 'boolean'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Profit of a confirmed order (price minus the cost frozen at confirmation).
    public function profit(): float
    {
        return $this->status === 'confirmed' ? round($this->price - $this->cost, 2) : 0.0;
    }

    // Move to a new status. Confirming freezes the cost and takes pieces out of stock;
    // un-confirming puts them back, so the numbers never drift.
    public function changeStatus(string $status): void
    {
        $product = $this->product;

        if ($status === 'confirmed' && ! $this->stock_applied) {
            $this->cost = $product ? round($product->unitCost() * $this->quantity, 2) : 0;
            if ($product && $product->stock !== null) {
                $product->update(['stock' => max(0, $product->stock - $this->quantity)]);
            }
            $this->stock_applied = true;
        } elseif ($status !== 'confirmed' && $this->stock_applied) {
            if ($product && $product->stock !== null) {
                $product->update(['stock' => $product->stock + $this->quantity]);
            }
            $this->stock_applied = false;
            $this->cost = 0;
        }

        $this->status = $status;
        $this->save();
    }
}
