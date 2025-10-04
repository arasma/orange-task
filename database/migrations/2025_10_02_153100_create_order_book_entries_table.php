<?php

use App\Enums\OrderSideEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_book_entries', function (Blueprint $table) {
            $table->id();

            $table->timestamp('captured_at');
            $table->string('source_symbol');
            $table->string('target_symbol');
            $table->string('exchange_product_code'); // e.g. 'BTC-USD' or 'XBT/USD'
            $table->decimal('highest_bid_price', 24, 8);
            $table->decimal('lowest_ask_price', 24, 8);
            $table->decimal('bid_volume', 24, 8);
            $table->decimal('ask_volume', 24, 8);

            $table->timestamps();

            $table->index(['captured_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_book_entries');
    }
};
