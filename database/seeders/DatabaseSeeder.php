<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// php artisan migrate:fresh --seed  => creates the dashboard login from ASYA_ADMIN_USERNAME / ASYA_ADMIN_PASSWORD (.env).
// Products come from the migrations. Sample reviews and sample costing data are NOT included on purpose:
// run them yourself only on a local copy (DemoReviewSeeder, CostingDemoSeeder).
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserSeeder::class);
    }
}
