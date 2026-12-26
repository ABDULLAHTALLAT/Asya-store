<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $casts = ['approved' => 'boolean'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    protected $fillable = ['product_id', 'name', 'stars', 'comment', 'approved'];
}
