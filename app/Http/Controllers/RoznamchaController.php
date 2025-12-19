<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Sale;
use App\Models\Expense;
use App\Models\Currency;
use App\Models\Purchase;
use App\Models\Transfer;
use App\Models\Quotation;
use App\Models\Warehouse;
use App\Models\Adjustment;
use App\Models\SaleDetail;
use App\Models\SaleReturn;
use Illuminate\Http\Request;
use App\Enum\TransactionType;
use App\Models\ShippmentCost;
use App\Models\PurchaseDetail;
use App\Models\PurchaseReturn;
use App\Models\TransferDetail;
use App\Models\PeopleStatement;
use App\Services\DateFormatter;
use App\Services\ProductService;
use App\Models\SaleReturnDetails;
use App\Services\CurrencyService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\MoneyAccountStatement;

class RoznamchaController extends Controller
{
    public function __invoke(Request $request)
    {

        $warehouse_id = $request->query('warehouse_id');
        $date = $request->query('date', Carbon::today()->toDateString());

        $payments = MoneyAccountStatement::with('people','moneyAccount','currency')
            ->whereNull('deleted_at')
            ->whereDate('date', $date)
            ->orderBy('id','DESC')
            ->get();

            $today_total_money_account = [];
            $todays_payments = [];
            
            foreach ($payments as $payment) {
                // Ensure the currency key is initialized
                if ($payment['currency']) {
                    if (!isset($today_total_money_account[$payment['currency']->code])) {
                        $today_total_money_account[$payment['currency']->code] = 0;
                    }
            
                    // Increment or decrement based on debit_or_credit
                    if ($payment->debit_or_credit === 'ReceiveMoney') {
                        $today_total_money_account[$payment['currency']->code] += $payment->amount;
                    } elseif ($payment->debit_or_credit === 'PayMoney') {
                        $today_total_money_account[$payment['currency']->code] -= $payment->amount;
                    }
                }
            
                // Add payment details to the array
                $todays_payments[] = [
                    'date' => DateFormatter::format($payment->date),
                    'ref'   => $payment->ref,
                    'money_account_name' => $payment['moneyAccount']->name ?? '',
                    'type'      => $payment->type,
                    'debit_or_credit'   => $payment->debit_or_credit,
                    'amount'            => $payment['currency'] ? sprintf('%s %.2f', $payment['currency']->code, $payment->amount) : $payment->amount,
                    'description'       => $payment->description,
                ];
            }

            $today_total_money_account_string = collect($today_total_money_account)
            ->map(function ($amount, $currency) {
                return "{$currency} " . number_format($amount, 2); // Format each currency and amount
            })
            ->implode(' | ');

        

        //!dded by haroon today sales
        $today_sales = [];
        $today = Carbon::today();
        $sales = Sale::with('details', 'people', 'warehouse', 'currency')
            ->whereNull('deleted_at')
            ->when($warehouse_id, function ($query, $warehouse_id) {
                $query->where('warehouse_id', $warehouse_id);
            })
            ->whereDate('date', $date)
            ->orderByDesc('id')
            ->get();

        $totalSalesInDifferentCurrencies = [];
        foreach ($sales as $sale) {
            if (!isset($totalSalesInDifferentCurrencies[$sale->currency_id])) {
                $totalSalesInDifferentCurrencies[$sale->currency_id] = 0;
            }
            $totalSalesInDifferentCurrencies[$sale->currency_id] += $sale->GrandTotal;

            //!format
            $totalSalesInDifferentCurrenciesFormatted = [];
            foreach ($totalSalesInDifferentCurrencies as $currency_id => $amount) {
                $currencyCode = CurrencyService::getStoredCurrency($currency_id);
                $roundedAmount = round($amount, 2);
                $totalSalesInDifferentCurrenciesFormatted[] = "{$roundedAmount}{$currencyCode}";
            }
            $currency_code = Currency::find($sale->currency_id)->code;
            $today_sales[] = [
                'id' => $sale->id,
                'Ref' => $sale->Ref,
                'statut' => $sale->statut,
                'client_name' => $sale->people->name,
                'warehouse_name' => $sale->warehouse->name,
                'GrandTotal' => round($sale->GrandTotal, 2) . ' ' . $currency_code,
            ];
        }

        //!dded by haroon today sale Returns
        $today_sale_returns = [];
        $saleReturns = SaleReturn::with('details', 'people', 'warehouse', 'currency')
            ->whereNull('deleted_at')
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                $query->where('warehouse_id', $warehouse_id);
            })->whereDate('date', $date)
            ->orderByDesc('id')
            ->get();
        $totalSaleReturnsInDifferentCurrencies = [];
        foreach ($saleReturns as $saleReturn) {
            if (!isset($totalSaleReturnsInDifferentCurrencies[$saleReturn->currency_id])) {
                $totalSaleReturnsInDifferentCurrencies[$saleReturn->currency_id] = 0;
            }
            $totalSaleReturnsInDifferentCurrencies[$saleReturn->currency_id] += $saleReturn->GrandTotal;
            //!format
            $totalSaleReturnsInDifferentCurrenciesFormatted = [];
            foreach ($totalSaleReturnsInDifferentCurrencies as $currency_id => $amount) {
                $currencyCode = CurrencyService::getStoredCurrency($currency_id);
                $roundedAmount = round($amount, 2);

                $totalSaleReturnsInDifferentCurrenciesFormatted[] = "{$roundedAmount}{$currencyCode}";
            }
            $currency_code = Currency::find($saleReturn->currency_id)->code;
            $today_sale_returns[] = [
                'id' => $saleReturn->id,
                'Ref' => $saleReturn->Ref,
                'statut' => $saleReturn->statut,
                'client_name' => $saleReturn->people->name,
                'warehouse_name' => $saleReturn->warehouse->name,
                'GrandTotal' => round($saleReturn->GrandTotal, 2) . ' ' . $currency_code,
            ];
        }

        //!added by haroon today purchases
        $today_purchases = [];
        $purchases = Purchase::with('details', 'people', 'warehouse', 'currency')
            ->whereNull('deleted_at')
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                $query->where('warehouse_id', $warehouse_id);
            })->whereDate('date', $date)
            ->orderByDesc('id')
            ->get();
        $totalPurchaseInDifferentCurrencies = [];
        foreach ($purchases as $purchase) {
            if (!isset($totalPurchaseInDifferentCurrencies[$purchase->currency_id])) {
                $totalPurchaseInDifferentCurrencies[$purchase->currency_id] = 0;
            }
            $totalPurchaseInDifferentCurrencies[$purchase->currency_id] += $purchase->GrandTotal;

            //!format
            $totalPurchaseInDifferentCurrenciesFormatted = [];
            foreach ($totalPurchaseInDifferentCurrencies as $currency_id => $amount) {
                $currencyCode = CurrencyService::getStoredCurrency($currency_id);
                $roundedAmount = round($amount, 2);
                $totalPurchaseInDifferentCurrenciesFormatted[] = "{$roundedAmount}{$currencyCode}";
            }

            $currency_code = Currency::find($purchase->currency_id)->code;
            $today_purchases[] = [
                'Ref' => $purchase->Ref,
                'id' => $purchase->id,
                'statut' => $purchase->statut,
                'provider_name' => $purchase->people->name,
                'warehouse_name' => $purchase->warehouse->name,
                'GrandTotal' => round($purchase->GrandTotal, 2) . ' ' . $currency_code,

            ];
        }

        //!dded by haroon today purchase Returns
        $today_purchase_returns = [];
        $purchaseReturns = PurchaseReturn::with('details', 'people', 'warehouse', 'currency')
            ->whereNull('deleted_at')
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                $query->where('warehouse_id', $warehouse_id);
            })->whereDate('date', $date)
            ->orderByDesc('id')
            ->get();
        $totalPurchaseReturnsInDifferentCurrencies = [];
        foreach ($purchaseReturns as $purchaseReturn) {
            if (!isset($totalPurchaseReturnsInDifferentCurrencies[$purchaseReturn->currency_id])) {
                $totalPurchaseReturnsInDifferentCurrencies[$purchaseReturn->currency_id] = 0;
            }
            $totalPurchaseReturnsInDifferentCurrencies[$purchaseReturn->currency_id] += $purchaseReturn->GrandTotal;
            //!format
            $totalPurchaseReturnsInDifferentCurrenciesFormatted = [];
            foreach ($totalPurchaseReturnsInDifferentCurrencies as $currency_id => $amount) {
                $currencyCode = CurrencyService::getStoredCurrency($currency_id);
                $roundedAmount = round($amount, 2);

                $totalPurchaseReturnsInDifferentCurrenciesFormatted[] = "{$roundedAmount}{$currencyCode}";
            }
            $currency_code = Currency::find($purchaseReturn->currency_id)->code;
            $today_purchase_returns[] = [
                'Ref' => $purchaseReturn->Ref,
                'id' => $purchaseReturn->id,
                'statut' => $purchaseReturn->statut,
                'provider_name' => $purchaseReturn->people->name,
                'warehouse_name' => $purchaseReturn->warehouse->name,
                'GrandTotal' => round($purchaseReturn->GrandTotal, 2) . ' ' . $currency_code,

            ];
        }

        //!added by haroon today expense
        $today_expenses = [];
        $expenses = DB::table('expenses')
            ->join('expense_categories', 'expenses.expense_category_id', '=', 'expense_categories.id')
            ->whereNull('expenses.deleted_at')
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                $query->where('warehouse_id', $warehouse_id);
            })->whereDate('date', $date)
            ->select('expenses.amount', 'expenses.currency_id', 'expense_categories.name')
            ->get();

        $totalExpensesInDifferentCurrencies = [];
        foreach ($expenses as $expense) {
            if (!isset($totalExpensesInDifferentCurrencies[$expense->currency_id])) {
                $totalExpensesInDifferentCurrencies[$expense->currency_id] = 0;
            }

            $totalExpensesInDifferentCurrencies[$expense->currency_id] += $expense->amount;
        }
        //!format
        $totalExpensesInDifferentCurrenciesFormatted = [];
        foreach ($totalExpensesInDifferentCurrencies as $currency_id => $amount) {
            $currencyCode = CurrencyService::getStoredCurrency($currency_id);
            $roundedAmount = round($amount, 2);
            $totalExpensesInDifferentCurrenciesFormatted[] = "{$roundedAmount}{$currencyCode}";
        }

        foreach ($expenses as $expense) {
            $currency = Currency::where('id', $expense->currency_id)->first();
            $today_expenses[] = [
                'amount' => $expense->amount . ' ' . $currency->code,
                'category_name' => $expense->name,
            ];
        }

        //!added by haroon money transfer report
        $money_account_transfers = DB::table('money_exchanges')
            ->join('money_accounts as from_money_account', 'money_exchanges.from_account_id', '=', 'from_money_account.id')
            ->join('money_accounts as to_money_account', 'money_exchanges.to_account_id', '=', 'to_money_account.id')
            ->join('currencies as from_currency', 'from_money_account.currency_id', '=', 'from_currency.id')
            ->join('currencies as to_currency', 'to_money_account.currency_id', '=', 'to_currency.id')
            ->select(
                'from_money_account.name as from_money_account_name',
                'to_money_account.name as to_money_account_name',
                DB::raw("CONCAT(money_exchanges.from_account_amount, ' ', from_currency.code) AS from_money_amount"),
                DB::raw("CONCAT(money_exchanges.to_account_amount, ' ', to_currency.code) AS to_money_amount"),
                'money_exchanges.date as date'
            )
            ->whereDate('money_exchanges.date', $date)
            ->get();


        //! added by haroon today transfers

        $today_transfers = [];
        $transfers = Transfer::with('from_warehouse', 'to_warehouse')
            ->whereNull('deleted_at')
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                $query->where('from_warehouse_id', $warehouse_id);
            })
            ->whereDate('date', $date)

            ->get();

        $totalTransfersInDifferentCurrencies = [];
        foreach ($transfers as $transfer) {
            if (!isset($totalTransfersInDifferentCurrencies[$transfer->money_account_id])) {
                $totalTransfersInDifferentCurrencies[$transfer->money_account_id] = 0;
            }
            $totalTransfersInDifferentCurrencies[$transfer->money_account_id] += $transfer->GrandTotal;
            //!format
            $totalTransfersInDifferentCurrenciesFormatted = [];
            foreach ($totalTransfersInDifferentCurrencies as $money_account_id => $amount) {
                $currencyCode = CurrencyService::getStoredCurrency($money_account_id);
                $roundedAmount = round($amount, 2);
                $totalTransfersInDifferentCurrenciesFormatted[] = "{$roundedAmount}{$currencyCode}";
            }

            $today_transfers[] = [
                'id' => $transfer->id,
                'date' => DateFormatter::format($transfer->date),
                'Ref' => $transfer->Ref,
                'from_warehouse' => $transfer['from_warehouse']->name,
                'to_warehouse' => $transfer['to_warehouse']->name,
                'GrandTotal' => round($transfer->GrandTotal, 2),
                'currency' => CurrencyService::getStoredCurrency($transfer->currency_id),
                'items' => $transfer->items,
                'statut' => $transfer->statut,
            ];
        }

        //!added by haroon today adjustments
        $today_adjustments = [];
        $Adjustments = Adjustment::with('warehouse')
            ->whereNull('deleted_at', )
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                $query->where('warehouse_id', $warehouse_id);
            })->whereDate('date', $date)
            ->get();

        foreach ($Adjustments as $Adjustment) {
          
            $today_adjustments[] = [
                'id' => $Adjustment->id,
                'date' => DateFormatter::format($Adjustment->date),
                'Ref' => $Adjustment->Ref,
                'warehouse_name' => $Adjustment['warehouse']->name,
                'items' => $Adjustment->items,
            ];
        }
        //! added by haroon today quotations
        $today_quotations = [];
        $quotations = Quotation::with('warehouse', 'people', 'currency:id,code')
            ->whereNull('deleted_at', )
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                $query->where('warehouse_id', $warehouse_id);
            })->whereDate('date', $date)
            ->get();

        foreach ($quotations as $Adjustment) {
            $formatedDate = DateFormatter::format($Adjustment->date);

            $today_quotations[] = [
                'id' => $Adjustment->id,
                'date' => $formatedDate,
                'Ref' => $Adjustment->Ref,
                'warehouse_name' => $Adjustment['warehouse']->name,
                'statut' => $Adjustment->statut,
                'customer_name' => $Adjustment['people']->name,
                'GrandTotal' => $Adjustment->GrandTotal . ' ' . $Adjustment['currency']->code,
            ];
        }

 
        $sale_payments = PeopleStatement::with('currency')
            ->whereNull('deleted_at')
            ->where('type', 'sale_payment')
            ->whereDate('date', $date)
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                $query->where('warehouse_id', $warehouse_id);
            })
            ->get();

        $totalSalePaymentsInDifferentCurrencies = $sale_payments
            ->groupBy('currency_id')
            ->map(function ($payments, $currencyId) {
                $amount = $payments->sum('amount');
                $code = optional($payments->first()->currency)->code;
                return $code . ' ' . number_format($amount, 2);
            })
            ->implode(' | ');



        $sale_reuturn_payments = PeopleStatement::with('currency')
            ->whereNull('deleted_at')
            ->where('type', 'sale_return_payment')
            ->whereDate('date', $date)
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                $query->where('warehouse_id', $warehouse_id);
            })
            ->get();

        $totalSaleReturnPaymentsInDifferentCurrencies = $sale_reuturn_payments
            ->groupBy('currency_id')
            ->map(function ($payments, $currencyId) {
                $amount = $payments->sum('amount');
                $code = optional($payments->first()->currency)->code;
                return $code . ' ' . number_format($amount, 2);
            })
            ->implode(' | ');

        $purchase_payments = PeopleStatement::with('currency')
            ->whereNull('deleted_at')
            ->where('type', 'purchase_payment')
            ->whereDate('date', $date)
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                $query->where('warehouse_id', $warehouse_id);
            })
            ->get();

        $totalPurchasePaymentsInDifferentCurrencies = $purchase_payments
            ->groupBy('currency_id')
            ->map(function ($payments, $currencyId) {
                $amount = $payments->sum('amount');
                $code = optional($payments->first()->currency)->code;
                return $code . ' ' . number_format($amount, 2);
            })
            ->implode(' | ');

        $purchase_return_payments = PeopleStatement::with('currency')
            ->whereNull('deleted_at')
            ->where('type', 'purchase_return_payment')
            ->whereDate('date', $date)
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                $query->where('warehouse_id', $warehouse_id);
            })
            ->get();

        $totalPurchaseReturnPaymentsInDifferentCurrencies = $purchase_return_payments
            ->groupBy('currency_id')
            ->map(function ($payments, $currencyId) {
                $amount = $payments->sum('amount');
                $code = optional($payments->first()->currency)->code;
                return $code . ' ' . number_format($amount, 2);
            })
            ->implode(' | ');

        $payment_sent = PeopleStatement::with('currency')
            ->whereNull('deleted_at')
            ->where('debit_or_credit', 'PayMoney')
            ->where('transaction_type', 'payment')
            ->whereDate('date', $date)
            ->get();

        $totalPaymentSentInDifferentCurrencies = $payment_sent
            ->groupBy('currency_id')
            ->map(function ($payments, $currencyId) {
                $amount = $payments->sum('amount');
                $code = optional($payments->first()->currency)->code;
                return $code . ' ' . number_format($amount, 2);
            })
            ->implode(' | ');



        $payment_received = PeopleStatement::with('currency')
            ->whereNull('deleted_at')
            ->where('debit_or_credit', 'ReceiveMoney')
            ->where('transaction_type','payment')
            ->whereDate('date', $date)
            ->get();

        $totalPaymentReceivedInDifferentCurrencies = $payment_received
            ->groupBy('currency_id')
            ->map(function ($payments, $currencyId) {
                $amount = $payments->sum('amount');
                $code = optional($payments->first()->currency)->code;
                return $code . ' ' . number_format($amount, 2);
            })
            ->implode(' | ');

        //*today dakhl
        $todayDakhlInDifferentCurrencies = [];

  

       
        $todayDakhlInDifferentCurrenciesFormatted = [];
        foreach ($todayDakhlInDifferentCurrencies as $currency_id => $amount) {
            $currencyCode = CurrencyService::getStoredCurrency($currency_id);
            $roundedAmount = round($amount, 2);
            $todayDakhlInDifferentCurrenciesFormatted[] = "{$roundedAmount}{$currencyCode}";
        }

        //! totday profit
        $raw_sales_data = Sale::whereNull('sales.deleted_at')
            ->whereDate('sales.date', $date)
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                return $query->where('warehouse_id', '=', $warehouse_id);
            })
            ->select(DB::raw('SUM(GrandTotal  / rate) as total'))
            ->first();

        $total_sales = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_sales_data->total) ?? 0;

        // Calculate today's sales returns
        $raw_sales_return_data = SaleReturn::whereNull('sale_returns.deleted_at')
            ->whereDate('sale_returns.date', $date)
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                return $query->where('warehouse_id', '=', $warehouse_id);
            })
            ->select(DB::raw('SUM(GrandTotal  / rate) as total'))
            ->first();

        $total_sales_return = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_sales_return_data->total) ?? 0;

        // Calculate today's expenses
        $raw_expenses_data = Expense::whereNull('expenses.deleted_at')
            ->whereDate('expenses.date', $date)
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                return $query->where('warehouse_id', '=', $warehouse_id);
            })
            ->select(DB::raw('SUM(expenses.amount  / rate) as total'))
            ->first();

        $total_expenses = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_expenses_data->total) ?? 0;


        $raw_salary = PeopleStatement::whereNull('deleted_at')
            ->where('type', 'GeneratePayslip')
            ->whereDate('date', $date)
            ->when($warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->select(
                DB::raw('SUM(amount  / rate) as total'),

                DB::raw('COUNT(*) as record_count')
            )
            ->first();
        $total_salary = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_salary->total) ?? 0;
        // Calculate today's shipment costs
        $raw_sale_shipping_data = Sale::whereNull('sales.deleted_at')
            ->whereDate('sales.date', $date)
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                return $query->where('warehouse_id', '=', $warehouse_id);
            })
            ->select(DB::raw('SUM(shipping  / rate) as total'))
            ->first();

        $total_shipping = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_sale_shipping_data->total) ?? 0;

        $raw_purchase_shiping_datas = ShippmentCost::whereDate('date', $date)
            ->when($warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM(amount  / rate) as total'),

                DB::raw('COUNT(*) as record_count')
            )
            ->first();
        $total_shippment_purchase = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_purchase_shiping_datas->total) ?? 0;

        // Calculate average cost of goods sold (COGS) for today
        $cogs_average_data = $this->calcAverageCost($date);


        $profit_average_cost = $total_sales - $total_shippment_purchase - $total_salary - $total_sales_return - $total_expenses - $cogs_average_data['cog_of_goods'] + $cogs_average_data['cog_of_goods_sales_return'];


        $calcualteTodayProfit = SaleDetail::join('sales', 'sales.id', '=', 'sale_details.sale_id')
            ->where(function ($query) {
                $query->where('sale_details.is_service', false)
                    ->orWhereNull('sale_details.is_service');
            })
            ->whereNull('sales.deleted_at')
            ->whereDate('sales.date', $date)
            ->select('sale_details.currency_id', 'sale_details.profit', 'sale_details.total_cost')
            ->when($warehouse_id, function ($query, $warehouseId) {
                return $query->where('sales.warehouse_id', '=', $warehouseId);
            })
            ->get();

        $calculateTodayLoss = SaleReturnDetails::join('sale_returns', 'sale_returns.id', '=', 'sale_return_details.sale_return_id')

            ->whereNull('sale_returns.deleted_at')
            ->whereDate('sale_returns.date', $date)
            ->select('sale_return_details.currency_id', 'sale_return_details.total_loss')
            ->when($warehouse_id, function ($query, $warehouseId) {
                return $query->where('sale_returns.warehouse_id', '=', $warehouseId);
            })
            ->get();

        $totalProfitInBaseCurrrency = 0;
        $totalCostInBaseCurrrency = 0;
        $totalProfit = 0;
        foreach ($calcualteTodayProfit as $sale_detail) {
            $convertedProfit = CurrencyService::convertfromBillCurrencyToBaseCurrency($sale_detail->profit, $sale_detail->currency_id);
            $convertedTotalCost = CurrencyService::convertfromBillCurrencyToBaseCurrency($sale_detail->total_cost, $sale_detail->currency_id);
            $totalProfitInBaseCurrrency += $convertedProfit;
            $totalCostInBaseCurrrency += $convertedTotalCost;
        }
        $totalProfit = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($totalProfitInBaseCurrrency);
        $totalCost = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($totalCostInBaseCurrrency);

        $totalCostReturnInBaseCurrrency = 0;
        $totalLoss = 0;
        if (!empty($calculateTodayLoss)) {
            foreach ($calculateTodayLoss as $sale_return_detail) {
                $convertedLoss = CurrencyService::convertfromBillCurrencyToBaseCurrency($sale_return_detail->total_loss, $sale_return_detail->currency_id);
                $totalCostReturnInBaseCurrrency += $convertedLoss;
            }
            $totalLoss = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($totalCostReturnInBaseCurrrency);
        }



        // Append today's profit to the data array
        $today_profit = number_format($totalProfit - $totalLoss, 2) ?? 0;



        $default_currency_code = Currency::where('default_currency', true)->value('code');

        return response()->json([
            'warehouses' => Warehouse::whereNull('deleted_at')->select('id', 'name')->get(),
            'today_payments'  => $todays_payments,
            'today_sales' => $today_sales,
            'today_profit' => $today_profit . ' ' . $default_currency_code,
            'total_sale_payments' => $totalSalePaymentsInDifferentCurrencies,
            'toal_purchase_payments' => $totalPurchasePaymentsInDifferentCurrencies,
            'total_payment_send' => $totalPaymentSentInDifferentCurrencies,
            'total_payment_received' => $totalPaymentReceivedInDifferentCurrencies,
            'today_sale_returns' => $today_sale_returns,
            'today_purchases' => $today_purchases,
            'today_purchase_returns' => $today_purchase_returns,
            'today_expenses' => $today_expenses,
            'today_money_account_transfers' => $money_account_transfers,
            'today_transfers' => $today_transfers,
            'today_adjustments' => $today_adjustments,
            'today_quotations' => $today_quotations,
            'today_dakhl' => $today_total_money_account_string,
            'today_total_sales' => !empty($totalSalesInDifferentCurrenciesFormatted) ? implode(' | ', $totalSalesInDifferentCurrenciesFormatted) : '',
            'today_total_sale_returns' => !empty($totalSaleReturnsInDifferentCurrenciesFormatted) ? implode(' | ', $totalSaleReturnsInDifferentCurrenciesFormatted) : '',
            'today_total_purchases' => !empty($totalPurchaseInDifferentCurrenciesFormatted) ? implode(' | ', $totalPurchaseInDifferentCurrenciesFormatted) : '',
            'today_total_purchase_returns' => !empty($totalPurchaseReturnsInDifferentCurrenciesFormatted) ? implode(' | ', $totalPurchaseReturnsInDifferentCurrenciesFormatted) : '',
            'today_total_expenses' => !empty($totalExpensesInDifferentCurrenciesFormatted) ? implode(' | ', $totalExpensesInDifferentCurrenciesFormatted) : '',
            'today_total_transfers' => !empty($totalTransfersInDifferentCurrenciesFormatted) ? implode(' | ', $totalTransfersInDifferentCurrenciesFormatted) : '',
        ]);


    }

    function calcAverageCost($today)
    {
        $products = SaleDetail::join('sales', 'sales.id', '=', 'sale_details.sale_id')
            ->where('sale_details.is_service', false)
            ->whereDate('sale_details.date', $today)
            ->select('sale_details.product_id', 'sale_details.product_variant_id')
            ->when(request()->warehouse_id, function ($query, $warehouseId) {
                return $query->where('sales.warehouse_id', '=', $warehouseId);
            })
            ->distinct()->get();

        $sold_product_average_cost = 0;
        $profit_net_using_average_cost = 0;
        $cog_of_goods = 0;
        $cog_of_goods_sales_return = 0;

        foreach ($products as $product) {
            $isVariant = $product->product_variant_id ? true : false;

            $productId = $product['product_id'];
            $productVariantId = $isVariant ? $product['product_variant_id'] : null;
            Log::info('Processing product ID', ['product_id' => $productId, 'variant_id' => $productVariantId]);


            $purchase = PurchaseDetail::whereNull('deleted_at')
                ->where('product_id', $productId)
                ->when($isVariant, function ($query) use ($productVariantId) {
                    return $query->where('product_variant_id', $productVariantId);
                })
                ->join('purchases', 'purchases.id', '=', 'purchase_details.purchase_id')
                ->orderBy('purchases.date', 'asc')
                ->select(
                    'purchase_details.product_id',
                    'purchase_details.product_variant_id',
                    'purchase_details.currency_id as currency_id',
                    'purchase_unit_id as unit_id',
                    DB::raw('SUM(purchase_details.net_cost_in_base_currency * purchase_details.quantity) as amount'),
                    DB::raw('SUM(purchase_details.quantity) as quantity'),
                    DB::raw('COUNT(*) as count')
                )
                ->when(request()->warehouse_id, function ($query, $warehouseId) {
                    return $query->where('purchases.warehouse_id', '=', $warehouseId);
                })
                ->groupBy('purchase_details.product_id', 'purchase_details.warehouse_id', 'purchase_details.product_variant_id')
                ->first();

            Log::info('purchases', [$purchase]);

            if ($purchase && $purchase->quantity > 0) {
                $purchased_product_avg_cost = $purchase->amount / $purchase->quantity;
            } else {
                $purchased_product_avg_cost = 0; // Default value if no purchase data is found
            }

            Log::info('Average purchase cost', [$purchased_product_avg_cost]);

            $transfers = TransferDetail::where('product_id', $productId)
                ->whereDate('transfers.date', $today)

                ->join('transfers', 'transfers.id', '=', 'transfer_details.transfer_id')
                ->orderBy('transfers.date', 'asc')
                ->select(
                    'transfer_details.quantity as quantity',
                    'transfer_details.currency_id as currency_id',
                    'purchase_unit_id as unit_id',
                    DB::raw('SUM(transfer_details.cost * transfer_details.quantity) as amount'),
                    DB::raw('SUM(transfer_details.quantity) as quantity'),
                    DB::raw('COUNT(*) as count')
                )
                ->when(request()->warehouse_id, function ($query, $warehouseId) {
                    return $query->where('transfers.to_warehouse_id', '=', $warehouseId);
                })
                ->groupBy('transfer_details.currency_id')
                ->get();

            $totalQuantitySolds = SaleDetail::join('sales', 'sales.id', '=', 'sale_details.sale_id')
                ->where('sale_details.product_id', $productId)
                ->when($isVariant, function ($query) use ($productVariantId) {
                    return $query->where('sale_details.product_variant_id', $productVariantId);
                })
                ->whereDate('sale_details.date', $today)
                ->when(request()->warehouse_id, function ($query, $warehouseId) {
                    return $query->where('sales.warehouse_id', '=', $warehouseId);
                })
                ->select(
                    'sale_unit_id as unit_id',
                    'sale_details.currency_id as currency_id',
                    DB::raw('SUM(quantity) as quantity'),
                    DB::raw('SUM(sale_details.price) as amount'),
                    DB::raw('COUNT(*) as count')
                )
                ->groupBy('sale_unit_id', 'sale_details.price', 'sale_details.currency_id')
                ->get();

            $data = ProductService::unitSaleCheckProfit($totalQuantitySolds, $productId, true)['data'];

            $totalSoldsPrice = $data['amount'];
            $totalSoldsQuantity = $data['totalQuantity'];
            $count = $data['count'];
            Log::info('totalSoldsPrice', [$totalSoldsPrice]);
            Log::info('totalSoldsQuantity', [$totalSoldsQuantity]);
            Log::info('count', [$count]);

            $totalQuantitySoldReturns = SaleReturnDetails::join('sale_returns', 'sale_returns.id', '=', 'sale_return_details.sale_return_id')
                ->where('sale_return_details.product_id', $productId)
                ->when($isVariant, function ($query) use ($productVariantId) {
                    return $query->where('sale_return_details.product_variant_id', $productVariantId);
                })
                ->whereDate('sale_returns.date', $today)
                ->when(request()->warehouse_id, function ($query, $warehouseId) {
                    return $query->where('sale_returns.warehouse_id', '=', $warehouseId);
                })
                ->select(
                    'sale_unit_id as unit_id',
                    'sale_return_details.currency_id as currency_id',
                    DB::raw('SUM(quantity) as quantity'),
                    DB::raw('SUM(sale_return_details.price) as amount'),
                    DB::raw('COUNT(*) as count')
                )
                ->groupBy('sale_unit_id', 'sale_return_details.price', 'sale_return_details.currency_id')
                ->get();

            $data_sales_return = ProductService::unitSaleCheckProfit($totalQuantitySoldReturns, $productId, true)['data'];
            $totalSoldsReturnPrice = $data_sales_return['amount'];
            $totalSoldsReturnQuantity = $data_sales_return['totalQuantity'];
            $countReturn = $data_sales_return['count'];

            if ($count > 0) {
                $sold_product_average_cost += round(($totalSoldsPrice / $count), 2);
            }

            $profit_net_using_average_cost += ($sold_product_average_cost - $purchased_product_avg_cost);
            $cog_of_goods += ($totalSoldsQuantity * $purchased_product_avg_cost);
            $cog_of_goods_sales_return += ($totalSoldsReturnQuantity * $purchased_product_avg_cost);
        }
        $cog_of_goods = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($cog_of_goods) ?? 0;
        $cog_of_goods_sales_return = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($cog_of_goods_sales_return) ?? 0;
        $profit_net_using_average_cost = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($profit_net_using_average_cost) ?? 0;

        return [
            'cog_of_goods' => $cog_of_goods,
            'profit_net_using_average_cost' => $profit_net_using_average_cost,
            'cog_of_goods_sales_return' => $cog_of_goods_sales_return,
        ];
    }
}