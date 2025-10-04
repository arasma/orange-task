<?php

namespace App\Providers;

use App\Services\Exchanges\CoinbaseRestClient;
use App\Services\Exchanges\Contracts\ExchangeRestClient;
use App\Services\Exchanges\ExchangeRestClientFactory;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ExchangeRestClientFactory::class, fn ($app) => new ExchangeRestClientFactory($app));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
