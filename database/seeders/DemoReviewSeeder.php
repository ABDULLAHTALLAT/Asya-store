<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

// Sample reviews for checking the design on a local copy only.
class DemoReviewSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        foreach (Product::all() as $product) {
            $product->reviews()->create(['name' => 'تقييم تجريبي', 'stars' => 5, 'comment' => 'نص تجريبي لمعاينة التصميم.', 'approved' => true]);
        }
    }
}
