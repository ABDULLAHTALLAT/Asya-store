<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Raw materials and accessories: fabric (by the metre), zippers, lace, packaging...
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('type', 20)->default('fabric'); // fabric | accessory | packaging | other
            $table->string('unit', 20)->default('متر'); // متر | قطعة | كيلو | رول
            $table->decimal('stock', 12, 2)->default(0); // quantity on hand
            $table->decimal('cost', 12, 2)->default(0); // cost of ONE unit (weighted average)
            $table->decimal('min_stock', 12, 2)->default(0); // alert when stock <= this
            $table->string('supplier', 120)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Recipe: how much of each material one piece of a product uses.
        Schema::create('material_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->decimal('qty', 10, 3); // per piece
            $table->unique(['product_id', 'material_id']);
        });

        // Every change of stock is logged so numbers can always be explained.
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kind', 20); // purchase | production | adjust
            $table->decimal('qty', 12, 3); // + added, - used
            $table->decimal('amount', 12, 2)->default(0); // money paid (purchases)
            $table->string('note', 190)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('material_product');
        Schema::dropIfExists('materials');
    }
};
