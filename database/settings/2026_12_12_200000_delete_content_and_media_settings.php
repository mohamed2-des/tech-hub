<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

/** The website has no about/privacy/terms pages or social links: the template's content and media groups go. */
return new class extends SettingsMigration
{
    private const CONTENT = ['about_us_ar', 'about_us_en', 'privacy_ar', 'privacy_en', 'terms_ar', 'terms_en'];

    private const MEDIA = ['facebook', 'instagram', 'twitter', 'linkedin', 'youtube', 'tiktok', 'pinterest', 'snapchat'];

    public function up(): void
    {
        foreach (self::CONTENT as $name) {
            $this->migrator->deleteIfExists("content.{$name}");
        }
        foreach (self::MEDIA as $name) {
            $this->migrator->deleteIfExists("media.{$name}");
        }
    }

    public function down(): void
    {
        foreach (self::CONTENT as $name) {
            $this->migrator->add("content.{$name}", '');
        }
        foreach (self::MEDIA as $name) {
            $this->migrator->add("media.{$name}", '');
        }
    }
};
