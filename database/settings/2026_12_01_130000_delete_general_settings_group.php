<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

/** The general group's last field was the template's OTP resend delay; readers now sign in by email. */
return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->deleteIfExists('general.otp_resend_duration');
    }

    public function down(): void
    {
        $this->migrator->add('general.otp_resend_duration', 100);
    }
};
