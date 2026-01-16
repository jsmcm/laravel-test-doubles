<?php

namespace App\Listeners;

use App\Events\CarSold;
use App\Jobs\SendEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class EmailDealerWhenCarSold
{
    /**
     * Create the event listener.
     */
    // public function __construct(public CarSold $carSold)
    // {
    //     //
    // }

    /**
     * Handle the event.
     */
    public function handle(Carsold $carSoldEvent): void
    {
        SendEmail::dispatch($carSoldEvent->car);
    }
}
