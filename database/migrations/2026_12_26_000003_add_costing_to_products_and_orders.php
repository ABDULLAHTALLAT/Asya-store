<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('labor_cost', 10, 2)->default(0); // tailoring / workmanship per piece
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('cost', 12, 2)->default(0); // cost of goods, frozen when the order is confirmed
            $table->boolean('stock_applied')->default(false); // product stock already deducted?
        });
    }

    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn(['cost', 'stock_applied']));
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn('labor_cost'));
    }
};
