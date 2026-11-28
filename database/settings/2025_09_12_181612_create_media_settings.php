<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('media.facebook','https://www.facebook.com/');
        $this->migrator->add('media.instagram','https://www.instagram.com/');
        $this->migrator->add('media.twitter','https://www.twitter.com/');
        $this->migrator->add('media.linkedin','https://www.linkedin.com/');
        $this->migrator->add('media.youtube','https://www.youtube.com/');
        $this->migrator->add('media.tiktok','https://www.tiktok.com/');
        $this->migrator->add('media.pinterest','https://www.pinterest.com/');
        $this->migrator->add('media.snapchat','https://www.snapchat.com/');
        }
};
