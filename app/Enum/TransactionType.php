<?php

namespace App\Enum;

use App\Enum\OperationType;

class TransactionType 
{
    const OPERATION = 'operation';
    const PAYMENT = 'payment';
  
    public static function getValues()
    {
        return [
            self::OPERATION,
            self::PAYMENT
        ];
    }

    public static function getTransactionType($operation)
    {
        switch ($operation) {
           
            case OperationType::SALE_PAYMENT:
            case OperationType::SALE_RETURN_PAYMENT:
            case OperationType::PURCHASE_PAYMENT:
            case OperationType::PURCHASE_RETURN_PAYMENT:
            case OperationType::INVOICE_EXPENSE_PAYMENT:
            case OperationType::PAYMENT_RECEIVED:
            case OperationType::PAYMENT_SENT:
            case OperationType::PAY_SALARY:
                return self::PAYMENT;
            default:
                return self::OPERATION;
        }
    }
}