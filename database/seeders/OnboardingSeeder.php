<?php

namespace Database\Seeders;

use App\Models\Onboarding\Onboarding;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OnboardingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $onboardings = [
            // Client Onboardings (Type 1)
            [
                'title' => [
                    'ar' => 'مرحباً بك في مزاد السعودية',
                    'en' => 'Welcome to the Saudi Auction',
                ],
                'description' => [
                    'ar'=>' منصة مزادات تربط بين البائعين والمشترين بكل سهولة وأمان. اعرض منتجاتك أو شارك في مزادات حقيقية من أي مكان وفي أي وقت',
                    'en' => 'A platform that connects sellers and buyers easily and safely. Display your products or participate in real auctions from anywhere and at any time',
                ],
                'image' => public_path('default/onboarding/image1.png'),
                'order' => 1,
                'type' => Onboarding::TYPE_CLIENT,
            ],
            [
                'title' => [
                    'ar' => 'مزايدة آمنة وسريعة',
                    'en' => 'Secure and Fast Auction',
                ],
                'description' => [
                    'ar'=>'اشترك في المزاد بدفع العربون عبر وسائل دفع متعددة، 
وتابع مزايداتك لحظة بلحظة',
                    'en' => 'Register for the auction by paying the deposit through multiple payment methods, follow your auctions in real time',
                ],
                'image' => public_path('default/onboarding/image2.png'),
                'order' => 2,
                'type' => Onboarding::TYPE_CLIENT,
            ],
            [
                'title' => [
                    'ar' => 'اعرض منتجك وابدأ المزاد',
                    'en' => 'Display your product and start the auction',
                ],
                'description' => [
                    'ar'=>'اعرض منتجك وابدأ المزاد',
                    'en' => 'Display your product and start the auction',
                ],
                'image' => public_path('default/onboarding/image3.png'),
                'order' => 3,
                'type' => Onboarding::TYPE_CLIENT,
            ],
           
        ];

        // Clear existing data to avoid duplicates
        Onboarding::truncate();
        DB::table('media')->where('model_type', Onboarding::class)->delete();

        foreach ($onboardings as $data) {
            $imagePath = $data['image'];
            unset($data['image']);

            $onboarding = Onboarding::create($data);

            if (! file_exists($imagePath)) {
                $this->command->warn("Onboarding image not found: {$imagePath}");

                continue;
            }

            $onboarding->addMedia($imagePath)
                ->preservingOriginal()
                ->toMediaCollection('onboarding');
        }
    }
}
