<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test user if it doesn't exist
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
            ]
        );

        // Run all seeders in the correct order
        $this->call([
            // Geographic data first (dependencies for other models)
            StateSeeder::class,
            CitySeeder::class,
            
            // Core asbestos data
            CompanySeeder::class,
            AsbestosProductSeeder::class,
            HealthConditionSeeder::class,
            
            // Content data
            BlogPostSeeder::class,
            PageSeeder::class,
            FAQSeeder::class,
            VideoSeeder::class,
            
            // Leads last (depends on states and cities)
            LeadSeeder::class,
        ]);
    }
}
