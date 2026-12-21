<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $sets = ['إسدال كريب رويال سعودي' => ['p9.jpg', 'p10.jpg', 'p8.jpg'], 'إسدال ملحفة' => ['p2.jpg', 'p3.jpg', 'p1.jpg'], 'إسدال فسكوز طرحة' => ['p11.jpg', 'p12.jpg', 'p6.jpg']];
        foreach ($sets as $name => $files) {
            $p = DB::table('products')->where('name_ar', $name)->where('image', 'logo-beige.png')->first();
            if (! $p) {
                continue;
            }
            DB::table('products')->where('id', $p->id)->update(['image' => array_shift($files)]);
            foreach ($files as $file) {
                DB::table('product_images')->insert(['product_id' => $p->id, 'path' => $file, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }
};
