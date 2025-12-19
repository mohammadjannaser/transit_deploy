<?php

namespace App\Enum;

class OperationType 
{
    const SALE = 'sale';
    const SALE_PAYMENT = 'sale_payment';
    const SALE_RETURN = 'sale_return';
    const SALE_RETURN_PAYMENT = 'sale_return_payment';

    const PURCHASE = 'purchase';
    const PURCHASE_PAYMENT = 'purchase_payment';

    const PURCHASE_RETURN = 'purchase_return';
    const PURCHASE_RETURN_PAYMENT = 'purchase_return_payment';

    const INVOICE_EXPENSE = 'bill_expense';
    const INVOICE_EXPENSE_PAYMENT = 'payment_bill_expense';

    const PAYMENT_RECEIVED = 'PaymentReceived';
    const PAYMENT_SENT = 'PaymentSent';

    const OPENING_BALANCE = 'OpeningBalance';

    const GENERATE_PAYSLIP = 'GeneratePayslip';
    const PAY_SALARY = 'PaySalary';

 



    public static function getValues()
    {
        return [
            self::SALE,
            self::SALE_PAYMENT,
            self::SALE_RETURN,
            self::SALE_RETURN_PAYMENT,
            self::PURCHASE,
            self::PURCHASE_PAYMENT,
            self::PURCHASE_RETURN,
            self::PURCHASE_RETURN_PAYMENT,
            self::INVOICE_EXPENSE,
            self::INVOICE_EXPENSE_PAYMENT,
            self::PAYMENT_RECEIVED,
            self::PAYMENT_SENT,
            self::OPENING_BALANCE,
            self::GENERATE_PAYSLIP,
            self::PAY_SALARY,
        ];
    }
}