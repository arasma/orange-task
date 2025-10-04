<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderBookEntry extends Model
{
    use HasFactory;

    protected $table = 'order_book_entries';

    protected $fillable = [
        'captured_at',
        'source_symbol',
        'target_symbol',
        'exchange_product_code',
        'highest_bid_price',
        'lowest_ask_price',
        'bid_volume',
        'ask_volume',
    ];

    protected $casts = [
        'captured_at' => 'datetime',
        'highest_bid_price' => 'decimal:8',
        'lowest_ask_price' => 'decimal:8',
        'bid_volume' => 'decimal:8',
        'ask_volume' => 'decimal:8',
    ];
}
