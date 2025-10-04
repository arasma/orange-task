<?php

return [
    'default' => env('DEFAULT_EXCHANGE_DRIVER', 'coinbase'),

    'clients' => [
        'coinbase' => [
            'client' => \App\Services\Exchanges\CoinbaseRestClient::class,
            // Base URL for Coinbase Exchange REST API
            // Default points to the public Coinbase Exchange API
            'rest_api_url' => env('COINBASE_REST_URL', 'https://api.exchange.coinbase.com/'),
        ]
    ]
];
