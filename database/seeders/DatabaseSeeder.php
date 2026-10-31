<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin Account for Filament Admin Panel
        User::firstOrCreate(
            ['email' => 'admin@cahayaproduction.com'],
            [
                'name' => 'Admin Cahaya',
                'password' => Hash::make('admin123'),
            ]
        );

        // Seed All Landing Page Data
        $this->call(LandingPageSeeder::class);
    }
}
