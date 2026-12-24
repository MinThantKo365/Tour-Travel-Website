<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'MNB Super Admin',
            'email' => 'mysticnaturemm@gmail.com',
            'password' => Hash::make('admin123'), // Ensure the password is hashed
            'role' => 'super_admin', // Set the role to admin
            'email_verified_at' => now(), // Set email verification timestamp
        ]);
    }
}
