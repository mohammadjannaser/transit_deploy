<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\People;
use App\Models\Currency;
use App\Models\Purchase;
use App\Models\MoneyAccount;
use Illuminate\Http\Request;
use App\Models\PeopleAccount;
use App\Models\PeopleStatement;
use App\Services\CurrencyService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\MoneyAccountStatement;
use App\Http\Controllers\BaseController;
use App\Http\Requests\PurchasePaymentRequest;

class PaymentsController extends BaseController
{
    public function payment(PurchasePaymentRequest $request)
    {
        
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request) {
            $warehouse_id=null;

            if ($request->is_purchase) {
                $purchase = Purchase::where('id', $validated['purchase_id'])->first();
                $amountInPurchaseCurrency = CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $validated['amount'],
                    $validated['moneyAccount']['currency_id'],
                    $purchase->currency_id
                );
                $purchase->increment('paid_amount', $amountInPurchaseCurrency);
                $warehouse_id=$purchase->warehouse_id;
            } else {

                $sale = Sale::where('id', $validated['sale_id'])->first();
                $amountInSaleCurrency = CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $validated['amount'],
                    $validated['moneyAccount']['currency_id'],
                    $sale->currency_id
                );
                $sale->increment('paid_amount', $amountInSaleCurrency);
                $warehouse_id=$sale->warehouse_id;
            }

            $validated['user_id'] = Auth::id();
            $people = People::where('id', $validated['people_id'])->value('name');
            
            $currency = Currency::where('id', $validated['currency_id'])->first();

            $moneyAccount = MoneyAccount::where('id', $validated['moneyAccount']['id'])->first();
            $peopleAccount = PeopleAccount::firstOrCreate(
                [
                    'people_id' => $validated['people_id'],
                    'currency_id' => $validated['stakeholderAccount']['currency_id'],
                ],
                [
                    'name' => $people . '_' . $currency->code,
                    'amount' => 0,
                ]
            );
            $peopleStatementAmount = $validated['amount'];
            $moneyAccountAmount = $validated['amount'];

            if (isset($validated['moneyAccount']['currency_id'])  && $validated['moneyAccount']['currency_id'] != $validated['stakeholderAccount']['currency_id']) {
                $peopleStatementAmount = CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $validated['amount'],
                    $validated['moneyAccount']['currency_id'],
                    $validated['stakeholderAccount']['currency_id']
                );
            }

            $type = $validated['debit_or_credit'] === 'PayMoney' ? 'purchase_payment' : 'sale_payment';


            $validated['amount'] = $peopleStatementAmount;
            $validated['people_account_id'] = $peopleAccount->id;
            $validated['money_account_id'] = $moneyAccount->id ?? null;
            $validated['currency_id'] = $validated['stakeholderAccount']['currency_id'];
            $validated['rate'] = $currency->rate;
            $validated['type'] = $type;
            $validated['warehouse_id'] = $warehouse_id;
            $validated['ref'] = $validated['Ref'];
            $peopleStatement = PeopleStatement::create($validated);

            if ($moneyAccount) {
                MoneyAccountStatement::create([
                    'currency_id' => $validated['moneyAccount']['currency_id'],
                    'money_account_id' => $moneyAccount->id,
                    'record_id' => $validated['record_id'],
                    'parent_id' => $peopleStatement->id,
                    'people_id' => $peopleStatement->people_id,
                    'type' => $type,
                    'date' => $validated['date'],
                    'amount' => $moneyAccountAmount,
                    'description' => $validated['note'],
                    'debit_or_credit' => $validated['debit_or_credit'],
                    'rate' => $currency->rate,
                ]);
            }
        }, 10);
        return response()->json(['success' => true, 'message' => 'Payment has been successfully added']);
    }
}
