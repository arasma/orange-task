<?php

namespace App\Http\Controllers;

use App\Models\OrderBookEntry;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * Render the Home page with recent order book entries as an Inertia prop.
     */
    public function index(Request $request): Response
    {
        // Validate that productCode is provided
        $validator = \Illuminate\Support\Facades\Validator::make($request->query(), [
            'productCode' => 'required|string',
        ]);

        if ($validator->fails()) {
            // Return the page with validation errors and no data
            return Inertia::render('Home', [
                'entries' => [],
                'errors' => $validator->errors()->toArray(),
            ]);
        }

        $productCode = $validator->validated()['productCode'];

        $since = CarbonImmutable::now()->subHours(5);

        $query = OrderBookEntry::query()
            ->where('captured_at', '>=', $since)
            ->orderBy('captured_at')
            ->where('exchange_product_code', $productCode);

        $rows = $query->get(['captured_at', 'highest_bid_price', 'lowest_ask_price']);

        $entries = [];
        foreach ($rows as $row) {
            $entries[] = [
                'timestamp' => $row->captured_at?->format('H:i:s'),
                'bid' => (float) $row->highest_bid_price,
                'ask' => (float) $row->lowest_ask_price,
            ];
        }

        return Inertia::render('Home', [
            'entries' => $entries,
        ]);
    }
}
