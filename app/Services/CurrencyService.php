<?php

namespace App\Services;

use App\Models\CurrencyConverter;
use App\Models\Currency;
use App\Models\MoneyAccount;
use App\Models\SupplierAccount;
use Illuminate\Support\Facades\Log;

class CurrencyService
{

    // ----------------------------------------------------------------
    public static function getCurrency($amount, $currency_id)
    {
        return self::convertFromOneCurrencyToAnotherCurrency($amount, $currency_id, Currency::where('default_currency', '=', true)->first()->id);
    }


    // ----------------------------------------------------------------
    public static function getCurrentCurrency()
    {
        return Currency::where('default_currency', '=', true)->first()->id;
    }

    public static function getStoredCurrency($id)
    {
        return Currency::find($id)->code ?? null;
    }

    // ----------- - change all currency to dolor for reports ---------------------------------------------------- 
    public static function getCalculatedCurrency($amount, $currency_id)
    {
        return self::convertFromOneCurrencyToAnotherCurrency($amount, $currency_id, Currency::where('default_currency', '=', true)->first()->id);
    }

    public static function convertToBaseCurrency($amount, $currency_id)
    {
        return self::convertFromOneCurrencyToAnotherCurrency($amount, $currency_id, Currency::where('base_currency', '=', true)->first()->id);
    }

    public static function convertFromOneCurrencyToAnotherCurrency($amount, $fromCurrencyId, $toCurrencyId)
    {
        // Check if the amount is null or zero
        if ($amount === null || $amount === 0) {
            return 0;
        }

        if ($fromCurrencyId == $toCurrencyId) {
            return $amount;
        }
        // Fetch currency exchange rates from the database
        $fromRate = Currency::find($fromCurrencyId)->rate;

        $toRate = Currency::find($toCurrencyId)->rate;

        if ($fromRate !== null && $toRate !== null) {
          
            $convertedAmount = ($amount / $fromRate) * $toRate;
            return $convertedAmount;
        } else {
            // Handle cases where exchange rates are not available
            return 0;
        }
    }


    public static function convertfromBillCurrencyToBaseCurrency($amount, $fromCurrencyId)
    {
        $baseCurrency = Currency::where('base_currency', true)->first();
        $fromCurrency = Currency::find($fromCurrencyId);

        $amountInBaseCurrency = self::convertFromOneToAnotherCurrency($amount, $fromCurrency, $baseCurrency);

        return $amountInBaseCurrency;

    }
    

    public static function convertfromBaseCurrencyToDefaultCurrency($amount)
    {

        $baseCurrency = Currency::where('base_currency', true)->first();
        $defaultCurrency = Currency::where('default_currency', '=', true)->first();

        $amountInBaseCurrency = self::convertFromOneToAnotherCurrency($amount, $baseCurrency, $defaultCurrency);

        return $amountInBaseCurrency;

    }

    public static function convertFromOneToAnotherCurrency($amount, $fromCurrency, $toCurrency)
    {

        if ($amount === null || $amount === 0) {
            return 0;
        }

        // Fetch currency exchange rates from the database
        $fromRate = $fromCurrency->rate;

        $toRate = $toCurrency->rate;

        if ($fromRate !== null && $toRate !== null) {
            // Perform the conversion, considering USD as the base currency
            $convertedAmount = ($amount / $fromRate) * $toRate;
            return $convertedAmount;
        } else {
            // Handle cases where exchange rates are not available
            return 0;
        }

    }


    public static function calculateSumInDifferentCurrencies($transactions)
    {
        $sumInDifferentCurrencies = [];
        foreach ($transactions as $transaction) {
            if (!isset($sumInDifferentCurrencies[$transaction->currency_id])) {
                $sumInDifferentCurrencies[$transaction->currency_id] = $transaction->GrandTotal;
            } else {
                $sumInDifferentCurrencies[$transaction->currency_id] += $transaction->GrandTotal;
            }
        }

        $formattedResults = [];
        foreach ($sumInDifferentCurrencies as $currency_id => $amount) {
            $currencyCode = self::getStoredCurrency($currency_id);
            $roundedAmount = round($amount, 2);

            $formattedResults[] = "{$roundedAmount}{$currencyCode}";
        }

        return implode(' | ', $formattedResults);
    }


}
