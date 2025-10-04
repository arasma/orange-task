<?php

namespace Tests\Unit;

use App\Services\Exchanges\CoinbaseRestClient;
use App\Services\Exchanges\ExchangeRestClientFactory;
use InvalidArgumentException;
use Tests\TestCase;

class ExchangeRestClientFactoryTest extends TestCase
{
    public function test_make_returns_coinbase_client(): void
    {
        $factory = new ExchangeRestClientFactory(app());
        $client = $factory->make('coinbase');
        $this->assertInstanceOf(CoinbaseRestClient::class, $client);
    }

    public function test_make_throws_for_unknown_driver(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Unknown exchange driver [unknown].');
        $factory = new ExchangeRestClientFactory(app());
        $factory->make('unknown');
    }
}
