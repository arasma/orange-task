<?php

namespace App\Services;

use App\Models\OrderBookEntry;
use App\Services\Exchanges\Contracts\ExchangeRestClient;
use Carbon\CarbonImmutable;
use RuntimeException;
use Brick\Math\BigDecimal;

class OrderBookService
{
    public function __construct(private readonly ExchangeRestClient $client)
    {
    }

    /**
     * Fetch the order book for the given product code (symbol) and persist highest bid & lowest ask with volumes.
     *
     * @param string $exchange Exchange code (e.g., 'coinbase').
     * @param string $productCode Exchange-specific product identifier, e.g. BTC-USD.
     * @return OrderBookEntry The stored entry.
     */
    public function fetchOrderBookAndStoreExtremes(string $exchange, string $productCode, ?string $sourceSymbol = null, ?string $targetSymbol = null): OrderBookEntry
    {
        // Use the injected client selected at runtime by the caller (command/controller)
        $data = $this->client->fetchOrderBook($productCode, $sourceSymbol, $targetSymbol);

        if (empty($data->bids) || empty($data->asks)) {
            // TODO Introduce laravel exception and handling
            throw new RuntimeException('Order book does not contain bids or asks');
        }

        $highestBid = $this->pickValidExtreme($data->bids, 'max');
        $lowestAsk = $this->pickValidExtreme($data->asks, 'min');

        [$highestBidPrice, $bidVolume] = [$highestBid[0], $this->toDecimal($highestBid[1])];
        [$lowestAskPrice, $askVolume] = [$this->toDecimal($lowestAsk[0]), $this->toDecimal($lowestAsk[1])];

        return OrderBookEntry::create([
            'captured_at' => CarbonImmutable::now(),
            'source_symbol' => $data->sourceSymbol,
            'target_symbol' => $data->targetSymbol,
            'exchange_product_code' => $productCode,
            'highest_bid_price' => $highestBidPrice,
            'lowest_ask_price' => $lowestAskPrice,
            'bid_volume' => $bidVolume,
            'ask_volume' => $askVolume,
        ]);
    }

    /**
     * @param array<int, array{0:string,1:string,2?:string|int}> $levels
     * @param 'min'|'max' $mode
     * @return array{0:string,1:string,2?:string|int}
     */
    private function pickValidExtreme(array $levels, string $mode): array
    {
        $chosen = null;
        $chosenPrice = null;

        // Minimum notional threshold from config (USD)
        $minNotional = BigDecimal::of((string) config('orderbook.min_notional_usd', 500));

        foreach ($levels as $level) {
            if (!is_array($level) || count($level) < 2) {
                continue;
            }

            $price  = BigDecimal::of($level[0]);
            $volume = BigDecimal::of($level[1]);

            // skip if price * volume < configured threshold
            $notional = $price->multipliedBy($volume);
            if ($notional->isLessThan($minNotional)) {
                continue;
            }

            if ($chosen === null) {
                $chosen = $level;
                $chosenPrice = $price;
                continue;
            }

            if ($mode === 'min' && $price->isLessThan($chosenPrice)) {
                $chosen = $level;
                $chosenPrice = $price;
            }

            if ($mode === 'max' && $price->isGreaterThan($chosenPrice)) {
                $chosen = $level;
                $chosenPrice = $price;
            }
        }

        if ($chosen === null) {
            throw new RuntimeException('No valid price levels found');
        }

        return $chosen;
    }

    private function toDecimal(string $value): string
    {
        return (string) BigDecimal::of($value);
    }
}
