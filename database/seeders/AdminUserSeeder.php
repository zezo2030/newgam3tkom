<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@jamatkom.local');
        $password = env('ADMIN_PASSWORD', 'changeme123');
        $name = env('ADMIN_NAME', 'Admin');

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => 'admin',
                'is_enabled' => true,
            ]
        );

        $action = $user->wasRecentlyCreated ? 'Created' : 'Updated';
        $this->command->info("{$action} admin user: {$email}");
        $this->command->warn("Password: {$password} — change this in production (set ADMIN_PASSWORD in .env)");
    }
}
