<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([['إسدال كريب رويال سعودي', 700], ['إسدال ملحفة', 680], ['إسدال فسكوز طرحة', 680]] as [$name, $price]) {
            DB::table('products')->updateOrInsert(['name_ar' => $name], [
                'price' => $price, 'image' => 'logo-beige.png', 'is_best_seller' => true,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Keep the products: they may have been edited.
    }
};
