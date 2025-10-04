<?php

namespace App\Http\Controllers;

use App\Models\OrderBookEntry;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class OrderBookEntryController extends Controller
{
    /**
     * Return recent order book entries for a given product code in the format:
     * entries: [{ timestamp, bid, ask }]
     *
     * Query params:
     * - productCode (string, optional): exchange product code (e.g., BTC-USD). If omitted, returns all products combined.
     */
    public function recent(Request $request): JsonResponse
    {
        $productCode = $request->query('productCode');

        $since = CarbonImmutable::now()->subHours(5);

        $query = OrderBookEntry::query()
            ->where('captured_at', '>=', $since)
            ->orderBy('captured_at');

        if (is_string($productCode) && $productCode !== '') {
            $query->where('exchange_product_code', $productCode);
        }

        $rows = $query->get(['captured_at', 'highest_bid_price', 'lowest_ask_price']);

        $entries = [];
        foreach ($rows as $row) {
            $entries[] = [
                'timestamp' => $row->captured_at?->format('H:i:s'),
                'bid' => (float) $row->highest_bid_price,
                'ask' => (float) $row->lowest_ask_price,
            ];
        }

        return response()->json([
            'entries' => $entries,
        ]);
    }

    /**
     * Purge order book entries by productCode via RESTful path parameter.
     * HTTP DELETE /orderbook/{productCode}
     * Redirects back to the Home route so Inertia can refresh props.
     */
    public function purge(Request $request, string $productCode): RedirectResponse
    {
        OrderBookEntry::query()
            ->where('exchange_product_code', $productCode)
            ->delete();

        return redirect()->route('home', ['productCode' => $productCode]);
    }
}
