<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = ['new' => 'جديد', 'confirmed' => 'مؤكد', 'cancelled' => 'ملغي'];

    protected $fillable = ['product_id', 'product_name', 'price', 'status', 'quantity'];
}
