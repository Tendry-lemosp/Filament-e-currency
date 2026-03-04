<?php

namespace App\Providers;

use App\Models\Account;
use App\Models\ExchangeRate;
use App\Observers\AccountObserver;
use App\Observers\ExchangeRateObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ExchangeRate::observe(ExchangeRateObserver::class);
        Account::observe(AccountObserver::class);
    }
}
