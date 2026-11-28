<?php

namespace Database\Seeders;

use App\Models\CancelReason\CancelReason;
use Illuminate\Database\Seeder;

class CancelReasonSeeder extends Seeder
{
    public function run(): void
    {
        $reasons = [
            [
                'name' => [
                    'ar' => 'غير متاح في الوقت المحدد',
                    'en' => 'Not available at the scheduled time'
                ],
                'is_active' => true,
            ],
            [
                'name' => [
                    'ar' => 'وجدت خدمة أفضل',
                    'en' => 'Found a better service'
                ],
                'is_active' => true,
            ],
            [
                'name' => [
                    'ar' => 'تغيير في الخطط',
                    'en' => 'Change in plans'
                ],
                'is_active' => true,
            ],
            [
                'name' => [
                    'ar' => 'مشكلة في الموقع',
                    'en' => 'Location issue'
                ],
                'is_active' => true,
            ],
            [
                'name' => [
                    'ar' => 'سبب آخر',
                    'en' => 'Other reason'
                ],
                'is_active' => true,
            ],
        ];

        foreach ($reasons as $reason) {
            CancelReason::create($reason);
        }
    }
}

