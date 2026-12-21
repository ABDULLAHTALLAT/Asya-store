<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $t) {
            $t->string('sku', 40)->nullable();
            $t->string('category', 60)->nullable();
            $t->string('color', 7)->nullable();
        });
        Schema::table('orders', function (Blueprint $t) {
            $t->string('customer', 120)->nullable();
            $t->string('gov', 60)->nullable();
        });
        // Store customers only; they can never log in (admins stay in `users`).
        Schema::create('customers', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->string('email', 120);
            $t->string('phone', 20);
            $t->string('gov', 60);
            $t->string('role', 30);
            $t->string('status', 20);
            $t->timestamps();
        });
        DB::table('orders')->where('status', 'confirmed')->update(['status' => 'delivered']);
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn(['sku', 'category', 'color']));
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn(['customer', 'gov']));
    }
};
