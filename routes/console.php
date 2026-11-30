<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pull new articles from active RSS feeds (needs `php artisan schedule:work` locally, a cron in production)
Schedule::command('articles:import-rss')->hourly()->withoutOverlapping();
