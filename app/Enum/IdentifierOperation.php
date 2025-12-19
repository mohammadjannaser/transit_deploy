<?php

namespace App\Enum;

class IdentifierOperation 
{
    const PURCHASE = 'purchase';
    const PURCHASE_RETURN = 'purchase_return';
    const SALE = 'sale';
    const SALE_RETURN = 'sale_return';
    const TRANSFER = 'transfer';
    const ADJUSTMENT_ADD = 'adjustment_add';
    const ADJUSTMENT_SUBTRACT = 'adjustment_sub';

    public static function getValues()
    {
        return [
            self::PURCHASE,
            self::PURCHASE_RETURN,
            self::SALE,
            self::SALE_RETURN,
            self::TRANSFER,
            self::ADJUSTMENT_ADD,
            self::ADJUSTMENT_SUBTRACT,
        ];
    }
}