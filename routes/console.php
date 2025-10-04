<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('orderbook:capture coinbase BTC-USD --sourceSymbol=BTC --targetSymbol=USD')
    ->everyTwoSeconds();
