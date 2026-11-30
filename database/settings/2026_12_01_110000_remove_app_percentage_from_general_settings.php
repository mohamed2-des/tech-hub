<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

/** The commission percentage belonged to the rental template; Tech News Hub has no payments. */
return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->delete('general.app_percentage');
    }

    public function down(): void
    {
        $this->migrator->add('general.app_percentage', 10);
    }
};
