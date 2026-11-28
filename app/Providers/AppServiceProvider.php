<?php

namespace App\Providers;

use App\Models\Order\Order;
use App\Models\Reservation\Reservation;
use App\Models\LoyaltyPoint\LoyaltyPoint;
use Illuminate\Support\ServiceProvider;
use App\Observers\LoyaltyPointObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        \Illuminate\Database\Eloquent\Relations\Relation::morphMap([

        ]);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        LoyaltyPoint::observe(LoyaltyPointObserver::class);
    }
}
