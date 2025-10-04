<?php

namespace App\Services\Exchanges\Contracts;

use App\DTO\OrderBookDTO;

interface ExchangeRestClient
{
    /**
     * Fetch the order book for a product/market symbol (e.g., BTC-USD).
     *
     * @param string $productCode The market pair identifier in the exchange format.
     * @param ?string $sourceSymbol Source symbol for internal use.
     * @param ?string $targetSymbol Target symbol for internal use.
     * @return OrderBookDTO Response as OrderBookDTO.
     */
    public function fetchOrderBook(string $productCode, ?string $sourceSymbol = null, ?string $targetSymbol = null): OrderBookDTO;
}
