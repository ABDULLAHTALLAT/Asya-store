<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    public const KINDS = ['purchase' => 'شراء', 'production' => 'إنتاج', 'adjust' => 'تسوية'];

    public $timestamps = false;

    protected $fillable = ['material_id', 'product_id', 'kind', 'qty', 'amount', 'note'];

    protected $casts = ['qty' => 'float', 'amount' => 'float', 'created_at' => 'datetime'];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
