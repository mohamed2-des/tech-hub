<?php

namespace Database\Seeders;

use App\Models\User\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Base data - must run first
            CitySeeder::class,
            OnboardingSeeder::class,
            AdminSeeder::class,
            BannerSeeder::class,
            CancelReasonSeeder::class

        ]);

        $this->command->info('Database seeded successfully with approximately 5,000+ records!');
    }
}
