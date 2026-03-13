<?php

namespace App\Listeners;

use App\Events\userRegistered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SuccessfulMessage
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(userRegistered $event): void
    {
        Log::info('hello, world:'.$event->hii);
    }
}
