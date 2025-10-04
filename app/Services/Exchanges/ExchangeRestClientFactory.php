<?php

namespace App\Services\Exchanges;

use Illuminate\Contracts\Container\Container;
use App\Services\Exchanges\Contracts\ExchangeRestClient;
use InvalidArgumentException;

class ExchangeRestClientFactory
{
    public function __construct(
        private readonly Container $app
    ) {}

    public function make(?string $name = null): ExchangeRestClient
    {
        $name ??= config('exchanges.default');

        $map = config('exchanges.clients', []);
        $class = $map[$name]['client'] ?? null;

        if (! $class) {
            throw new InvalidArgumentException("Unknown exchange driver [$name].");
        }

        /** @var ExchangeRestClient $client */
        $client = $this->app->make($class);

        return $client;
    }
}
