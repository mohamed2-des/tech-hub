<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.otp_resend_duration', 100);// مدة إعادة إرسال رمز التحقق
        $this->migrator->add('general.app_percentage', 10);// الرسوم الكاشفه للتطبيق


        }
};
