<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public int $otp_resend_duration;
    public string $app_percentage;
    public static function group(): string
    {
        return 'general';
    }
}
