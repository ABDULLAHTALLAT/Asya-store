<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // The password comes from .env so it is never stored in Git.
        $password = config('asya.admin_password') ?: throw new RuntimeException('Set ASYA_ADMIN_PASSWORD in .env first.');

        User::updateOrCreate(['username' => config('asya.admin_username')], ['password' => $password]);
    }
}
