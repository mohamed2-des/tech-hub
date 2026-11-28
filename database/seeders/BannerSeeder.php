<?php

namespace Database\Seeders;

use App\Models\Banner\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $imagePath = public_path('default/banners/image-1.png');

        if (! file_exists($imagePath)) {
            $this->command->warn("Banner image not found: {$imagePath}");

            return;
        }

        // Create banner with Happy Children's Day theme
        $banner = Banner::create([
            'name' => 'Happy Children\'s Day',
            'order_column' => 1,
            'is_active' => true,
        ]);

        // Add media using preservingOriginal to keep the original file
        try {
            $banner->addMedia($imagePath)
                ->preservingOriginal()
                ->toMediaCollection('banner_image');

            $this->command->info('Successfully created banner: '.$banner->name);
        } catch (\Exception $e) {
            $this->command->error("Failed to add media for banner: {$e->getMessage()}");
            $banner->delete();
        }
    }
}
