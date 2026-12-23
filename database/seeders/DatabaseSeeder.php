<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Only create an admin account when credentials are explicitly provided.
        $adminEmail = config('lazycosrent.admin.email');
        $adminPassword = config('lazycosrent.admin.password');

        if ($adminEmail && $adminPassword) {
            $admin = User::firstOrNew(['email' => $adminEmail]);
            $admin->forceFill([
                'name' => config('lazycosrent.admin.name', 'Administrator'),
                'phone' => config('lazycosrent.admin.phone'),
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
            ])->save();
        }
    }
}
