<?php

return [
    // Minimum notional value (in USD) required for a price level to be considered valid.
    // Levels with price * volume below this value will be ignored.
    'min_notional_usd' => env('ORDERBOOK_MIN_NOTIONAL_USD', 500),
];
