<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    public const CATEGORIES = ['ads' => 'إعلانات', 'shipping' => 'شحن', 'rent' => 'إيجار', 'salary' => 'مرتبات', 'other' => 'أخرى'];

    protected $fillable = ['title', 'category', 'amount', 'spent_on'];

    protected $casts = ['amount' => 'float', 'spent_on' => 'date'];

    // Inclusive date range that also works when the date is stored with a time part.
    public function scopeBetweenDates($q, $from, $to)
    {
        return $q->whereDate('spent_on', '>=', $from->toDateString())->whereDate('spent_on', '<=', $to->toDateString());
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}
