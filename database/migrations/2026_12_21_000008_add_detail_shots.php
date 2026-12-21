<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// بيضيف لقطات قريبة (من نفس صورة المنتج) للجاليري
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('products')->get() as $p) {
            $base = pathinfo((string) $p->image, PATHINFO_FILENAME);
            foreach (['top', 'bottom'] as $part) {
                $file = "{$base}-{$part}.jpg";
                // نضيف الصورة بس لو موجودة ومش متضافة قبل كده
                if (is_file(public_path("images/$file")) && ! DB::table('product_images')->where(['product_id' => $p->id, 'path' => $file])->exists()) {
                    DB::table('product_images')->insert(['product_id' => $p->id, 'path' => $file, 'created_at' => now(), 'updated_at' => now()]);
                }
            }
        }
    }

    // التراجع: نمسح اللقطات دي بس
    public function down(): void
    {
        DB::table('product_images')->where('path', 'like', '%-top.jpg')->orWhere('path', 'like', '%-bottom.jpg')->delete();
    }
};
