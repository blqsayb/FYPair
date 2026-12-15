<?php

namespace App\Providers;

use App\Services\Ai\AiClient;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AiClient::class, function () {
            return AiClient::make();
        });
    }

    public function boot(): void
    {
        //
    }
}
