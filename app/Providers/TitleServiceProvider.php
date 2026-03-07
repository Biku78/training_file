<?php

namespace App\Providers;

use App\Interfaces\TittleInterface;
use App\Servcices\TitleServices;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class TitleServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(TittleInterface::class, TitleServices::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
    }
}
