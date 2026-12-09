<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

/** Local/test admin login from ADMIN_EMAIL + ADMIN_PASSWORD in .env. Run: php artisan db:seed --class=AdminSeeder */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = strtolower((string) env('ADMIN_EMAIL'));
        $password = (string) env('ADMIN_PASSWORD');

        if ($email === '' || strlen($password) < 8) {
            $this->command->error('Set ADMIN_EMAIL and ADMIN_PASSWORD (min 8 characters) in .env first.');

            return;
        }

        Admin::query()->updateOrCreate(
            ['email' => $email],
            ['name' => env('ADMIN_NAME', 'Test Admin'), 'password' => $password],
        );

        $this->command->info("Admin ready: $email");
    }
}
