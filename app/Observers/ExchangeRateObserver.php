<?php

namespace App\Observers;

use App\Events\ExchangeRateCreated;
use App\Models\ExchangeRate;

class ExchangeRateObserver
{
    /**
     * Handle the ExchangeRate "created" event.
     */
    public function created(ExchangeRate $exchangeRate): void
    {
        ExchangeRateCreated::broadcast($exchangeRate->load('devise'));
    }

    /**
     * Handle the ExchangeRate "updated" event.
     */
    public function updated(ExchangeRate $exchangeRate): void
    {
        //
    }

    /**
     * Handle the ExchangeRate "deleted" event.
     */
    public function deleted(ExchangeRate $exchangeRate): void
    {
        //
    }

    /**
     * Handle the ExchangeRate "restored" event.
     */
    public function restored(ExchangeRate $exchangeRate): void
    {
        //
    }

    /**
     * Handle the ExchangeRate "force deleted" event.
     */
    public function forceDeleted(ExchangeRate $exchangeRate): void
    {
        //
    }
}
