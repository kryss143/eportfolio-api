<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = env('ADMIN_NAME', 'Admin');
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $password = env('ADMIN_PASSWORD');

        // Never fall back to a published default password. A deploy that
        // forgets ADMIN_PASSWORD should skip the account (and say so) rather
        // than create admin@example.com / "password" on a public server.
        if (! is_string($password) || $password === '') {
            $this->command?->warn(
                'Skipping admin user: ADMIN_PASSWORD is not set. '
                .'Set ADMIN_EMAIL and ADMIN_PASSWORD, then re-run `php artisan db:seed --class=AdminUserSeeder`.'
            );

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
