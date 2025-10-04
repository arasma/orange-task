<?php

namespace App\Enums;

enum OrderSideEnum: string
{
    case BID = 'bid';
    case ASK = 'ask';

    public function isBid(): bool
    {
        return $this === self::BID;
    }

    public function isAsk(): bool
    {
        return $this === self::ASK;
    }
}
