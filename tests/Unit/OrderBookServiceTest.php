<?php

namespace Tests\Unit;

use App\DTO\OrderBookDTO;
use App\Models\OrderBookEntry;
use App\Services\Exchanges\Contracts\ExchangeRestClient;
use App\Services\OrderBookService;
use Brick\Math\BigDecimal;
use Carbon\CarbonImmutable;
use RuntimeException;
use Tests\TestCase;

class OrderBookServiceTest extends TestCase
{
    public function test_fetch_and_store_picks_valid_extremes_and_persists(): void
    {
        config()->set('orderbook.min_notional_usd', 500);

        $bids = [
            // below threshold (100 * 4 = 400)
            ['100.00', '4'],
            // valid (600 * 1 = 600)
            ['600.00', '1'],
            // higher valid (700 * 1 = 700) should be chosen as highest bid
            ['700.00', '1'],
        ];
        $asks = [
            // below threshold (200 * 2 = 400)
            ['200.00', '2'],
            // valid (300 * 2 = 600)
            ['300.00', '2'],
            // lower valid (250 * 3 = 750) should be chosen as lowest ask
            ['250.00', '3'],
        ];

        $dto = new OrderBookDTO($bids, $asks, CarbonImmutable::now(), 'BTC-USD', 'BTC', 'USD', 'coinbase');

        $client = $this->createMock(ExchangeRestClient::class);
        $client->expects($this->once())
            ->method('fetchOrderBook')
            ->with('BTC-USD', 'BTC', 'USD')
            ->willReturn($dto);

        $service = new OrderBookService($client);

        $entry = $service->fetchOrderBookAndStoreExtremes('coinbase', 'BTC-USD', 'BTC', 'USD');

        $this->assertInstanceOf(OrderBookEntry::class, $entry);
        $this->assertEquals('BTC', $entry->source_symbol);
        $this->assertEquals('USD', $entry->target_symbol);
        $this->assertEquals('BTC-USD', $entry->exchange_product_code);
//        $this->assertSame((string) BigDecimal::of('700.00'), (string) BigDecimal::of('700.0'));
        $this->assertSame('700.00000000', (string) $entry->highest_bid_price);
        $this->assertSame('1.00000000', (string) $entry->bid_volume);
        $this->assertSame('250.00000000', (string) $entry->lowest_ask_price);
        $this->assertSame('3.00000000', (string) $entry->ask_volume);

        $this->assertDatabaseCount('order_book_entries', 1);
    }

    public function test_throws_when_bids_or_asks_empty(): void
    {
        $dto = new OrderBookDTO([], [['100','10']], CarbonImmutable::now(), 'BTC-USD', 'BTC', 'USD', 'coinbase');
        $client = $this->createMock(ExchangeRestClient::class);
        $client->method('fetchOrderBook')->willReturn($dto);

        $service = new OrderBookService($client);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Order book does not contain bids or asks');
        $service->fetchOrderBookAndStoreExtremes('coinbase', 'BTC-USD', 'BTC', 'USD');
    }

    public function test_throws_when_all_levels_below_threshold(): void
    {
        config()->set('orderbook.min_notional_usd', 1000);

        $bids = [ ['100','5'] ]; // 500 < 1000
        $asks = [ ['100','5'] ]; // 500 < 1000

        $dto = new OrderBookDTO($bids, $asks, CarbonImmutable::now(), 'BTC-USD', 'BTC', 'USD', 'coinbase');
        $client = $this->createMock(ExchangeRestClient::class);
        $client->method('fetchOrderBook')->willReturn($dto);

        $service = new OrderBookService($client);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('No valid price levels found');
        $service->fetchOrderBookAndStoreExtremes('coinbase', 'BTC-USD', 'BTC', 'USD');
    }
}
