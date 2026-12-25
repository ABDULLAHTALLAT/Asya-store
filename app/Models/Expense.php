<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    public const CATEGORIES = ['ads' => 'إعلانات', 'shipping' => 'شحن', 'rent' => 'إيجار', 'salary' => 'مرتبات', 'other' => 'أخرى'];

    protected $fillable = ['title', 'category', 'amount', 'spent_on'];

    protected $casts = ['amount' => 'float', 'spent_on' => 'date'];

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}
