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

        // تقييمات للمعاينة فقط، ومكتوب عليها "تجريبي" عشان متتحسبش آراء عملاء
        $samples = [[5, 'الخامة ناعمة والمقاس مظبوط.'], [4, 'اللون حلو جدا، والتوصيل اتأخر يوم.'], [5, 'مريح في الصلاة والطرحة ساترة.']];

        foreach (Product::all() as $product) {
            foreach ($samples as $i => [$stars, $comment]) {
                // firstOrCreate بتمنع التكرار لو الأمر اتشغل تاني
                $product->reviews()->firstOrCreate(
                    ['name' => 'تقييم تجريبي '.($i + 1)],
                    ['stars' => $stars, 'comment' => $comment, 'approved' => true]
                );
            }
        }
    }
}
