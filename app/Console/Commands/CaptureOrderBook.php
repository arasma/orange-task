<?php

namespace App\Console\Commands;

use App\Services\Exchanges\CoinbaseRestClient;
use App\Services\Exchanges\ExchangeRestClientFactory;
use App\Services\OrderBookService;
use Illuminate\Console\Command;
use Throwable;

class CaptureOrderBook extends Command
{
    /**
     * The name and signature of the console command.
     * exchange: exchange code (e.g., coinbase)
     * remoteProductCode: exchange-specific product code (e.g., BTC-USD)
     */
    protected $signature = 'orderbook:capture {exchange} {remoteProductCode} {--sourceSymbol=} {--targetSymbol=}';

    /**
     * The console command description.
     */
    protected $description = 'Fetch order book and store highest bid & lowest ask for a given exchange/product.';

    public function handle(ExchangeRestClientFactory $factory): int
    {
        $exchange = (string)$this->argument('exchange');
        $productCode = (string)$this->argument('remoteProductCode');

        try {
            $client = $factory->make($exchange);

            // Inject the selected client into the service via the container
            $service = app()->make(OrderBookService::class, ['client' => $client]);

            $entry = $service->fetchOrderBookAndStoreExtremes($exchange, $productCode, $this->option('sourceSymbol'), $this->option('targetSymbol'));
            $this->info(sprintf(
                '[%s] %s %s/%s captured_at=%s bid=%s(%s) ask=%s(%s)',
                $exchange,
                $productCode,
                $entry->source_symbol,
                $entry->target_symbol,
                $entry->captured_at?->toDateTimeString(),
                $entry->highest_bid_price,
                $entry->bid_volume,
                $entry->lowest_ask_price,
                $entry->ask_volume,
            ));
            \Log::info('this is second way of scheduler');

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error(sprintf('Failed capturing order book for %s on %s: %s', $productCode, $exchange, $e->getMessage()));
            return self::FAILURE;
        }
    }
}
