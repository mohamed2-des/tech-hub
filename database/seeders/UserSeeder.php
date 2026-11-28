<?php

namespace Database\Seeders;

use App\Enums\User\RoleEnum;
use App\Models\User\User;
use App\Models\City\City;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
       
        // Create 1000 regular users
        $cities = City::pluck('id')->toArray();

        if (empty($cities)) {
            $this->command->warn('No cities found. Please run CitySeeder first.');
            return;
        }

        User::factory()->count(10)->create([
            'type' => RoleEnum::CLIENT->value,
            'city_id' => fn() => $cities[array_rand($cities)]
        ]);
       
    }
}
