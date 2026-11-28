<?php

namespace Database\Seeders;

use App\Models\City\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            ['name' => ['en' => 'Riyadh', 'ar' => 'الرياض']],
            ['name' => ['en' => 'Jeddah', 'ar' => 'جدة']],
            ['name' => ['en' => 'Makkah', 'ar' => 'مكة المكرمة']],
            ['name' => ['en' => 'Madinah', 'ar' => 'المدينة المنورة']],
            ['name' => ['en' => 'Dammam', 'ar' => 'الدمام']],
            ['name' => ['en' => 'Khobar', 'ar' => 'الخبر']],
            ['name' => ['en' => 'Taif', 'ar' => 'الطائف']],
            ['name' => ['en' => 'Abha', 'ar' => 'أبها']],
            ['name' => ['en' => 'Tabuk', 'ar' => 'تبوك']],
            ['name' => ['en' => 'Buraidah', 'ar' => 'بريدة']],
        ];

        foreach ($cities as $city) {
            City::create($city);
        }
    }
}
