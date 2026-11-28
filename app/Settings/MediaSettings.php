<?php 

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class MediaSettings extends Settings
{
    public string $facebook;
    public string $instagram;
    public string $twitter;
    public string $linkedin;
    public string $youtube;
    public string $tiktok;
    public string $pinterest;
    public string $snapchat;

    public static function group(): string
    {
        return 'media';
    }
}

