<?php

namespace Tests\Unit;

use App\Services\Exchanges\CoinbaseRestClient;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CoinbaseRestClientTest extends TestCase
{
    public function test_fetch_order_book_maps_response_to_dto_and_calls_correct_url(): void
    {
        config()->set('exchanges.clients.coinbase.rest_api_url', 'https://api.exchange.coinbase.com/');

        $productCode = 'BTC-USD';
        $responsePayload = [
            'bids' => [
                ['700.00', '1', 1],
                ['600.00', '2', 1],
            ],
            'asks' => [
                ['250.00', '3', 1],
                ['300.00', '2', 1],
            ],
            'time' => '2025-10-02T21:18:13.843596846Z',
        ];

        Http::fake([
            'api.exchange.coinbase.com/products/*' => function ($request) use ($productCode, $responsePayload) {
                // Verify path and query
                $this->assertStringContainsString("products/{$productCode}/book", $request->url());
                return Http::response($responsePayload, 200);
            }
        ]);

        $client = new CoinbaseRestClient();
        $dto = $client->fetchOrderBook($productCode, 'BTC', 'USD');

        $this->assertSame($responsePayload['bids'], $dto->bids);
        $this->assertSame($responsePayload['asks'], $dto->asks);
        $this->assertSame($productCode, $dto->productCode);
        $this->assertSame('BTC', $dto->sourceSymbol);
        $this->assertSame('USD', $dto->targetSymbol);
        $this->assertSame('coinbase', $dto->exchangeCode);
        // capturedAt normalization is handled in DTO; assert it's a string via toArray
        // TODO assert capturedAt is normalized to a CarbonImmutable instance
        $this->assertArrayHasKey('capturedAt', $dto->toArray());
    }
}
