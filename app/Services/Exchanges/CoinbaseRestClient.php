<?php

namespace App\Services\Exchanges;

use App\DTO\OrderBookDTO;
use App\Services\Exchanges\Contracts\ExchangeRestClient;
use Illuminate\Support\Facades\Http;

class CoinbaseRestClient implements ExchangeRestClient
{
    private string $baseUrl;

    public function __construct(string $baseUrl = '')
    {
        $this->baseUrl = $baseUrl !== '' ? $baseUrl : (string) config('exchanges.clients.coinbase.rest_api_url');
    }

    /**
     * {@inheritDoc}
     */
    public function fetchOrderBook(string $productCode, ?string $sourceSymbol = null, ?string $targetSymbol = null): OrderBookDTO
    {
        $response = Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->get("products/{$productCode}/book", [
                'level' => 2,
            ]);

        // TODO handle or log errors
        $response->throw();

        // Normalize response
        $responseData = $response->json();

        // TODO parse source and target symbols from product code
        // TODO normalize bids and asks to match [[price, size, numOrders], [price, size, numOrders]]
        return new OrderBookDTO($responseData['bids'], $responseData['asks'], $responseData['time'] ?? null, $productCode, $sourceSymbol, $targetSymbol, 'coinbase');
    }
}
