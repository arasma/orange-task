<?php

namespace App\DTO;

use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

/**
 * Data Transfer Object representing an order book snapshot.
 *
 * Fields:
 * - bids: array of bid entries [price, volume, numOrders]
 * - asks: array of ask entries [price, volume, numOrders]
 * - capturedAt: timestamp
 * - productCode: exchange-specific product code (e.g., BTC-USD)
 * - sourceSymbol: source/base currency symbol (e.g., BTC)
 * - targetSymbol: target/quote currency symbol (e.g., USD)
 * - exchangeCode: short exchange identifier (e.g., coinbase)
 */
readonly class OrderBookDTO
{
    /** @var array<int, mixed> */
    public array $bids;

    /** @var array<int, mixed> */
    public array $asks;

    public CarbonImmutable $capturedAt;

    public string $productCode;
    public string $sourceSymbol;
    public string $targetSymbol;
    public string $exchangeCode;

    /**
     * @param array<int, mixed> $bids
     * @param array<int, mixed> $asks
     */
    public function __construct(
        array $bids,
        array $asks,
        CarbonImmutable|string|null $capturedAt,
        string $productCode,
        string $sourceSymbol,
        string $targetSymbol,
        string $exchangeCode
    ) {
        $this->bids = $bids;
        $this->asks = $asks;
        $this->capturedAt = $this->normalizeCapturedAt($capturedAt);
        $this->productCode = $productCode;
        $this->sourceSymbol = $sourceSymbol;
        $this->targetSymbol = $targetSymbol;
        $this->exchangeCode = $exchangeCode;
    }

    /**
     * @return array{
     *   bids: array<int, mixed>,
     *   asks: array<int, mixed>,
     *   capturedAt: string,
     *   productCode: string,
     *   sourceSymbol: string,
     *   targetSymbol: string,
     *   exchangeCode: string
     * }
     */
    public function toArray(): array
    {
        return [
            'bids' => $this->bids,
            'asks' => $this->asks,
            'capturedAt' => $this->capturedAt->toIso8601String(),
            'productCode' => $this->productCode,
            'sourceSymbol' => $this->sourceSymbol,
            'targetSymbol' => $this->targetSymbol,
            'exchangeCode' => $this->exchangeCode,
        ];
    }

    private function normalizeCapturedAt(CarbonImmutable|string|null $capturedAt): CarbonImmutable
    {
        if ($capturedAt instanceof CarbonImmutable) {
            return $capturedAt;
        }
        if (is_string($capturedAt) && $capturedAt !== '') {
            // Normalize RFC3339/ISO8601 with fractional seconds up to microseconds (6 digits)
            // Coinbase example: 2025-10-02T21:18:13.843596846Z (nanoseconds)
            $s = $capturedAt;

            // If fractional seconds exist, trim/pad to 6 digits
            if (preg_match('/^(.*T\d{2}:\d{2}:\d{2})\.(\d+)(Z)$/', $s, $m) === 1) {
                $frac = substr(str_pad($m[2], 6, '0'), 0, 6); // to microseconds
                $s = $m[1] . '.' . $frac . $m[3];
            }

            // Try strict format first
            $carbon = CarbonImmutable::createFromFormat('Y-m-d\TH:i:s.u\Z', $s, 'UTC');
            if ($carbon !== false) {
                return $carbon->setTimezone('UTC');
            }

            // Fallback to Carbon parser (which may ignore extra precision safely)
            return CarbonImmutable::parse($capturedAt)->setTimezone('UTC');
        }

        return CarbonImmutable::now();
    }
}
