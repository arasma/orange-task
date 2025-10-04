<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication, RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        // Override some default configs for tests
        config()->set('exchanges.default', 'coinbase');
        config()->set('exchanges.clients.coinbase.rest_api_url', 'https://api.exchange.coinbase.com/');
        config()->set('orderbook.min_notional_usd', 500);
    }
}
