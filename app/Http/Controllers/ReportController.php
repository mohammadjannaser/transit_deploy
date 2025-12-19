<?php

namespace App\Http\Controllers;

use DB;
use Mpdf\Mpdf;
use App\Models\Role;
use App\Models\Sale;
use App\Models\Unit;
use App\Models\User;
use App\Models\People;
use App\utils\helpers;
use App\Enum\ComboType;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Currency;
use App\Models\Purchase;
use App\Models\Transfer;
use App\Models\Quotation;
use App\Models\Warehouse;
use App\Models\Adjustment;
use App\Models\SaleDetail;
use App\Models\SaleReturn;
use App\Models\MoneyAccount;
use Illuminate\Http\Request;
use App\Models\MoneyExchange;
use App\Models\PeopleAccount;
use App\Models\ShippmentCost;
use App\Models\UserWarehouse;
use App\Models\ExpenseProduct;
use App\Models\ProductVariant;
use App\Models\PurchaseDetail;
use App\Models\PurchaseReturn;
use App\Models\TransferDetail;
use App\Models\BillableExpense;
use App\Models\ExpenseCategory;
use App\Models\PeopleStatement;
use App\Models\QuotationDetail;
use App\Services\DateFormatter;
use App\Services\ReportService;
use App\Models\AdjustmentDetail;
use App\Services\ProductService;
use App\Models\product_warehouse;
use App\Models\SaleReturnDetails;
use App\Services\CurrencyService;
use App\Models\WarehouseStatement;
use App\Models\ProductUniqueNumber;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\BillableExpenseDetail;
use App\Models\MoneyAccountStatement;
use App\Models\PurchaseReturnDetails;
use App\Http\Requests\PaginateRequest;
use App\Models\ProductUniqueNumberOperation;

use App\Services\UserAccountWarehouseService;
use App\Http\Resources\PeopleStatementResource;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Resources\UniqueIdentifierResource;
use App\Http\Resources\WarehouseStatementResource;
use App\Http\Resources\MoneyAccountStatementResource;

class ReportController extends BaseController
{
    //----------- Get Last 5 Sales --------------\\

    public function Get_last_Sales()
    {
        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $Sales = Sale::with('details', 'people')->whereNull('deleted_at')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();


        foreach ($Sales as $Sale) {

            $item['Ref'] = $Sale['Ref'];
            $item['statut'] = $Sale['statut'];
            $item['client_name'] = $Sale['people']['name'];
            $item['GrandTotal'] = number_format(CurrencyService::getCurrency($Sale['GrandTotal'], $Sale['currency_id']), 2);


            $data[] = $item;
        }

        return response()->json($data);
    }
    //----------------- User Report -----------------------\\

    public function user_report($id)
    {
        $deleted_sales = [];
        $sales = Sale::with('details', 'people', 'warehouse', 'currency')
            ->whereNotNull('deleted_at')
            ->where('user_id', $id)
            ->orderByDesc('id')
            ->get();
        foreach ($sales as $sale) {
            $currency_code = Currency::find($sale->currency_id)->code;
            $deleted_sales[] = [
                'id' => $sale->id,
                'Ref' => $sale->Ref,
                'statut' => $sale->statut,
                'client_name' => $sale->people->name ?? 'NA',
                'warehouse_name' => $sale->warehouse->name,
                'GrandTotal' => number_format($sale->GrandTotal, 2, ) . ' ' . $currency_code,

            ];
        }
        $deleted_purchases = [];
        $purchases = Purchase::with('details', 'people', 'warehouse', 'currency')
            ->whereNotNull('deleted_at')
            ->where('user_id', $id)
            ->orderByDesc('id')
            ->get();
        foreach ($purchases as $purchase) {
            $currency_code = Currency::find($purchase->currency_id)->code;
            $deleted_purchases[] = [
                'Ref' => $purchase->Ref,
                'id' => $purchase->id,
                'statut' => $purchase->statut,
                'provider_name' => $purchase->people->name ?? 'NA',
                'warehouse_name' => $purchase->warehouse->name,
                'GrandTotal' => number_format($purchase->GrandTotal, 2, ) . ' ' . $currency_code,

            ];
        }



        $expenses = [];
        $expenses = DB::table('expenses')
            ->join('currencies', 'currencies.id', '=', 'expenses.currency_id')
            ->join('expense_categories', 'expenses.expense_category_id', '=', 'expense_categories.id')
            ->whereNotNull('expenses.deleted_at')
            ->where('expenses.user_id', $id)
            ->select('expenses.amount', 'expenses.currency_id', 'expense_categories.name', 'currencies.code')
            ->get();


        $response = [
            'deleted_sales' => $deleted_sales,
            'deleted_purchases' => $deleted_purchases,
            'deleted_expenses' => $expenses,
        ];
        return response()->json(['data' => $response]);
    }
    public function Client_Report_detail(Request $request, $id)
    {
        // $this->authorizeForUser($request->user('api'), 'customer_profile', People::class);

        $client = People::whereNull('deleted_at')->findOrFail($id);

        $count_sales = DB::table('sales')
            ->whereNull('deleted_at')
            ->where('people_id', $id)
            ->count();
        $count_purchses = DB::table('purchases')
            ->whereNull('deleted_at')
            ->where('people_id', $id)
            ->count();

        $totalSalesAmount = DB::table('sales')
            ->join('currencies', 'currencies.id', '=', 'sales.currency_id')
            ->selectRaw('sales.currency_id, currencies.code, SUM(GrandTotal) as total_amount')
            ->whereNull('sales.deleted_at')
            ->where('people_id', $client->id)
            ->groupBy('currency_id')
            ->get();

        $total_amount_currency = $totalSalesAmount->map(function ($item) {
            return number_format($item->total_amount, 2) . ' ' . $item->code;
        })->implode(' | ');

        $totalPurchasesAmount = DB::table('purchases')
            ->join('currencies', 'currencies.id', '=', 'purchases.currency_id')
            ->selectRaw('purchases.currency_id, currencies.code, SUM(GrandTotal) as total_amount')
            ->whereNull('purchases.deleted_at')
            ->where('people_id', $client->id)
            ->groupBy('currency_id')
            ->get();

        $total_amount_currency_purchase = $totalPurchasesAmount->map(function ($item) {
            return number_format($item->total_amount, 2) . ' ' . $item->code;
        })->implode(' | ');


        $customerAccounts = PeopleAccount::where('people_id', $id)  ->with('currency') ->get();

        $peopleStatementsDeposit = PeopleStatement::where('people_id', $id)->where('debit_or_credit', 'PayMoney')->get();

        $peopleStatemntsWithdraw = PeopleStatement::where('people_id', $id)->where('debit_or_credit', 'ReceiveMoney')->get();


        $balances = $customerAccounts->map(function ($account) {
            return number_format($account->amount, 2) . $account->currency->code;
        })->implode('|');

        $balances = $customerAccounts->map(function ($account) {
            return number_format($account->amount, 2) . $account->currency->code;
        })->implode('|');


        $totalDepositsByCurrency = $peopleStatementsDeposit->groupBy('currency_id')->map(function ($statements, $currencyId) {
            $totalAmount = $statements->sum('amount');
            $currencyCode = $statements->first()->currency->code;
            return number_format($totalAmount, 2) . $currencyCode;
        });
        $totalDeposits = $totalDepositsByCurrency->implode('|');

        $totalWithdrawsByCurrency = $peopleStatemntsWithdraw->groupBy('currency_id')->map(function ($statements, $currencyId) {
            $totalAmount = $statements->sum('amount');
            $currencyCode = $statements->first()->currency->code;
            return number_format($totalAmount, 2) . $currencyCode;
        });
        $totalWithdraws = $totalWithdrawsByCurrency->implode('|');


        return response()->json([
            'report' => [
                'total_sales' => $count_sales,
                'total_purchases' => $count_purchses,
                'total_amount' => $total_amount_currency,
                'total_amount_purchase' => $total_amount_currency_purchase,
                'client_name' => $client->name,
                'client_address' => $client->address,
                'client_email' => $client->email,
                'client_phone' => $client->phone,
                'balance' => $balances,
                'totalDeposits' => $totalDeposits,
                'totalWithdraws' => $totalWithdraws,
                'currencies' => Currency::whereNull('deleted_at')->get()

            ]
        ]);
    }

    //-------------------- Get Sales By Clients -------------\\
    

    public function Sales_Client(request $request)
    {

        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $sales = Sale::whereNull('deleted_at')->with('people', 'warehouse')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->where('people_id', $request->id)->filter($request);


        $totalRows = $sales->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $sales = $sales->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        $saleIds = $sales->pluck('id');
        $details = [];

        $saleDetails = SaleDetail::whereIn('sale_id', $saleIds)->where('combo_type','!=',ComboType::COMBO_MAIN)->get();
        foreach ($saleDetails as $detail) {

            //check if detail has sale_unit_id Or Null
            if ($detail->sale_unit_id !== null) {
                $unit = Unit::where('id', $detail->sale_unit_id)->first();
            } else {
                $product_unit_sale_id = Product::with('unitSale')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
            }

            if ($detail->product_variant_id) {

                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $data['code'] = $productsVariants->name . '-' . $detail['product']['code'];
            } else {
                $data['code'] = $detail['product']['code'];
            }

            $data['currency'] = Currency::find($detail->currency_id)->code;
            $data['quantity'] = $detail->quantity;
            $data['total'] = $detail->total;
            $data['name'] = $detail['product']['name'];
            $data['price'] = number_format($detail->price, 2);
            $data['unit_sale'] = $unit->ShortName;

            if ($detail->discount_method == '2') {
                $data['DiscountNet'] = $detail->discount;
            } else {
                $data['DiscountNet'] = $detail->price * $detail->discount / 100;
            }

            $tax_price = $detail->TaxNet * (($detail->price - $data['DiscountNet']) / 100);
            $data['Unit_price'] = $detail->price;
            $data['discount'] = $detail->discount;

            if ($detail->tax_method == '1') {
                $data['Net_price'] = $detail->price - $data['DiscountNet'];
                $data['taxe'] = $tax_price;
            } else {
                $data['Net_price'] = ($detail->price - $data['DiscountNet']) / (($detail->TaxNet / 100) + 1);
                $data['taxe'] = $detail->price - $data['Net_price'] - $data['DiscountNet'];
            }



            $details[] = $data;
        }

        $data = [];
        foreach ($sales as $sale) {
            $payments = PeopleStatement::where('record_id', $sale->id)
                ->where('type', 'sale_payment')
                ->get();
            $paymentInDifferentCurrencies = [];
            foreach ($payments as $payment) {
                $currency_id = $payment->currency_id;
                if (!isset($paymentInDifferentCurrencies[$currency_id])) {
                    $paymentInDifferentCurrencies[$currency_id] = 0;
                }
                $paymentInDifferentCurrencies[$currency_id] += $payment->amount;
            }
            $paymentInDifferentCurrenciesFormatted = [];
            foreach ($paymentInDifferentCurrencies as $currency_id => $amount) {
                $currencyCode = CurrencyService::getStoredCurrency($currency_id);
                $formattedAmount = number_format($amount, 2);
                $paymentInDifferentCurrenciesFormatted[] = "{$formattedAmount}{$currencyCode}";
            }
            $formatedDate = DateFormatter::format($sale->date);
            $item['id'] = $sale->id;
            $item['date'] = $formatedDate;
            $item['Ref'] = $sale->Ref;
            $item['warehouse_name'] = $sale['warehouse']->name;
            $item['client_name'] = $sale['people']->name;
            $item['statut'] = $sale->statut;
            $item['formattedAmount'] = !empty($paymentInDifferentCurrenciesFormatted) ? implode(' | ', $paymentInDifferentCurrenciesFormatted) : '';
            $item['GrandTotal'] = $sale->GrandTotal . ' ' . CurrencyService::getStoredCurrency($sale->currency_id);
            $item['shipping_status'] = $sale->shipping_status;

            $data[] = $item;
        }
        return response()->json([
            'totalRows' => $totalRows,
            'sales' => $data,
            'saleDetails' => $details,
        ]);
    }



    //! client statement
    public function generateStatementWithBalanceCustomer(Request $request, $id)
    {
        $method      = $request->input('limit', 0) != -1 ? 'paginate' : 'get';
        $methodValue = $request->input('limit', 0) != -1 ? $request->get('limit', 10) : '*';

        $statements = PeopleStatement::with('currency', 'user', 'peopleAccount', 'people')
            ->filter($request)
            ->orderBy('created_at', 'desc') // primary
            ->orderBy('id', 'desc');        // secondary to ensure correct order

        $statements = $statements->$method($methodValue);

        $user_auth = auth()->user();
        $moneyAccounts = UserAccountWarehouseService::getMoneyAccounts($user_auth);

        $response =  PeopleStatementResource::collection($statements)
            ->additional(['moneyAccounts' => $moneyAccounts]);

            // dd($response);
        return $response;
    }


    public function generateStatementWithBalanceCustomerold(Request $request, $id)
    {
        $search = $request->search;
        $limit = $request->limit;
        $people_id = $request->people_id;
        $customer_account = $request->people_account;
        $currentPage = $request->input('page', 1 );
    

        $databaseTransactions = PeopleStatement::where('people_id', $id)
            ->with(['currency', 'peopleAccount'])
            ->when($search, function ($query) use ($search) {
                $query->where('type', 'like', '%' . $search . '%')
                    ->orWhere('debit_or_credit', 'like', '%' . $search . '%');
            })
            ->when($people_id, function ($query) use ($people_id) {
                $query->where('people_id', 'like', '%' . $people_id . '%');
            })
            ->when($customer_account, function ($query) use ($customer_account) {
                $query->where('people_account_id', $customer_account);
            })
            ->orderBy('id','desc');

        $transactions = collect();

        

        $databaseTransactions->each(function ($transaction) use ($transactions) {
            $amount = $transaction->amount ?? 0;
            $formatedDate = DateFormatter::format($transaction->date);

            $people = People::find($transaction->people_id);

            $transactions->push([
                'id' => $transaction->id,
                'people_account_id' => $transaction->people_account_id,
                'account_id' => $transaction->money_account_id,
                'people_id' => $transaction->people_id,
                'date' => $transaction->date,
                'formatedDate' => $formatedDate,
                'type' => $transaction->type,
                'currency_id' => $transaction->currency_id,
                'amount'    => $transaction->currency->code . ' ' . $amount,
                'balance'   => $transaction->currency->code . ' ' . $transaction->balance,
                'only_amount' => number_format($transaction->amount, 2),
                'rate' => $transaction->currency->rate,
                'debit_or_credit' => $transaction->debit_or_credit,
                'ref' => $transaction->ref,
                'description' => $transaction->description,
                'currency' => $transaction->currency,
                'people' => $people,
                'previous_due' => $this->previousDue($amount,$transaction->currency_id,$transaction->people_id),
                'total_balance' => $people->balance(),
                'moneyAccount' => MoneyAccount::where('id', $transaction->money_account_id)->first(),
                'stakeholderAccount' => PeopleAccount::where('id', $transaction->people_account_id)->first(),
            ]);
        });


        $totalRows = $transactions->count();
        $sortedTransactions = $transactions->sortByDesc('id')->values();
        $limit = $limit ?? 15;
        if ($limit == "-1") {
            $limit = $totalRows;
        }
       
        $paginatedTransactions = new LengthAwarePaginator(
            $sortedTransactions->forPage($currentPage, $limit),
            $totalRows,
            $limit,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

      
        $user_auth = auth()->user();

        $moneyAccounts = UserAccountWarehouseService::getMoneyAccounts($user_auth);

        return response()->json([
            'statement' => $paginatedTransactions, // Paginated and transformed data
            'moneyAccounts' => $moneyAccounts,
            'totalRows' => $totalRows,
        ]);
    }



    public function previousDue($paid,$currency_id,$people_id)
    {
        $peopleAccounts = PeopleAccount::where('people_id', $people_id)->with('currency')->get();

        return $peopleAccounts->map(function ($account) use ($paid, $currency_id) {

            if(isset($currency_id) && $account->currency_id == $currency_id){

                return $account->currency->code . ' ' . round($account->amount + $paid , 2);
            }

            // return $account->currency->code . ' ' . round($account->amount, 2);

        })->filter()->implode('|');

    }

    public function generateStatementWithBalanceMoneyAccount(Request $request)
    {

        $perPage = $request->input('per_page');
        $id = $request->input('id');
        $query = MoneyAccountStatement::where('money_account_id',$id)->with(['currency', 'moneyAccount']);
        $moneyAccountStatements = $perPage && $perPage != -1 ? $query->latest()->paginate($perPage) : $query->latest()->get();
        $response = MoneyAccountStatementResource::collection($moneyAccountStatements);
        return $response;

    }
    public function productWarehouseStatement(Request $request)
    {
        $product_id = $request->id;
        $perPage = $request->limit;
        $transactions = collect();

        // Fetch the product unit
        $productUnit = Product::find($product_id)->unit;

        $statements = WarehouseStatement::with('currency:id,code', 'unit:id,ShortName,operator,operator_value', 'warehouse:id,name')
            ->where('product_id', $product_id)->orderBy('date')->get();

        $statements->each(function ($transaction) use ($transactions) {
            $formatedDate = DateFormatter::format($transaction->date);
            $ref = DB::table($transaction->type . 's')->where('id', $transaction->record_id)->value('Ref');
            $transactions->push([
                'id' => $transaction->id,
                'date' => $formatedDate,
                'type' => $transaction->type,
                'value' => $transaction->value,
                'currency_id' => $transaction->currency_id,
                'quantity' => number_format($transaction->quantity, 2),
                'unit_id' => $transaction->unit_id,
                'add_or_sub' => $transaction->add_or_sub,
                'description' => $transaction->description,
                'currency' => $transaction->currency->code,
                'unit' => $transaction->unit->ShortName,
                'operator' => $transaction->unit->operator,
                'operator_value' => $transaction->unit->operator_value,
                'warehouse_name' => $transaction->warehouse->name,
                'Ref' => $ref,
            ]);
        });

        $totalRows = $transactions->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $sortedTransactions = $transactions->sortBy('date')->values();
        $currentPage = request('page', 1);
        $paginatedTransactions = new LengthAwarePaginator(
            $sortedTransactions->forPage($currentPage, $perPage),
            $totalRows,
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        $runningBalances = [];

        $paginatedTransactions->transform(function ($transaction) use (&$runningBalances, $productUnit) {
            $unitId = $transaction['unit_id'];
            $amountValue = (float) $transaction['quantity'];

            // Log transaction details
            Log::info('Processing transaction', [
                'transaction_id' => $transaction['id'],
                'amountValue' => $amountValue,
                'operator' => $transaction['operator'],
                'operator_value' => $transaction['operator_value'],
                'add_or_sub' => $transaction['add_or_sub']
            ]);

            // Convert the transaction quantity to the product base unit
            if ($transaction['operator'] === '*') {
                $convertedQuantity = $amountValue * (float) $transaction['operator_value'];
            } elseif ($transaction['operator'] === '/') {
                $convertedQuantity = $amountValue / (float) $transaction['operator_value'];
            } else {
                $convertedQuantity = $amountValue;
            }

            // Log converted quantity
            Log::info('Converted quantity', [
                'transaction_id' => $transaction['id'],
                'convertedQuantity' => $convertedQuantity
            ]);

            if (!isset($runningBalances[$unitId])) {
                $runningBalances[$unitId] = 0;
            }

            if ($transaction['add_or_sub'] === 'add') {
                $runningBalances[$unitId] += $convertedQuantity;
            } elseif ($transaction['add_or_sub'] === 'sub') {
                $runningBalances[$unitId] -= $convertedQuantity;
            }

            // Log running balances
            Log::info('Running balance', [
                'transaction_id' => $transaction['id'],
                'runningBalance' => $runningBalances[$unitId]
            ]);

            $balanceWithCode = number_format($runningBalances[$unitId], 2) . ' ' . $productUnit->ShortName;

            $transaction['balance'] = $balanceWithCode;
            return $transaction;
        });

        return response()->json([
            'data' => $paginatedTransactions,
            'totalRows' => $totalRows,
        ]);
    }
    public function moneyAccountStatementReport(Request $request)
    {
        $perPage = $request->limit;
        $from = $request->from;
        $to = $request->to;
        $account_id = $request->account;

        $statements = MoneyAccountStatement::with('moneyAccount', 'currency')
            ->when($from, function ($query) use ($from) {
                $query->whereDate('date', '>=', $from);
            })
            ->when($to, function ($query) use ($to) {
                $query->whereDate('date', '<=', $to);
            })
            ->when($account_id, function ($query) use ($account_id) {
                $query->where('money_account_id', $account_id);
            });

        $totalRows = $statements->count();

        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $statements = $statements->latest()->paginate($perPage);
        $moneyAccounts = MoneyAccount::whereNull('deleted_at')
            ->get();

        return MoneyAccountStatementResource::collection($statements)->additional(['totalRows' => $totalRows, 'moneyAccounts' => $moneyAccounts]);
    }

    //-------------------- Get Quotations By Clients -------------\\

    public function Quotations_Client(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'Reports_customers', People::class);
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');
        $data = [];

        $Quotations = Quotation::with('people', 'warehouse')
            ->where('deleted_at', '=', null)
            ->where('people_id', $request->id)
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })->filter($request);

        $totalRows = $Quotations->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $Quotations = $Quotations->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($Quotations as $Quotation) {
            $formatedDate = DateFormatter::format($Quotation->date);

            $item['id'] = $Quotation->id;
            $item['date'] = $formatedDate;
            $item['Ref'] = $Quotation->Ref;
            $item['statut'] = $Quotation->statut;
            $item['warehouse_name'] = $Quotation['warehouse']->name;
            $item['client_name'] = $Quotation['people']->name;
            $item['GrandTotal'] = CurrencyService::getCurrency($Quotation->GrandTotal, $Quotation->currency_id);

            $data[] = $item;
        }

        return response()->json([
            'quotations' => $data,
            'totalRows' => $totalRows,
        ]);
    }

    //-------------------- Get Returns By Client -------------\\

    public function Returns_Client(request $request)
    {
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $data = [];
        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');
        $SaleReturn = SaleReturn::where('deleted_at', '=', null)->with('sale', 'people', 'warehouse')
            ->where('people_id', $request->id)
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })->filter($request);

        $totalRows = $SaleReturn->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $SaleReturn = $SaleReturn->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($SaleReturn as $Sale_Return) {
            $item['id'] = $Sale_Return->id;
            $item['Ref'] = $Sale_Return->Ref;
            $item['statut'] = $Sale_Return->statut;
            $item['client_name'] = $Sale_Return['people']->name;
            $item['sale_ref'] = $Sale_Return['sale'] ? $Sale_Return['sale']->Ref : '---';
            $item['sale_id'] = $Sale_Return['sale'] ? $Sale_Return['sale']->id : NULL;
            $item['warehouse_name'] = $Sale_Return['warehouse']->name;
            $item['GrandTotal'] = $Sale_Return->GrandTotal . ' ' . CurrencyService::getStoredCurrency($Sale_Return->currency_id);
            $data[] = $item;
        }
        return response()->json([
            'totalRows' => $totalRows,
            'returns_customer' => $data,
        ]);
    }


    //------------- Show Report Purchases ----------\\

    public function Report_Purchases(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'ReportPurchases', Purchase::class);

        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;

        $columns = array(
            0 => 'Ref',
            1 => 'statut',
            2 => 'people_id',
            3 => 'payment_statut',
            4 => 'warehouse_id',
        );

        $Purchases = Purchase::select(
            'purchases.*',
            'currencies.code as currency_code'
        )
            ->with('people', 'warehouse')
            ->join('people', 'purchases.people_id', '=', 'people.id')
            ->join('currencies', 'purchases.currency_id', '=', 'currencies.id') // ✅ JOIN here
            ->whereNull('purchases.deleted_at')
            ->whereBetween('purchases.date', [$request->from, $request->to])
            ->filter($request, $columns, ['like', 'like', '=', 'like', '=']);

        $totalRows = $Purchases->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }

        // ✅ Query for totals grouped by currency before fetching purchases
        $amountsInDifferentCurrency = clone $Purchases;
        $amountsInDifferentCurrency = $amountsInDifferentCurrency
            ->select(
                DB::raw('CONCAT(SUM(purchases.GrandTotal), " ", currencies.code) AS totalAmountWithCode'),
                DB::raw('CONCAT(SUM(purchases.paid_amount), " ", currencies.code) AS totalPaidWithCode'),
                DB::raw('CONCAT((SUM(purchases.GrandTotal) - SUM(purchases.paid_amount)), " ", currencies.code) AS totalDueWithCode')
            )
            ->groupBy('purchases.currency_id', 'currencies.code')
            ->get();

        // ✅ Now fetch purchases
        $Purchases = $Purchases
            ->offset($offSet)
            ->limit($perPage)
            ->orderBy('purchases.' . $order, $dir)
            ->get();

        $data = [];
        foreach ($Purchases as $Purchase) {
            $formatedDate = DateFormatter::format($Purchase->date);

            $data[] = [
                'id' => $Purchase->id,
                'date' => $formatedDate,
                'Ref' => $Purchase->Ref,
                'warehouse_name' => $Purchase->warehouse->name,
                'discount' => $Purchase->discount,
                'shipping' => $Purchase->shipping,
                'statut' => $Purchase->statut,
                'provider_name' => $Purchase->people->name,
                'provider_email' => $Purchase->people->email,
                'provider_tele' => $Purchase->people->phone,
                'provider_adr' => $Purchase->people->address,
                'GrandTotal' => $Purchase->GrandTotal . ' ' . $Purchase->currency_code, // ✅ Use currency_code
            ];
        }

        $concatenatedGranTotal = "";
        $concatenatedpaidAmount = "";
        $concatenatedDue = "";

        foreach ($amountsInDifferentCurrency as $item) {
            if (isset($item->totalAmountWithCode)) {
                $concatenatedGranTotal .= $item->totalAmountWithCode . ' | ';
            }
            if (isset($item->totalPaidWithCode)) {
                $concatenatedpaidAmount .= $item->totalPaidWithCode . ' | ';
            }
            if (isset($item->totalDueWithCode)) {
                $concatenatedDue .= $item->totalDueWithCode . ' | ';
            }
        }

        $concatenatedGranTotal = rtrim($concatenatedGranTotal, ' | ');
        $concatenatedpaidAmount = rtrim($concatenatedpaidAmount, ' | ');
        $concatenatedDue = rtrim($concatenatedDue, ' | ');

        $suppliers = People::whereNull('deleted_at')->get(['id', 'name']);

        $user_auth = auth()->user();
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);

        return response()->json([
            'totalRows' => $totalRows,
            'purchases' => $data,
            'suppliers' => $suppliers,
            'warehouses' => $warehouses,
            'totalAmount' => $concatenatedGranTotal,
            'totalDue' => $concatenatedDue,
            'totalPaid' => $concatenatedpaidAmount,
        ]);
    }


    //------------- Show Report SALES -----------\\

    public function Report_Sales(request $request)
    {
        $this->authorizeForUser($request->user('api'), 'Reports_sales', Sale::class);
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;

        $param = array(
            0 => 'like',
            1 => 'like',
            2 => '=',
            3 => 'like',
            4 => '=',
        );
        $columns = array(
            0 => 'Ref',
            1 => 'statut',
            2 => 'client_id',
            3 => 'payment_statut',
            4 => 'warehouse_id',
        );

        $data = [];

        $SalesQuery = Sale::select('sales.*')
            ->with('people', 'warehouse')
            ->join('people', 'sales.people_id', '=', 'people.id')
            ->whereNull('sales.deleted_at')
            ->whereBetween('sales.date', [$request->from, $request->to])
            ->filter($request, $columns, $param);

        $totalRows = $SalesQuery->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $Sales = $SalesQuery->offset($offSet)
            ->limit($perPage)
            ->orderBy('sales.' . $order, $dir)
            ->get();

        foreach ($Sales as $Sale) {
            $payments = PeopleStatement::where('record_id', $Sale->id)
                ->where('type', 'sale_payment')
                ->get();
            $paymentInDifferentCurrencies = [];
            foreach ($payments as $payment) {
                $currency_id = $payment->currency_id;
                if (!isset($paymentInDifferentCurrencies[$currency_id])) {
                    $paymentInDifferentCurrencies[$currency_id] = 0;
                }
                $paymentInDifferentCurrencies[$currency_id] += $payment->amount;
            }
            $paymentInDifferentCurrenciesFormatted = [];
            foreach ($paymentInDifferentCurrencies as $currency_id => $amount) {
                $currencyCode = CurrencyService::getStoredCurrency($currency_id);
                $formattedAmount = number_format($amount, 2);
                $paymentInDifferentCurrenciesFormatted[] = "{$formattedAmount}{$currencyCode}";
            }
            $formatedDate = DateFormatter::format($Sale['date']);

            $item['id'] = $Sale['id'];
            $item['date'] = $formatedDate;
            $item['Ref'] = $Sale['Ref'];
            $item['statut'] = $Sale['statut'];
            $item['discount'] = $Sale['discount'];
            $item['shipping'] = $Sale['shipping'];
            $item['warehouse_name'] = $Sale['warehouse']['name'];
            $item['client_name'] = $Sale['people']['name'];
            $item['client_email'] = $Sale['people']['email'];
            $item['client_tele'] = $Sale['people']['phone'];
            $item['client_adr'] = $Sale['people']['address'];
            $item['formattedAmount'] = !empty($paymentInDifferentCurrenciesFormatted) ? implode(' | ', $paymentInDifferentCurrenciesFormatted) : '';

            $item['GrandTotal'] = $Sale['GrandTotal'] . ' ' . CurrencyService::getStoredCurrency($Sale->currency_id);


            $data[] = $item;
        }

        $amountsInDifferentCurrency = Sale::join('currencies', 'sales.currency_id', '=', 'currencies.id')
            ->whereNull('sales.deleted_at')
            ->whereBetween('sales.date', [$request->from, $request->to])
            ->when($request->warehouse_id, function ($query) use ($request) {
                $query->where('sales.warehouse_id', $request->warehouse_id);
            })
            ->select(
                DB::raw('CONCAT(SUM(sales.GrandTotal), " ", currencies.code) AS totalAmountWithCode'),
                DB::raw('CONCAT(SUM(sales.paid_amount), " ", currencies.code) AS totalPaidWithCode'),
                DB::raw('CONCAT((SUM(sales.GrandTotal) - SUM(sales.paid_amount)), " ", currencies.code) AS totalDueWithCode')
            )
            ->groupBy('sales.currency_id', 'currencies.code')
            ->offset($offSet)
            ->limit($perPage)
            ->get();
        $concatenatedGranTotal = "";
        $concatenatedpaidAmount = "";
        $concatenatedDue = "";
        foreach ($amountsInDifferentCurrency as $item) {
            if (isset($item->totalAmountWithCode)) {
                $concatenatedGranTotal .= $item->totalAmountWithCode . ' | ';
            }
            if (isset($item->totalPaidWithCode)) {
                $concatenatedpaidAmount .= $item->totalPaidWithCode . ' | ';
            }

            if (isset($item->totalDueWithCode)) {
                $concatenatedDue .= $item->totalDueWithCode . ' | ';
            }
        }
        $concatenatedGranTotal = rtrim($concatenatedGranTotal, ' | ');
        $concatenatedpaidAmount = rtrim($concatenatedpaidAmount, ' | ');
        $concatenatedDue = rtrim($concatenatedDue, ' | ');


        $customers = People::where('deleted_at', '=', null)->filter($request)->get(['id', 'name']);

        $user_auth = auth()->user();
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);


        return response()->json(
            [
                'totalRows' => $totalRows,
                'sales' => $data,
                'customers' => $customers,
                'warehouses' => $warehouses,
                'totalSales' => $concatenatedGranTotal,
                'totalDue' => $concatenatedDue,
                'totalPaid' => $concatenatedpaidAmount,
            ]
        );
    }



    public function moneyTransferReport(Request $request)
    {
 
       
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;

        $account = $request->query('account');
        $fromDate = $request->query('from');
        $toDate = $request->query('to');

        $query = DB::table('money_exchanges')
            ->join('money_accounts as from_money_account', 'money_exchanges.from_account_id', '=', 'from_money_account.id')
            ->join('money_accounts as to_money_account', 'money_exchanges.to_account_id', '=', 'to_money_account.id')
            ->join('currencies as from_currency', 'from_money_account.currency_id', '=', 'from_currency.id')
            ->join('currencies as to_currency', 'to_money_account.currency_id', '=', 'to_currency.id')
            ->select(
                'from_money_account.name as from_money_account_name',
                'to_money_account.name as to_money_account_name',
                DB::raw('CONCAT(money_exchanges.from_account_amount, " ", from_currency.code) as from_money_amount'),
                DB::raw('CONCAT(money_exchanges.to_account_amount, " ", to_currency.code) as to_money_amount'),
                'money_exchanges.date',
                'money_exchanges.notes',
                'money_exchanges.from_account_id',
                'money_exchanges.to_account_id'
            )
            // Apply filters using when conditions
            ->when($account, function ($query, $account) {
                return $query->where(function ($query) use ($account) {
                    $query->where('money_exchanges.from_account_id', $account)
                        ->orWhere('money_exchanges.to_account_id', $account);
                });
            })
            ->when($fromDate && $toDate, function ($query) use ($fromDate, $toDate) {
                return $query->whereBetween('money_exchanges.date', [$fromDate, $toDate]);
            });

        // Get the filtered data
        $totalRows = $query->get()->count();

        $moneyAccountTransferReport = $query->offset($offSet)
            ->limit($perPage)
            ->orderBy('money_exchanges.date', 'desc')
            ->get();

        // Calculate the sums based on the filtered data
        $sumFromAccountAmount = $query->sum('money_exchanges.from_account_amount');
        $sumToAccountAmount = $query->sum('money_exchanges.to_account_amount');

  

        // Return the results
        return [
            'moneyAccountTransferReport' => $moneyAccountTransferReport,
            'totalRows' => $totalRows,
            'sum_from_account_amount' => $sumFromAccountAmount,
            'sum_to_account_amount' => $sumToAccountAmount,
            'money_accounts' => $this->getMoneyAccountData()
        ];
    }


    //--------------------- Get Purchases By Provider -----------------\\

    public function Purchases_Provider(request $request)
    {

        // $this->authorizeForUser($request->user('api'), 'Reports_suppliers', People::class);
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $data = array();

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $purchases = Purchase::where('deleted_at', '=', null)
            ->with('people', 'warehouse')
            ->where('people_id', $request->id)
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->filter($request);

        $totalRows = $purchases->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $purchases = $purchases->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($purchases as $purchase) {
            $shipments = ShippmentCost::where('purchase_id', $purchase->id)->get();

            $item['id'] = $purchase->id;
            $item['Ref'] = $purchase->Ref;
            $item['warehouse_name'] = $purchase['warehouse']->name;
            $item['provider_name'] = $purchase['people']->name;
            $item['statut'] = $purchase->statut;
            $item['GrandTotal'] = $purchase->GrandTotal . ' ' . CurrencyService::getStoredCurrency($purchase->currency_id);
            $item['total_shipment'] = CurrencyService::calculateSumInDifferentCurrencies($shipments);

            $data[] = $item;
        }

        return response()->json([
            'totalRows' => $totalRows,
            'purchases' => $data,
        ]);
    }


    //-------------------- Get Returns By Providers -------------\\

    public function Returns_Provider(request $request)
    {

        // $this->authorizeForUser($request->user('api'), 'Reports_suppliers', People::class);

        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $data = array();

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $PurchaseReturn = PurchaseReturn::where('deleted_at', '=', null)
            ->with('purchase', 'people', 'warehouse')
            ->where('people_id', $request->id)
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->filter($request);

        $totalRows = $PurchaseReturn->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $PurchaseReturn = $PurchaseReturn->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($PurchaseReturn as $Purchase_Return) {
            $item['id'] = $Purchase_Return->id;
            $item['Ref'] = $Purchase_Return->Ref;
            $item['statut'] = $Purchase_Return->statut;
            $item['purchase_ref'] = $Purchase_Return['purchase'] ? $Purchase_Return['purchase']->Ref : '---';
            $item['purchase_id'] = $Purchase_Return['purchase'] ? $Purchase_Return['purchase']->id : NULL;
            $item['provider_name'] = $Purchase_Return['people']->name;
            $item['warehouse_name'] = $Purchase_Return['warehouse']->name;
            $item['GrandTotal'] = $Purchase_Return->GrandTotal . ' ' . CurrencyService::getStoredCurrency($Purchase_Return->currency_id);

            $data[] = $item;
        }

        return response()->json([
            'totalRows' => $totalRows,
            'returns_supplier' => $data,
        ]);
    }

    //-------------------- Top 5 Suppliers -------------\\

    public function ToProviders(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'Reports_suppliers', People::class);

        $results = DB::table('purchases')->whereNull('purchases.deleted_at')
            ->join('people', 'purchases.people_id', '=', 'people.id')
            ->select(DB::raw('people.name'), DB::raw('count(*) as count'))
            ->groupBy('people.name')
            ->orderBy('count', 'desc')
            ->take(5)
            ->get();

        $data = [];
        $providers = [];
        foreach ($results as $result) {
            $providers[] = $result->name;
            $data[] = $result->count;
        }
        $data[] = 0;
        return response()->json(['providers' => $providers, 'data' => $data]);
    }

    //----------------- Warehouse Report By ID-----------------------\\

    public function Warehouse_Report(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'WarehouseStock', Product::class);

        $data['sales'] = Sale::where('deleted_at', '=', null)
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('warehouse_id'), function ($query) use ($request) {
                    return $query->where('warehouse_id', $request->warehouse_id);
                });
            })->count();

        $data['purchases'] = Purchase::where('deleted_at', '=', null)
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('warehouse_id'), function ($query) use ($request) {
                    return $query->where('warehouse_id', $request->warehouse_id);
                });
            })->count();

        $data['ReturnPurchase'] = PurchaseReturn::where('deleted_at', '=', null)
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('warehouse_id'), function ($query) use ($request) {
                    return $query->where('warehouse_id', $request->warehouse_id);
                });
            })->count();

        $data['ReturnSale'] = SaleReturn::where('deleted_at', '=', null)
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('warehouse_id'), function ($query) use ($request) {
                    return $query->where('warehouse_id', $request->warehouse_id);
                });
            })->count();

        //get warehouses assigned to user
        $user_auth = auth()->user();
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
        return response()->json([
            'data' => $data,
            'warehouses' => $warehouses,
        ], 200);
    }

    //-------------------- Get Sales By Warehouse -------------\\

    public function Sales_Warehouse(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'WarehouseStock', Product::class);
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $data = [];
        $param = [
            0 => '=',
        ];
        $columns = [
            0 => 'warehouse_id',
        ];
        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $sales = Sale::where('deleted_at', '=', null)->with('people', 'warehouse')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->filter($request, $columns, $param);

        $totalRows = $sales->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $sales = $sales->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($sales as $sale) {
            $formatedDate = DateFormatter::format($sale->date);

            $item['id'] = $sale->id;
            $item['date'] = $formatedDate;
            $item['Ref'] = $sale->Ref;
            $item['client_name'] = $sale['people']->name;
            $item['warehouse_name'] = $sale['warehouse']->name;
            $item['statut'] = $sale->statut;
            $item['GrandTotal'] = $sale->GrandTotal . ' ' . CurrencyService::getStoredCurrency($sale->currency_id);

            $item['shipping_status'] = $sale->shipping_status ?? '';

            $data[] = $item;
        }
        return response()->json([
            'totalRows' => $totalRows,
            'sales' => $data,
        ]);
    }


    //-------------------- Get Quotations By Warehouse -------------\\

    public function Quotations_Warehouse(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'WarehouseStock', Product::class);
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $data = [];
        $param = [
            0 => '=',
        ];
        $columns = [
            0 => 'warehouse_id',
        ];
        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $Quotations = Quotation::where('deleted_at', '=', null)
            ->with('people', 'warehouse')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->filter($request, $columns, $param);
        $totalRows = $Quotations->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $Quotations = $Quotations->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($Quotations as $Quotation) {
            $formatedDate = DateFormatter::format($Quotation->date);

            $item['id'] = $Quotation->id;
            $item['date'] = $formatedDate;
            $item['Ref'] = $Quotation->Ref;
            $item['warehouse_name'] = $Quotation['warehouse']->name;
            $item['client_name'] = $Quotation['people']->name;
            $item['statut'] = $Quotation->statut;
            $item['GrandTotal'] = CurrencyService::getCurrency($Quotation->GrandTotal, $Quotation->currency_id);

            $data[] = $item;
        }

        return response()->json([
            'quotations' => $data,
            'totalRows' => $totalRows,
        ]);
    }

    //-------------------- Get Returns Sale By Warehouse -------------\\

    public function Returns_Sale_Warehouse(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'WarehouseStock', Product::class);
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $data = [];
        $param = [
            0 => '=',
        ];
        $columns = [
            0 => 'warehouse_id',
        ];
        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $SaleReturn = SaleReturn::where('deleted_at', '=', null)
            ->with('sale', 'people', 'warehouse')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->filter($request, $columns, $param);
        $totalRows = $SaleReturn->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $SaleReturn = $SaleReturn->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($SaleReturn as $Sale_Return) {
            $item['id'] = $Sale_Return->id;
            $item['warehouse_name'] = $Sale_Return['warehouse']->name;
            $item['Ref'] = $Sale_Return->Ref;
            $item['statut'] = $Sale_Return->statut;
            $item['client_name'] = $Sale_Return['people']->name;
            $item['sale_ref'] = $Sale_Return['sale'] ? $Sale_Return['sale']->Ref : '---';
            $item['sale_id'] = $Sale_Return['sale'] ? $Sale_Return['sale']->id : NULL;
            $item['GrandTotal'] = $Sale_Return->GrandTotal . ' ' . CurrencyService::getStoredCurrency($Sale_Return->currency_id);


            $data[] = $item;
        }

        return response()->json([
            'totalRows' => $totalRows,
            'returns_sale' => $data,
        ]);
    }

    //-------------------- Get Returns Purchase By Warehouse -------------\\

    public function Returns_Purchase_Warehouse(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'WarehouseStock', Product::class);
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $data = [];
        $param = [
            0 => '=',
        ];
        $columns = [
            0 => 'warehouse_id',
        ];
        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $PurchaseReturn = PurchaseReturn::where('deleted_at', '=', null)
            ->with('purchase', 'people', 'warehouse')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })->filter($request, $columns, $param);

        $totalRows = $PurchaseReturn->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $PurchaseReturn = $PurchaseReturn->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($PurchaseReturn as $Purchase_Return) {
            $item['id'] = $Purchase_Return->id;
            $item['Ref'] = $Purchase_Return->Ref;
            $item['statut'] = $Purchase_Return->statut;
            $item['purchase_ref'] = $Purchase_Return['purchase'] ? $Purchase_Return['purchase']->Ref : '---';
            $item['purchase_id'] = $Purchase_Return['purchase'] ? $Purchase_Return['purchase']->id : NULL;
            $item['warehouse_name'] = $Purchase_Return['warehouse']->name;
            $item['provider_name'] = $Purchase_Return['people']->name;
            $item['GrandTotal'] = $Purchase_Return->GrandTotal . ' ' . CurrencyService::getStoredCurrency($Purchase_Return->currency_id);


            $data[] = $item;
        }

        return response()->json([
            'totalRows' => $totalRows,
            'returns_purchase' => $data,
        ]);
    }


    public function Purchase_Warehouse(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'WarehouseStock', Product::class);
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $data = array();
        $param = [
            0 => '=',
        ];
        $columns = [
            0 => 'warehouse_id',
        ];
        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $Purchase = Purchase::where('deleted_at', '=', null)
            ->with('people', 'warehouse')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })->filter($request, $columns, $param);

        $totalRows = $Purchase->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $Purchase = $Purchase->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($Purchase as $singlePurchase) {
            $formatedDate = DateFormatter::format($singlePurchase->date);

            $item['id'] = $singlePurchase->id;
            $item['date'] = $formatedDate;
            $item['Ref'] = $singlePurchase->Ref;
            $item['provider_name'] = $singlePurchase['people']->name;
            $item['warehouse_name'] = $singlePurchase['warehouse']->name;
            $item['statut'] = $singlePurchase->statut;
            $item['GrandTotal'] = $singlePurchase->GrandTotal . ' ' . CurrencyService::getStoredCurrency($singlePurchase->currency_id);
            $item['shipping_status'] = $singlePurchase->shipping_status;

            $data[] = $item;
        }

        return response()->json([
            'totalRows' => $totalRows,
            'purchase' => $data,
        ]);
    }


    //-------------------- Get Expenses By Warehouse -------------\\

    public function Expenses_Warehouse(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'WarehouseStock', Product::class);
        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;
        $data = array();

        //  Check If User Has Permission Show All Records
        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $Expenses = Expense::where('deleted_at', '=', null)
            ->with('expense_category', 'warehouse')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('warehouse_id'), function ($query) use ($request) {
                    return $query->where('warehouse_id', $request->warehouse_id);
                });
            })
            //Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where('Ref', 'LIKE', "%{$request->search}%")
                        ->orWhere('date', 'LIKE', "%{$request->search}%")
                        ->orWhere('details', 'LIKE', "%{$request->search}%")
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('expense_category', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });

        $totalRows = $Expenses->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $Expenses = $Expenses->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($Expenses as $Expense) {
            $formatedDate = DateFormatter::format($Expense->date);

            $item['date'] = $formatedDate;
            $item['Ref'] = $Expense->Ref;
            $item['details'] = $Expense->details;
            $item['amount'] = $Expense->amount . ' ' . CurrencyService::getStoredCurrency($Expense->currency_id);
            $item['warehouse_name'] = $Expense['warehouse']->name;
            $item['category_name'] = $Expense['expense_category']->name;
            $data[] = $item;
        }

        return response()->json([
            'totalRows' => $totalRows,
            'expenses' => $data,
        ]);
    }

    //----------------- Warhouse Count Stock -----------------------\\

    public function Warhouse_Count_Stock(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'WarehouseStock', Product::class);

        $stock_count = product_warehouse::join('products', 'product_warehouse.product_id', '=', 'products.id')
            ->join('warehouses', 'product_warehouse.warehouse_id', '=', 'warehouses.id')
            ->where('product_warehouse.deleted_at', '=', null)
            ->select(
                DB::raw("count(DISTINCT products.id) as value"),
                DB::raw("warehouses.name as name"),
                DB::raw('(IFNULL(SUM(qte),0)) AS value1'),
            )
            ->where('qte', '>', 0)
            ->groupBy('warehouses.name')
            ->get();


        $product_costs = DB::table('products')
            ->join('product_warehouse', 'products.id', '=', 'product_warehouse.product_id')
            ->join('purchase_details', 'purchase_details.product_id', '=', 'products.id')
            ->join('purchases', 'purchase_details.purchase_id', '=', 'purchases.id')
            ->join('warehouses', 'product_warehouse.warehouse_id', '=', 'warehouses.id')
            ->whereNull('products.deleted_at')
            ->whereNull('purchases.deleted_at')
            ->where('qte', '>', 0)
            ->selectRaw("
            warehouses.name as name,
                products.id as product_id,
                ((SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.net_cost_in_base_currency ELSE 0 END)/ COUNT( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.id ELSE 0 END) ) ) * product_warehouse.qte as average_cost,
            (products.net_price_in_base_currency) * product_warehouse.qte as product_price
            ")

            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('product_warehouse.warehouse_id', '=', $warehouseId);
            })
            ->groupBy('product_id', 'warehouses.name') // Group by product ID
            ->get();


        $transformedCollection = $product_costs->groupBy('name')->map(function ($items) {
            return [
                'name' => $items->first()->name, // Use the name of the first item in the group
                'value' => $items->sum('product_price'),
                'value1' => $items->sum('average_cost'),
                'currency' => Currency::where('default_currency', '=', true)->first()->code
            ];
        })->values()->all();


        foreach ($transformedCollection as &$item) {
            $item['value'] = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($item['value']);
            $item['value1'] = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($item['value1']);
        }

        $user_auth = auth()->user();
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
        return response()->json([
            'stock_count' => $stock_count,
            'stock_value' => $transformedCollection,
            'warehouses' => $warehouses,
        ]);
    }

    //-------------- Count  Product Quantity Alerts ---------------\\

    public function count_quantity_alert(Request $request)
    {
        $products_alerts = product_warehouse::join('products', 'product_warehouse.product_id', '=', 'products.id')
            ->select('products.id', DB::raw('SUM(product_warehouse.qte) as total_quantity'), 'products.stock_alert')
            ->groupBy('products.id', 'products.stock_alert')
            ->havingRaw('total_quantity < stock_alert')
            ->count();

        return response()->json($products_alerts);
    }


    //-----------------Profit And Loss ---------------------------\\

    public function ProfitAndLoss(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'Reports_profit', People::class);

        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');

        $default_currency = Currency::where('default_currency', '=', true)->first();

        $raw_sales_datas = Sale::where('sales.deleted_at', '=', null)
            ->whereBetween('sales.date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->select(
                DB::raw('SUM(GrandTotal  / rate) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();


        $item = [];
        $item['sales']['sum'] = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_sales_datas->total) ?? 0;
        // dd($item['sales']['sum']ex);
        $item['sales']['totRecord'] = $raw_sales_datas->record_count;



        $raw_sale_shiping_datas = Sale::where('sales.deleted_at', '=', null)
            ->whereBetween('date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM(shipping  / rate) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();

        $item['sales_shiping']['sum'] = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_sale_shiping_datas->total) ?? 0;
        $item['sales_shiping']['totRecord'] = $raw_sale_shiping_datas->record_count;


        $raw_purchase_datas = Purchase::where('purchases.deleted_at', '=', null)
            ->whereBetween('date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->select(
                DB::raw('SUM(GrandTotal  / rate) as total'),
                DB::raw('COUNT(*) as record_count'),
                'currency_id'
            )
            ->first();

        info($raw_purchase_datas);


        $item['purchases']['sum'] = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_purchase_datas->total) ?? 0;


        info($item['purchases']['sum']);

        $item['purchases']['totRecord'] = $raw_purchase_datas->record_count;


        $raw_return_sale_datas = SaleReturn::where('sale_returns.deleted_at', '=', null)
            ->whereBetween('date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(

                DB::raw('SUM(GrandTotal  / rate) as total'),
                DB::raw('COUNT(*) as record_count')

            )
            ->first();



        $item['returns_sales']['sum'] = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_return_sale_datas->total) ?? 0;
        $item['returns_sales']['totRecord'] = $raw_return_sale_datas->record_count;

        $raw_return_purchase_datas = PurchaseReturn::where('purchase_returns.deleted_at', '=', null)
            ->whereBetween('date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM(GrandTotal  / rate) as total'),
                DB::raw('COUNT(*) as record_count')

            )
            ->first();


        $item['returns_purchases']['sum'] = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_return_purchase_datas->total) ?? 0;
        $item['returns_purchases']['totRecord'] = $raw_return_purchase_datas->record_count;

        $raw_expenses_datas = Expense::whereBetween('expenses.date', array($request->from, $request->to))
            ->where('deleted_at', '=', null)
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM(expenses.amount  / rate ) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();


        $expenses = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_expenses_datas->total) ?? 0;
        $purchase_shipping = Purchase::where('purchases.deleted_at', '=', null)
            ->whereBetween('purchases.date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM((shipping)  / rate) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();

        // $item = [];
        Log::info('purchase_ship$purchase_shipping', [$purchase_shipping->total]);
        $purchase_shipping = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($purchase_shipping->total) ?? 0;
        Log::info('purchase_ship$purchase_shipping', [$purchase_shipping]);

        $raw_bill_expenses_datas = BillableExpense::whereBetween('date', array($request->from, $request->to))
            ->where('deleted_at', '=', null)
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM(grand_total  / rate ) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();

        // rate
        Log::info('raw expense data', [$raw_expenses_datas->total]);

        $total_bill_expenses = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_bill_expenses_datas->total) ?? 0;
        Log::info('total_expenses', [$total_bill_expenses]);

        $raw_salary = PeopleStatement::whereNull('deleted_at')
            ->where('type', 'GeneratePayslip')
            ->whereBetween('date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->select(
                DB::raw('SUM(amount  / rate) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();
        $total_salary = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_salary->total) ?? 0;


        $item['expenses']['sum'] = $expenses + $purchase_shipping + $total_bill_expenses + $total_salary;
        $item['expenses']['totRecord'] = $raw_expenses_datas->record_count;


        $raw_return_sales_datas = SaleReturn::where('sale_returns.deleted_at', '=', null)
            ->whereBetween('date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->select(
                DB::raw('SUM(GrandTotal  / rate ) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();

        $item['return_sales'] = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_return_sales_datas->total) ?? 0;
        $item['totRecord'] = $raw_return_sales_datas->record_count;


        $raw_purchases_return_datas = PurchaseReturn::where('purchase_returns.deleted_at', '=', null)
            ->whereBetween('date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->select(
                DB::raw('SUM(purchase_returns.GrandTotal  / rate ) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();

        $item['purchases_return'] = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_purchases_return_datas->total) ?? 0;
        $item['totRecord'] = $raw_purchases_return_datas->record_count;

        $item['total_revenue'] = $item['sales']['sum'] - $item['return_sales'];
        $item['net_purchase'] = $item['purchases']['sum'] - $item['returns_purchases']['sum'];


        //!added by haroon for the sumOfDifferentCurrencies
        //*purchase sum in different currencies
        $purchases = Purchase::whereNull('deleted_at')->select('GrandTotal', 'currency_id')
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->whereBetween('date', array($request->from, $request->to))
            ->get();

        $item['sumPurchaseInDifferentCurrencies'] = CurrencyService::calculateSumInDifferentCurrencies($purchases);

        //*purchase returns sum in different currencies
        $purchase_returns = PurchaseReturn::whereNull('deleted_at')->select('GrandTotal', 'currency_id')
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->whereBetween('date', array($request->from, $request->to))
            ->get();

        $item['sumPurchaseReturnsInDifferentCurrencies'] = CurrencyService::calculateSumInDifferentCurrencies($purchase_returns);


        //* sales sum in different currencies
        $sales = Sale::whereNull('deleted_at')->select('currency_id', 'GrandTotal')
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->whereBetween('date', array($request->from, $request->to))
            ->get();

        $item['sumSalesInDifferentCurrencies'] = CurrencyService::calculateSumInDifferentCurrencies($sales);

        //* sale returns sum in different currencies
        $sale_returns = SaleReturn::whereNull('deleted_at')->select('currency_id', 'GrandTotal')
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->whereBetween('date', array($request->from, $request->to))
            ->get();

        $item['sumSaleReturnsInDifferentCurrencies'] = CurrencyService::calculateSumInDifferentCurrencies($sale_returns);
        

        //* expenses sum by different currencies
        $expenses = Expense::whereNull('deleted_at')->select('amount', 'currency_id')
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                $query->where('warehouse_id', '=', $warehouseId);
            })
            ->whereBetween('date', array($request->from, $request->to))
            ->get();

        $item['sumExpensesInDifferentCurrencies'] = CurrencyService::calculateSumInDifferentCurrencies($expenses);
        // money Accounts cash end here

        $user_auth = auth()->user();
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
        return response()->json(['data' => $item, 'warehouses' => $warehouses, 'currency' => $default_currency->code]);
    }

    public function profit_moving_avg_cost(Request $request)
    {
        $sale_details = SaleDetail::join('sales', 'sales.id', '=', 'sale_details.sale_id')
            ->where(function ($query) {
                $query->where('sale_details.is_service', false)
                    ->orWhereNull('sale_details.is_service');
            })
            ->whereNull('sales.deleted_at')
            ->where('combo_type','!=',ComboType::COMBO_MAIN)
            ->whereBetween('sales.date', [$request->from, $request->to])
            ->select('sale_details.currency_id', 'sale_details.profit','sale_details.total_cost')
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('sales.warehouse_id', '=', $warehouseId);
            })
            ->get();

        $sale_return_details = SaleReturnDetails::join('sale_returns', 'sale_returns.id', '=', 'sale_return_details.sale_return_id')
           
            ->whereNull('sale_returns.deleted_at')
            ->where('combo_type','!=',ComboType::COMBO_MAIN)
            ->whereBetween('sale_returns.date', [$request->from, $request->to])
            ->select('sale_return_details.currency_id', 'sale_return_details.total_loss')
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('sale_returns.warehouse_id', '=', $warehouseId);
            })
            ->get();

        $totalProfitInBaseCurrrency = 0;
        $totalCostInBaseCurrrency = 0;
        $totalProfit = 0;
        foreach ($sale_details as $sale_detail) {
            $convertedProfit = CurrencyService::convertfromBillCurrencyToBaseCurrency($sale_detail->profit, $sale_detail->currency_id);
            $convertedTotalCost = CurrencyService::convertfromBillCurrencyToBaseCurrency($sale_detail->total_cost, $sale_detail->currency_id);
            $totalProfitInBaseCurrrency += $convertedProfit;
            $totalCostInBaseCurrrency += $convertedTotalCost;
        }
        $totalProfit = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($totalProfitInBaseCurrrency);
        $totalCost = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($totalCostInBaseCurrrency);

        // dd($totalProfit,$totalCost);

        $totalCostReturnInBaseCurrrency = 0;
        $totalLoss = 0;
        if (!empty($sale_return_details)) {
            foreach ($sale_return_details as $sale_return_detail) {
                $convertedLoss = CurrencyService::convertfromBillCurrencyToBaseCurrency($sale_return_detail->total_loss, $sale_return_detail->currency_id);
                $totalCostReturnInBaseCurrrency += $convertedLoss;
            }
            $totalLoss = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($totalCostReturnInBaseCurrrency);
        }

    
        $raw_sales_datas = Sale::where('sales.deleted_at', '=', null)
            ->whereBetween('sales.date', [$request->from, $request->to])
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM(GrandTotal  / rate) as total'),

                DB::raw('COUNT(*) as record_count')
            )
            ->first();

        Log::info('raw sales data', [$raw_sales_datas->total]);
        $total_sales = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_sales_datas->total) ?? 0;

        $total_sale_returns = SaleReturn::where('sale_returns.deleted_at', '=', null)
            ->whereBetween('sale_returns.date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM(GrandTotal  / rate) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();
        Log::info('raw sales return data', [$total_sale_returns->total]);

        $total_sale_returns = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($total_sale_returns->total) ?? 0;
        Log::info('total_sales return', [$total_sale_returns]);

        $raw_expenses_datas = Expense::whereBetween('expenses.date', array($request->from, $request->to))
            ->where('deleted_at', '=', null)
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM(expenses.amount  / rate ) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();

        // rate
        Log::info('raw expense data', [$raw_expenses_datas->total]);

        $total_expenses = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_expenses_datas->total) ?? 0;
        Log::info('total_expenses', [$total_expenses]);

        $raw_bill_expenses_datas = BillableExpense::whereBetween('date', array($request->from, $request->to))
            ->where('deleted_at', '=', null)
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM(grand_total  / rate ) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();
            Log::info('raw expense data', [$raw_expenses_datas->total]);

        
            $total_bill_expenses = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_bill_expenses_datas->total) ?? 0;
        Log::info('total_expenses', [$total_expenses]);

        $raw_salary = PeopleStatement::whereNull('deleted_at')
            ->where('type', 'GeneratePayslip')
            ->whereBetween('date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->select(
                DB::raw('SUM(amount  / rate) as total'),

                DB::raw('COUNT(*) as record_count')
            )
            ->first();

        $total_salary = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_salary->total) ?? 0;

        $total_expenses=$total_expenses+$total_bill_expenses;

        $net_sale = $total_sales - $total_sale_returns;
        $net_profit = $totalProfit - $totalLoss - $total_expenses - $total_salary;

  
        return response()->json([
            'total_profit' => round($net_profit, 2),
            'total_cost' => round($totalCost, 2),
            'total_sales' => round($net_sale, 2),
            'total_expenses' => round($total_expenses, 2),
            'total_salary' => round($total_salary, 2),
        ]);
    
    }


    function profit_call(request $request)
    {
        $this->authorizeForUser($request->user('api'), 'Reports_profit', People::class);

        $raw_sales_datas = Sale::where('sales.deleted_at', '=', null)
            ->whereBetween('sales.date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->select(
                DB::raw('SUM(GrandTotal  / rate) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();

        Log::info('raw sales data', [$raw_sales_datas->total]);
        $total_sales = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_sales_datas->total) ?? 0;
        Log::info('total_sales', [$total_sales]);

        $purchase_discount = Purchase::where('purchases.deleted_at', '=', null)
            ->whereBetween('purchases.date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->select(
                DB::raw('SUM(
                    CASE 
                        WHEN discount_symbol = "%" THEN (GrandTotal * (discount / 100)) / rate 
                        ELSE discount / rate 
                    END
                ) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();

        Log::info('purchase_discount', [$purchase_discount->total]);
        $purchase_discount = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($purchase_discount->total) ?? 0;
        Log::info('purchase_discount', [$purchase_discount]);
        // sale end here
        $purchase_shipping = Purchase::where('purchases.deleted_at', '=', null)
            ->whereBetween('purchases.date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM((shipping)  / rate) as total'),

                DB::raw('COUNT(*) as record_count')
            )
            ->first();

        // $item = [];
        Log::info('purchase_ship$purchase_shipping', [$purchase_shipping->total]);
        $purchase_shipping = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($purchase_shipping->total) ?? 0;
        Log::info('purchase_ship$purchase_shipping', [$purchase_shipping]);


        // sales return start here

        $raw_sales_return_datas = SaleReturn::where('sale_returns.deleted_at', '=', null)
            ->whereBetween('sale_returns.date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM(GrandTotal  / rate) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();
        Log::info('raw sales return data', [$raw_sales_return_datas->total]);

        $raw_sales_return_datas = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_sales_return_datas->total) ?? 0;
        Log::info('total_sales return', [$raw_sales_return_datas]);


        //  expense start here
        $raw_expenses_datas = Expense::whereBetween('expenses.date', array($request->from, $request->to))
            ->where('deleted_at', '=', null)
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM(expenses.amount  / rate ) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();

        // rate
        Log::info('raw expense data', [$raw_expenses_datas->total]);

        $total_expenses = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_expenses_datas->total) ?? 0;
        Log::info('total_expenses', [$total_expenses]);
        // expense end here

        $raw_bill_expenses_datas = BillableExpense::whereBetween('date', array($request->from, $request->to))
            ->where('deleted_at', '=', null)
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM(grand_total  / rate ) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();

        // rate
        Log::info('raw expense data', [$raw_expenses_datas->total]);

        $total_bill_expenses = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_bill_expenses_datas->total) ?? 0;
        Log::info('total_expenses', [$total_expenses]);

        $raw_sale_shiping_datas = Sale::where('sales.deleted_at', '=', null)
            ->whereBetween('date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM(shipping  / rate) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();
        $total_shippment = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_sale_shiping_datas->total) ?? 0;

        $raw_purchase_shiping_datas = ShippmentCost::whereBetween('date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->select(
                DB::raw('SUM(amount  / rate) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();
        $total_shippment_purchase = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_purchase_shiping_datas->total) ?? 0;

        // shippment end here


        Log::info('request', [$request]);
        $cogs_average_data = $this->calcAverageCost($request);
        $cogs_average_data_return = $this->calcAverageCostReturn($request);
        Log::info('cogs_average_data', [$cogs_average_data]);

        $raw_salary = PeopleStatement::whereNull('deleted_at')
            ->where('type', 'GeneratePayslip')
            ->whereBetween('date', array($request->from, $request->to))
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->select(
                DB::raw('SUM(amount  / rate) as total'),

                DB::raw('COUNT(*) as record_count')
            )
            ->first();
        $total_salary = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_salary->total) ?? 0;
        $cog_of_goods = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($cogs_average_data['cog_of_goods']) ?? 0;
        $cog_of_goods_sales_return = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($cogs_average_data_return['cog_of_goods_sales_return']) ?? 0;

        $item['sales_shiping']      = floatval($total_shippment);
        $item['purchases_shiping']  = floatval($total_shippment_purchase);
        $item['purchase_shipping']  = floatval($purchase_shipping);
        $item['purchase_discount']  = floatval($purchase_discount);

        $item['sales'] = $total_sales - $raw_sales_return_datas;
        $profit_sale = $total_sales - $cog_of_goods;
        $profit_sale_return = $raw_sales_return_datas - $cog_of_goods_sales_return;

        $item['expenses'] = floatval($total_expenses) + $total_bill_expenses;
        $item['salaries'] = floatval($total_salary);
        $item['product_cost_fifo'] = 0;

        $item['total_average_cost'] = $cog_of_goods - $cog_of_goods_sales_return + $purchase_shipping - $purchase_discount;
      
        $item['profit_fifo'] = 0;
        
        $profit = $profit_sale - $profit_sale_return + $purchase_shipping - $purchase_discount - $item['expenses'] - $total_salary;
        $item['profit_average_cost'] = round($profit,2);

        return response()->json(['data' => $item]);
    }

    public function general_report_pdf(Request $request)
    {
        $from = $request->query('from');
        $to = $request->query('to');
        $symbol = Currency::where('default_currency', true)->value('code');
        $settings = Setting::where('deleted_at', '=', null)->first();

        $Html = view('pdf.general_report_pdf', [
            'data' => $request->data,
            'setting' => $settings,
            'symbol' => $symbol,
            'from' => $from,
            'to' => $to,
        ])->render();

        $mpdf = new Mpdf();
        $mpdf->WriteHTML($Html);
        $mpdf->Output('general_report.pdf', 'D');
    }


    //!asset call with filter added filter by haroon
    public function asset_call(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'Reports_profit', People::class);

        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');

        $warehouse_id = $request->query('warehouse_id');
        $fromDate = $request->query('from');
        $toDate = $request->query('to');

        $product_cost_total = 0;

        // Total Product Cost for IME
        $setting = Setting::find(1);

        if($setting->is_unique_product_identifier_set){

            // first find all the existing identifiers
            // the find the cost based on the identifiers
            $product_unique_identifiers = ProductUniqueNumber::where('is_exist',1)
            ->select('custom_unique_number1','custom_unique_number2','custom_unique_number3')
            ->get();

            if($product_unique_identifiers != null){
                $product_unique_identifiers->toArray();
            }
            

            foreach($product_unique_identifiers as $product_unique_identifier){
                // now get the last purchase operation
                $operationData = ProductUniqueNumberOperation::where('custom_unique_number1',$product_unique_identifier['custom_unique_number1'])
                    ->where('custom_unique_number2',$product_unique_identifier['custom_unique_number2'])
                    ->where('custom_unique_number3',$product_unique_identifier['custom_unique_number3'])
                    ->where('operation_type','purchase')
                    ->orderBy('id','DESC')
                ->select('product_id','operation_details_id')
                ->first();

                if($operationData != null) {
                    $operationData->toArray();
                    // now find the purchase details and get the cost
                    $purchaseDetails = PurchaseDetail::where('id',$operationData['operation_details_id'])
                    ->where('combo_type','!=',ComboType::COMBO_MAIN)
                    ->where('product_id',$operationData['product_id'])->first();

                    if($purchaseDetails){
                        $product_cost_total += $purchaseDetails->cost;
                    }

                    
                }
            }
        }
        else
        {

            // Retrieve warehouse IDs, filter by warehouse_id if provided
            $warehouseIds = DB::table('product_warehouse')
            ->distinct()
            ->when($warehouse_id, function ($query, $warehouse_id) {
                return $query->where('warehouse_id', '=', $warehouse_id);
            }, function ($query) {
                return $query;
            })
            ->pluck('warehouse_id');

            $productCosts = [];

            foreach ($warehouseIds as $warehouseId) {
            $productCosts[$warehouseId] = DB::table('products')
                ->leftJoin('purchase_details', 'purchase_details.product_id', '=', 'products.id')
                ->leftJoin('purchases', 'purchase_details.purchase_id', '=', 'purchases.id')
                ->whereNull('products.deleted_at')
                ->whereNull('purchases.deleted_at')
                ->when($warehouse_id, function ($query) use ($warehouse_id) {
                    return $query->where('purchases.warehouse_id', '=', $warehouse_id);
                })
                ->selectRaw("
                    products.id as product_id,
                    purchase_details.product_id,
                    purchase_details.warehouse_id,
                    COUNT( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.id ELSE 0 END) as detail_id,
                    SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.net_cost_in_base_currency * purchase_details.quantity ELSE 0 END) as output,
                    purchase_details.currency_id as currency_id,
                    purchase_details.product_variant_id as product_variant_id,
                    SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.quantity ELSE 0 END) as purchase_details_quantity
                ")
                ->groupBy('purchase_details.product_id', 'purchase_details.warehouse_id', 'purchase_details.product_variant_id')
                ->get();
            }


            $processedProductWarehouse = [];

            foreach ($productCosts as $productCost) {
            $totalOutput = 0;
            foreach ($productCost as $data) {
                $warehouseQty = product_warehouse::where('product_id', $data->product_id)
                    ->where('warehouse_id', $data->warehouse_id)
                    ->where('product_variant_id', $data->product_variant_id)->sum('qte');

                // Create a unique key that includes variant_id
                $productWarehouseKey = "{$data->product_id}_{$data->warehouse_id}_{$data->currency_id}_{$data->product_variant_id}";

                if ($data->output > 0) {
                    if ($data->purchase_details_quantity == 0 || $warehouseQty == 0) {
                        continue;
                    }
                    if (!in_array($productWarehouseKey, $processedProductWarehouse)) {
                        Log::info('loop');
                        $upcomingOutput = ($data->output / $data->purchase_details_quantity) * $warehouseQty;
                        Log::info('upcomingOutput', [$upcomingOutput]);
                        $totalOutput += $upcomingOutput;
                        $processedProductWarehouse[] = $productWarehouseKey;
                    }
                }
            }

            $product_cost_total += $totalOutput;
            }
        }


        Log::info('Total Product Cost in Base Currency (USD)', [$product_cost_total]);


        //* payable and recievable
        $accounts = DB::table('people_accounts')
            ->join('people', 'people_accounts.people_id', '=', 'people.id')
            ->select('people_accounts.amount', 'people_accounts.currency_id')
            ->where('people.type', '!=', 'owner')
            ->whereNull('people.deleted_at')
            ->get();

        $groupedAccounts = $accounts->groupBy('currency_id');

        $payables = [];
        $receivables = [];

        foreach ($groupedAccounts as $currencyId => $transactions) {
            $totalNegative = $transactions->where('amount', '<', 0)->sum('amount');
            $totalPositive = $transactions->where('amount', '>', 0)->sum('amount');

            if ($totalNegative < 0) {
                $payables[$currencyId] = abs($totalNegative);
            }

            if ($totalPositive > 0) {
                $receivables[$currencyId] = $totalPositive;
            }
        }

        $totalPayableInDifferentCurrencies = collect($payables)->map(function ($amount, $currencyId) {
            $currencyCode = CurrencyService::getStoredCurrency($currencyId);
            return "{$amount} {$currencyCode}";
        })->implode(' | ');

        $totalReceivableInDifferentCurrencies = collect($receivables)->map(function ($amount, $currencyId) {
            $currencyCode = CurrencyService::getStoredCurrency($currencyId);
            return "{$amount} {$currencyCode}";
        })->implode(' | ');

        $payableAmount = collect($payables)->reduce(function ($total, $amount, $currencyId) {
            return $total + CurrencyService::convertfromBillCurrencyToBaseCurrency($amount, $currencyId);
        }, 0);

        $receivableAmount = collect($receivables)->reduce(function ($total, $amount, $currencyId) {
            return $total + CurrencyService::convertfromBillCurrencyToBaseCurrency($amount, $currencyId);
        }, 0);

        // Prepare the final output
        $item['receivable_amount'] = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($receivableAmount);
        $item['payable_amount'] = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($payableAmount);
        $item['totalPayableInDifferentCurrencies'] = $totalPayableInDifferentCurrencies;
        $item['totalRecievableAmountInDifferentCurrencies'] = $totalReceivableInDifferentCurrencies;

        // money Accounts cash start here
        $cashMoneyAccounts = DB::table('money_accounts')
            ->join('currencies', 'currencies.id', '=', 'money_accounts.currency_id')
            ->selectRaw('currency_id, currencies.code, SUM(amount) as grandTotal')
            ->whereNull('money_accounts.deleted_at')
            ->groupBy('currency_id')
            ->get();



        $allAccountsCashBaseOnCurrency = $cashMoneyAccounts->map(function ($item) {
            return $item->grandTotal . ' ' . $item->code;
        })->implode(' | ');

        $item['cashWithDifferentCurrency'] = $allAccountsCashBaseOnCurrency;

        $totalCash = 0;
        foreach ($cashMoneyAccounts as $cash) {
            $totalCash += CurrencyService::convertfromBillCurrencyToBaseCurrency($cash->grandTotal, $cash->currency_id);
        }


        $item['totalCashAmount'] = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($totalCash);
        $item['total_product_cost'] = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($product_cost_total);
        // $item['totalProductCostInDifferentCurrencies'] = implode(' | ', $totalProductCostInDifferentCurrenciesFormatted);

        $item['total_asset'] = $item['total_product_cost'] + $item['receivable_amount'] - $item['payable_amount'] + $item['totalCashAmount'];

        return response()->json([
            'data' => $item

            // 'warehouses' => $warehouses, 'currency' => $default_currency->code
        ]);
    }


    //!modified with calc variant
    public function calcAverageCost(Request $request)
    {
        $products = SaleDetail::join('sales', 'sales.id', '=', 'sale_details.sale_id')
            ->where(function ($query) {
                $query->where('sale_details.is_service', false)->orWhereNull('sale_details.is_service');
            })
            ->whereNull('sales.deleted_at')
            ->whereBetween('sales.date', [$request->from, $request->to])
            ->where('combo_type','!=',ComboType::COMBO_MAIN)
            ->select('sale_details.product_id', 'sale_details.product_variant_id')
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('sales.warehouse_id', '=', $warehouseId);
            })
            ->distinct()->get();

        $sold_product_average_cost = 0;
        $profit_net_using_average_cost = 0;
        $cog_of_goods = 0;

        // dd($products);

        foreach ($products as $product) {
            $isVariant = $product->product_variant_id ? true : false;

            $productId = $product['product_id'];
            $productVariantId = $isVariant ? $product['product_variant_id'] : null;
            Log::info('Processing product ID', ['product_id' => $productId, 'variant_id' => $productVariantId]);


            $purchase = PurchaseDetail::where('product_id', $productId)
            ->where('combo_type','!=',ComboType::COMBO_MAIN)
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
                    DB::raw("SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.net_cost_in_base_currency * purchase_details.quantity ELSE 0 END) as amount"),
                    DB::raw("SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.quantity ELSE 0 END) as quantity"),
                    DB::raw("COUNT(CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN 1 END) as count ")
                )
                ->when($request->warehouse_id, function ($query, $warehouseId) {
                    return $query->where('purchases.warehouse_id', '=', $warehouseId);
                })
                ->groupBy('purchase_details.product_id', 'purchase_details.warehouse_id', 'purchase_details.product_variant_id')
                ->first();

    
            $transfers = TransferDetail::where('product_id', $productId)
                ->where('combo_type','!=',ComboType::COMBO_MAIN)
                ->whereBetween('transfers.date', [$request->from, $request->to])
                ->join('transfers', 'transfers.id', '=', 'transfer_details.transfer_id')
                ->orderBy('transfers.date', 'asc')
                ->select(
                    'transfer_details.quantity as quantity',
                    'transfer_details.currency_id as currency_id',
                    'purchase_unit_id as unit_id',
                    DB::raw("SUM(CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN transfer_details.cost * transfer_details.quantity ELSE 0 END) as amount"),
                    DB::raw("SUM(CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN transfer_details.quantity ELSE 0 END) as quantity"),
                    DB::raw("COUNT(CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN 1 END) as count")
                )
                ->when($request->warehouse_id, function ($query, $warehouseId) {
                    return $query->where('transfers.to_warehouse_id', '=', $warehouseId);
                })
                ->groupBy('transfer_details.currency_id')
                ->get();

        

            Log::info('productId', [$productId]);

            $purchased_product_avg_cost = ($purchase && $purchase->quantity > 0) ? $purchase->amount / $purchase->quantity : 0;

            Log::info('Average purchase cost', [$purchased_product_avg_cost]);



            $totalQuantitySolds = SaleDetail::join('sales', 'sales.id', '=', 'sale_details.sale_id')
                ->where('sale_details.product_id', $productId)
                ->where('sale_details.combo_type','!=',ComboType::COMBO_MAIN)
                ->when($isVariant, function ($query) use ($productVariantId) {
                    return $query->where('sale_details.product_variant_id', $productVariantId);
                })
                ->whereBetween('sales.date', [$request->from, $request->to])
                ->when($request->warehouse_id, function ($query, $warehouseId) {
                    return $query->where('sales.warehouse_id', '=', $warehouseId);
                })
                
                ->select(
                    'sale_unit_id as unit_id',
                    'sale_details.currency_id as currency_id',
                    DB::raw("SUM(CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN quantity ELSE 0 END) as quantity"),
                    DB::raw("SUM(CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN sale_details.price ELSE 0 END) as amount"),
                    DB::raw("COUNT(CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN 1 END) as count ")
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


            if ($count > 0) {
                $sold_product_average_cost += round(($totalSoldsPrice / $count), 2);
            }

            $profit_net_using_average_cost += ($sold_product_average_cost - $purchased_product_avg_cost);
            $cog_of_goods += ($totalSoldsQuantity * $purchased_product_avg_cost);
        }

        return [
            'cog_of_goods' => $cog_of_goods,
            'profit_net_using_average_cost' => $profit_net_using_average_cost,
        ];
    }
    public function calcAverageCostReturn(Request $request)
    {
        $products = SaleReturnDetails::join('sale_returns', 'sale_returns.id', '=', 'sale_return_details.sale_return_id')
            ->where('combo_type','!=',ComboType::COMBO_MAIN)
            ->whereNull('sale_returns.deleted_at')
            ->whereBetween('sale_returns.date', [$request->from, $request->to])
            ->select('sale_return_details.product_id', 'sale_return_details.product_variant_id')
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                return $query->where('sale_returns.warehouse_id', '=', $warehouseId);
            })
            ->distinct()->get();
        $cog_of_goods_sales_return = 0;

        foreach ($products as $product) {
            $isVariant = $product->product_variant_id ? true : false;

            $productId = $product['product_id'];
            $productVariantId = $isVariant ? $product['product_variant_id'] : null;
            Log::info('Processing product ID', ['product_id' => $productId, 'variant_id' => $productVariantId]);


            $purchase = PurchaseDetail::where('product_id', $productId)
            ->where('combo_type','!=',ComboType::COMBO_MAIN)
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
                    DB::raw("SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.net_cost_in_base_currency * purchase_details.quantity ELSE 0 END) as amount"),
                    DB::raw("SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.quantity ELSE 0 END) as quantity"),
                    DB::raw("COUNT(CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN 1 END) as count")
                )
                ->when($request->warehouse_id, function ($query, $warehouseId) {
                    return $query->where('purchases.warehouse_id', '=', $warehouseId);
                })
                ->groupBy('purchase_details.product_id', 'purchase_details.warehouse_id', 'purchase_details.product_variant_id')
                ->first();
            Log::info('purchases', [$purchase]);

            $purchased_product_avg_cost = 0;

            if($purchase != null){
                $purchased_product_avg_cost = ($purchase->quantity > 0) ? $purchase->amount / $purchase->quantity : 0;
            }

            $totalQuantitySoldReturns = SaleReturnDetails::join('sale_returns', 'sale_returns.id', '=', 'sale_return_details.sale_return_id')
                ->where('sale_return_details.product_id', $productId)
                ->where('combo_type','!=',ComboType::COMBO_MAIN)
                ->when($isVariant, function ($query) use ($productVariantId) {
                    return $query->where('sale_return_details.product_variant_id', $productVariantId);
                })
                ->whereBetween('sale_returns.date', [$request->from, $request->to])
                ->when($request->warehouse_id, function ($query, $warehouseId) {
                    return $query->where('sale_returns.warehouse_id', '=', $warehouseId);
                })
                ->select(
                    'sale_unit_id as unit_id',
                    'sale_return_details.currency_id as currency_id',
                    DB::raw("SUM(CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN quantity ELSE 0 END) as quantity"),
                    DB::raw("SUM(CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN sale_return_details.price ELSE 0 END) as amount"),
                    DB::raw("COUNT(CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN 1 END) as count")
                )
                ->groupBy('sale_unit_id', 'sale_return_details.price', 'sale_return_details.currency_id')
                ->get();

            $data_sales_return = ProductService::unitSaleCheckProfit($totalQuantitySoldReturns, $productId, true)['data'];
            $totalSoldsReturnPrice = $data_sales_return['amount'];
            $totalSoldsReturnQuantity = $data_sales_return['totalQuantity'];
            $countReturn = $data_sales_return['count'];

            $cog_of_goods_sales_return += ($totalSoldsReturnQuantity * $purchased_product_avg_cost);
        }

        return [
            'cog_of_goods_sales_return' => $cog_of_goods_sales_return,
        ];
    }

    //-------------------- report_top_products -------------\\

    public function report_top_products(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'Top_products', Product::class);

        $Role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($Role->id)->inRole('record_view');
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;

        $products_data = SaleDetail::join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->where('combo_type','!=',ComboType::COMBO_MAIN)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('sales.user_id', '=', Auth::user()->id);
                }
            })
            ->whereBetween('sale_details.date', [$request->from, $request->to])
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where('products.name', 'LIKE', "%{$request->search}%")
                        ->orWhere('products.code', 'LIKE', "%{$request->search}%");
                });
            })
            ->select(
                'products.name as name',
                'products.code as code',
                'sales.currency_id as currency_id',
                DB::raw('count(*) as total_sales'),
                DB::raw('sum(sale_details.total_in_base_currency) as total_in_base_currency') // Assuming this field is correct
            )
            ->groupBy('products.name', 'sales.currency_id'); // Group by currency_id too

        $totalRows = $products_data->get()->count();


        if ($perPage == "-1") {
            $perPage = $totalRows;
        }

        $products = $products_data->offset($offSet)->limit($perPage)  ->orderBy('total_sales', 'desc')  ->get();

        $total = 0;
        $total_sales = 0;
        foreach ($products as $product) {
            $product->totals = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($product->total_in_base_currency) . ' ' . Currency::where('default_currency', '=', true)->first()->code;
            $total += $product->total_in_base_currency;
            $total_sales += $product->total_sales;
        }


        return response()->json([
            'sum_by_currencies' => $total . ' ' . Currency::where('default_currency', '=', true)->first()->code,
            'products' => $products,
            'total_sales' => $total_sales,
            'totalRows' => $totalRows,
        ]);
    }



    //-------------------- report_top_customers -------------\\

    public function report_top_customers(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'Top_customers', People::class);

        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;

        $customers_count = Sale::where('sales.deleted_at', '=', null)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('sales.user_id', '=', Auth::user()->id);
                }
            })

            ->join('people', 'sales.people_id', '=', 'people.id')
            ->select(DB::raw('people.name'), DB::raw("count(*) as total_sales"))
            ->groupBy('people.name')->get();

        $totalRows = $customers_count->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }

        $customers_data = Sale::where('sales.deleted_at', '=', null)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('sales.user_id', '=', Auth::user()->id);
                }
            })

            ->join('people', 'sales.people_id', '=', 'people.id')
            ->select(
                'sales.currency_id',
                DB::raw('people.name as name'),
                DB::raw('people.phone as phone'),
                DB::raw('people.email as email'),
                DB::raw("count(*) as total_sales"),
                DB::raw('sum(GrandTotal / rate) as total'),
            )
            ->groupBy('people.name');

        $customers = $customers_data->offset($offSet)
            ->limit($perPage)
            ->orderBy('total_sales', 'desc')
            ->get();
        $total = 0;
        $total_sales = 0;
        foreach ($customers as $customer) {
            $customer->totals = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($customer->total) . ' ' . Currency::where('default_currency', '=', true)->first()->code;
            $total += $customer->total;
            $total_sales += $customer->total_sales;
        }

        return response()->json([
            'total' => round($total, 2) . ' ' . Currency::where('default_currency', '=', true)->first()->code,
            'customers' => $customers,
            'total_sales' => $total_sales,
            'totalRows' => $totalRows,
        ]);
    }


    //----------------- Users Report -----------------------\\

    public function users_Report(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'users_report', User::class);

        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;
        $data = array();

        $users = User::where(function ($query) use ($request) {
            return $query->when($request->filled('search'), function ($query) use ($request) {
                return $query->where('username', 'LIKE', "%{$request->search}%");
            });
        });

        $totalRows = $users->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $users = $users->offset($offSet)->limit($perPage)->orderBy($order, $dir)->get();

        foreach ($users as $user) {
            $item['total_sales'] = DB::table('sales')
                ->where('deleted_at', '=', null)
                ->where('user_id', $user->id)
                ->count();

            $item['total_purchases'] = DB::table('purchases')
                ->where('deleted_at', '=', null)
                ->where('user_id', $user->id)
                ->count();

            $item['total_quotations'] = DB::table('quotations')
                ->where('deleted_at', '=', null)
                ->where('user_id', $user->id)
                ->count();

            $item['total_return_sales'] = DB::table('sale_returns')
                ->where('deleted_at', '=', null)
                ->where('user_id', $user->id)
                ->count();

            $item['total_return_purchases'] = DB::table('purchase_returns')
                ->where('deleted_at', '=', null)
                ->where('user_id', $user->id)
                ->count();

            $item['total_transfers'] = DB::table('transfers')
                ->where('deleted_at', '=', null)
                ->where('user_id', $user->id)
                ->count();

            $item['total_adjustments'] = DB::table('adjustments')
                ->where('deleted_at', '=', null)
                ->where('user_id', $user->id)
                ->count();

            $item['id'] = $user->id;
            $item['username'] = $user->username;
            $data[] = $item;
        }

        return response()->json([
            'report' => $data,
            'totalRows' => $totalRows,
        ]);
    }


    //-------------------- Get Sales By user -------------\\

    public function get_sales_by_user(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'users_report', User::class);
        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $sales = Sale::where('deleted_at', '=', null)->with('user', 'people', 'warehouse')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->where('user_id', $request->id)
            // Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where('Ref', 'LIKE', "%{$request->search}%")
                        ->orWhere('statut', 'LIKE', "%{$request->search}%")
                        ->orWhere('payment_statut', 'like', "%{$request->search}%")
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('people', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });

        $totalRows = $sales->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $sales = $sales->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        $data = [];
        foreach ($sales as $sale) {
            $formatedDate = DateFormatter::format($sale->date);

            $item['username'] = $sale['user']->username;
            $item['client_name'] = $sale['people']->name;
            $item['warehouse_name'] = $sale['warehouse']->name;
            $item['date'] = $formatedDate;
            $item['Ref'] = $sale->Ref;
            $item['sale_id'] = $sale->id;
            $item['statut'] = $sale->statut;
            $item['GrandTotal'] = $sale->GrandTotal . ' ' . CurrencyService::getStoredCurrency($sale->currency_id);

            $item['shipping_status'] = $sale->shipping_status ?? '';

            $data[] = $item;
        }
        return response()->json([
            'totalRows' => $totalRows,
            'sales' => $data,
        ]);
    }

    //-------------------- Get Quotations By user -------------\\

    public function get_quotations_by_user(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'users_report', User::class);
        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');
        $data = array();

        $Quotations = Quotation::with('people', 'warehouse', 'user')
            ->where('deleted_at', '=', null)
            ->where('user_id', $request->id)
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            //Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where('Ref', 'LIKE', "%{$request->search}%")
                        ->orWhere('statut', 'LIKE', "%{$request->search}%")
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('people', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });

        $totalRows = $Quotations->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $Quotations = $Quotations->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($Quotations as $Quotation) {
            $formatedDate = DateFormatter::format($Quotation->date);

            $item['id'] = $Quotation->id;
            $item['date'] = $formatedDate;
            $item['Ref'] = $Quotation->Ref;
            $item['statut'] = $Quotation->statut;
            $item['username'] = $Quotation['user']->username;
            $item['warehouse_name'] = $Quotation['warehouse']->name;
            $item['client_name'] = $Quotation['people']->name;
            $item['GrandTotal'] = $Quotation->GrandTotal . ' ' . CurrencyService::getStoredCurrency($Quotation->currency_id);

            $data[] = $item;
        }

        return response()->json([
            'quotations' => $data,
            'totalRows' => $totalRows,
        ]);
    }

    //-------------------- Get Purchases By user -------------\\

    public function get_purchases_by_user(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'users_report', User::class);
        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;
        $data = array();

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $purchases = Purchase::where('deleted_at', '=', null)
            ->with('user', 'people', 'warehouse')
            ->where('user_id', $request->id)
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            // Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where('Ref', 'LIKE', "%{$request->search}%")
                        ->orWhere('statut', 'LIKE', "%{$request->search}%")
                        ->orWhere('payment_statut', 'like', "$request->search")
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('people', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });

        $totalRows = $purchases->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $purchases = $purchases->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($purchases as $purchase) {
            $item['Ref'] = $purchase->Ref;
            $item['purchase_id'] = $purchase->id;
            $item['username'] = $purchase['user']->username;
            $item['provider_name'] = $purchase['people']->name;
            $item['warehouse_name'] = $purchase['warehouse']->name;
            $item['statut'] = $purchase->statut;
            $item['GrandTotal'] = $purchase->GrandTotal . ' ' . CurrencyService::getStoredCurrency($purchase->currency_id);


            $data[] = $item;
        }

        return response()->json([
            'totalRows' => $totalRows,
            'purchases' => $data,
        ]);
    }

    //-------------------- Get sale Returns By user -------------\\

    public function get_sales_return_by_user(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'users_report', User::class);
        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;
        $data = array();

        //  Check If User Has Permission Show All Records
        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $SaleReturn = SaleReturn::where('deleted_at', '=', null)->with('user', 'people', 'warehouse')
            ->where('user_id', $request->id)
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            // Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where('Ref', 'LIKE', "%{$request->search}%")
                        ->orWhere('statut', 'LIKE', "%{$request->search}%")
                        ->orWhere('payment_statut', 'like', "$request->search")
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('people', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });

        $totalRows = $SaleReturn->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $SaleReturn = $SaleReturn->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($SaleReturn as $Sale_Return) {
            $item['Ref'] = $Sale_Return->Ref;
            $item['return_sale_id'] = $Sale_Return->id;
            $item['statut'] = $Sale_Return->statut;
            $item['username'] = $Sale_Return['user']->username;
            $item['client_name'] = $Sale_Return['people']->name;
            $item['warehouse_name'] = $Sale_Return['warehouse']->name;
            $item['GrandTotal'] = $Sale_Return->GrandTotal . ' ' . CurrencyService::getStoredCurrency($Sale_Return->currency_id);


            $data[] = $item;
        }

        return response()->json([
            'totalRows' => $totalRows,
            'sales_return' => $data,
        ]);
    }

    //-------------------- Get purchase Returns By user -------------\\

    public function get_purchase_return_by_user(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'users_report', User::class);

        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;
        $data = array();

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $PurchaseReturn = PurchaseReturn::where('deleted_at', '=', null)
            ->with('user', 'people', 'warehouse')
            ->where('user_id', $request->id)
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            // Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where('Ref', 'LIKE', "%{$request->search}%")
                        ->orWhere('statut', 'LIKE', "%{$request->search}%")
                        ->orWhere('payment_statut', 'like', "$request->search")
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('people', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });

        $totalRows = $PurchaseReturn->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $PurchaseReturn = $PurchaseReturn->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($PurchaseReturn as $Purchase_Return) {
            $item['Ref'] = $Purchase_Return->Ref;
            $item['return_purchase_id'] = $Purchase_Return->id;
            $item['statut'] = $Purchase_Return->statut;
            $item['username'] = $Purchase_Return['user']->username;
            $item['provider_name'] = $Purchase_Return['people']->name;
            $item['warehouse_name'] = $Purchase_Return['warehouse']->name;
            $item['GrandTotal'] = $Purchase_Return->GrandTotal . ' ' . CurrencyService::getStoredCurrency($Purchase_Return->currency_id);


            $data[] = $item;
        }

        return response()->json([
            'totalRows' => $totalRows,
            'purchases_return' => $data,
        ]);
    }

    //-------------------- Get transfers By user -------------\\

    public function get_transfer_by_user(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'users_report', User::class);

        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;
        $data = array();

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $transfers = Transfer::with('from_warehouse', 'to_warehouse')
            ->with('user')
            ->where('user_id', $request->id)
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            // Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where('Ref', 'LIKE', "%{$request->search}%")
                        ->orWhere('statut', 'LIKE', "%{$request->search}%")
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('from_warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('to_warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });

        $totalRows = $transfers->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $transfers = $transfers->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($transfers as $transfer) {
            $formatedDate = DateFormatter::format($transfer->date);

            $item['id'] = $transfer->id;
            $item['date'] = $formatedDate;
            $item['Ref'] = $transfer->Ref;
            $item['username'] = $transfer['user']->username;
            $item['from_warehouse'] = $transfer['from_warehouse']->name;
            $item['to_warehouse'] = $transfer['to_warehouse']->name;
            $item['GrandTotal'] = $transfer->GrandTotal . ' ' . CurrencyService::getStoredCurrency($transfer->currency_id);
            $item['items'] = $transfer->items;
            $item['statut'] = $transfer->statut;

            $data[] = $item;
        }
        return response()->json([
            'totalRows' => $totalRows,
            'transfers' => $data,
        ]);
    }

    //-------------------- Get adjustment By user -------------\\

    public function get_adjustment_by_user(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'users_report', User::class);

        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;
        $data = array();

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $Adjustments = Adjustment::with('warehouse')
            ->with('user')
            ->where('user_id', $request->id)
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            // Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where('Ref', 'LIKE', "%{$request->search}%")
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });

        $totalRows = $Adjustments->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $Adjustments = $Adjustments->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($Adjustments as $Adjustment) {
            $formatedDate = DateFormatter::format($Adjustment->date);

            $item['id'] = $Adjustment->id;
            $item['username'] = $Adjustment['user']->username;
            $item['date'] = $formatedDate;
            $item['Ref'] = $Adjustment->Ref;
            $item['warehouse_name'] = $Adjustment['warehouse']->name;
            $item['items'] = $Adjustment->items;
            $data[] = $item;
        }

        return response()->json([
            'totalRows' => $totalRows,
            'adjustments' => $data,
        ]);
    }

    public function stock_Report(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'stock_report', Product::class);

        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;
        $data = array();

        $user_auth = auth()->user();
        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::whereNull('deleted_at')->get(['id', 'name']);
            $warehouses_id = Warehouse::whereNull('deleted_at')->pluck('id')->toArray();
        } else {
            $warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::whereNull('deleted_at')->whereIn('id', $warehouses_id)->get(['id', 'name']);
        }
        $products_data = Product::with('unit', 'category', 'warehouses', 'brand', 'variants')
            ->whereNull('deleted_at')
            ->where(function ($query) use ($request) {
                // Apply search filters
                $query->when($request->filled('search'), function ($query) use ($request) {
                    $query->where('products.name', 'LIKE', "%{$request->search}%")
                        ->orWhere('products.code', 'LIKE', "%{$request->search}%")
                        ->orWhereHas('category', function ($q) use ($request) {
                            $q->where('name', 'LIKE', "%{$request->search}%");
                        });
                });
            })
            // Filter products with quantity > 0 in product_warehouse
            ->whereHas('warehouses', function ($query) use ($warehouses_id, $request) {
                $query->whereIn('warehouse_id', $warehouses_id)
                    ->where('qte', '>', 0)
                    ->when($request->filled('warehouse_id'), function ($query) use ($request) {
                        $query->where('warehouse_id', $request->warehouse_id);
                    });
            });

        $totalRows = $products_data->get()->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $products = $products_data->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();

        $sumQuantities = 0;
        $sumLastPurchaseCostByCurrency = [];
        $averageCostInDifferentCurrencies = [];
        $sumPriceInDifferetnCurrency = [];
        $sumAvergaeCost = 0;

        foreach ($products as $product) {
            $total_qty = 0;

            if (!$product->is_variant) {
                // Check if warehouse_id is provided
                $product_warehouse_data = product_warehouse::where('product_id', $product->id)
                    ->whereNull('deleted_at')
                    ->whereIn('warehouse_id', $warehouses_id)
                    ->when($request->filled('warehouse_id'), function ($query) use ($request) {
                        return $query->where('warehouse_id', $request->warehouse_id);
                    })
                    ->select('product_id', DB::raw('SUM(qte) as total_qty'))
                    ->groupBy('product_id')
                    ->get();

                // Sum quantities across warehouses
                foreach ($product_warehouse_data as $product_warehouse) {
                    $total_qty += $product_warehouse->total_qty;
                    $sumQuantities += $product_warehouse->total_qty;
                }

                $last_purchase = PurchaseDetail::select('total_cost', 'currency_id')
                    ->where('product_id', $product->id)
                    ->where('combo_type','!=',ComboType::COMBO_MAIN)
                    ->orderByDesc('id')
                    ->first();

                if ($last_purchase) {
                    $last_purchase_cost = $last_purchase->total_cost;
                    $currencyId = $last_purchase->currency_id;
                } else {
                    $last_purchase_cost = null;
                    $currencyId = null;
                }

                $lastPurchaseCurrency = Currency::where('id', $currencyId)->value('code');
                if (!isset($sumLastPurchaseCostByCurrency[$lastPurchaseCurrency])) {
                    $sumLastPurchaseCostByCurrency[$lastPurchaseCurrency] = 0;
                }
                $sumLastPurchaseCostByCurrency[$lastPurchaseCurrency] += $last_purchase_cost;

                $average_cost = ProductService::remainingAverageCost($product->id);
                if (!isset($averageCostInDifferentCurrencies[$product->price_currency_id])) {
                    $averageCostInDifferentCurrencies[$product->price_currency_id] = 0;
                }
                $averageCostInDifferentCurrencies[$product->price_currency_id] += $average_cost;

                $sumAvergaeCost += $average_cost;
                if ($total_qty > 0) {

                    $data[] = [
                        'id' => $product->id,
                        'code' => $product->code,
                        'name' => $product->name,
                        'category' => $product['category']->name,
                        'price' => round($product->price, 2) . ' ' . CurrencyService::getStoredCurrency($product->price_currency_id),
                        'quantity' => round($total_qty, 2) . ' ' . $product['unit']->ShortName,
                        'last_purchase_cost' => round($last_purchase_cost, 2) . ' ' . $lastPurchaseCurrency,
                        'average_cost' => round($average_cost, 2) . ' ' . CurrencyService::getStoredCurrency($product->price_currency_id)
                    ];
                }
            } else {
                foreach ($product->variants as $variant) {
                    $variant_qty = 0;

                    $variant_warehouse_data = product_warehouse::where('product_id', $product->id)
                        ->where('product_variant_id', $variant->id)
                        ->whereNull('deleted_at')
                        ->whereIn('warehouse_id', $warehouses_id)
                        ->when($request->filled('warehouse_id'), function ($query) use ($request) {
                            return $query->where('warehouse_id', $request->warehouse_id);
                        })
                        ->select('product_variant_id', DB::raw('SUM(qte) as total_qty'))
                        ->groupBy('product_variant_id')
                        ->get();

                    foreach ($variant_warehouse_data as $variant_warehouse) {
                        $variant_qty += $variant_warehouse->total_qty;
                        $sumQuantities += $variant_warehouse->total_qty;
                    }

                    $last_purchase = PurchaseDetail::select('total_cost', 'currency_id')
                        ->where('product_id', $product->id)
                        ->where('product_variant_id', $variant->id)
                        ->where('combo_type','!=',ComboType::COMBO_MAIN)
                        ->orderByDesc('id')
                        ->first();

                    if ($last_purchase) {
                        $last_purchase_cost = $last_purchase->total_cost;
                        $currencyId = $last_purchase->currency_id;
                    } else {
                        $last_purchase_cost = null;
                        $currencyId = null;
                    }

                    $lastPurchaseCurrency = Currency::where('id', $currencyId)->value('code');
                    if (!isset($sumLastPurchaseCostByCurrency[$lastPurchaseCurrency])) {
                        $sumLastPurchaseCostByCurrency[$lastPurchaseCurrency] = 0;
                    }
                    $sumLastPurchaseCostByCurrency[$lastPurchaseCurrency] += $last_purchase_cost;

                    $average_cost = ProductService::remainingAverageCostVariant($product->id, $variant->id);
                    if (!isset($averageCostInDifferentCurrencies[$product->price_currency_id])) {
                        $averageCostInDifferentCurrencies[$product->price_currency_id] = 0;
                    }
                    $averageCostInDifferentCurrencies[$product->price_currency_id] += $average_cost;

                    $sumAvergaeCost += $average_cost;
                    if ($variant_qty > 0) {

                        $data[] = [
                            'id' => $product->id,
                            'code' => $product->code,
                            'name' => "[{$variant->name}] {$product->name}",
                            'category' => $product['category']->name,
                            'price' => round($product->price, 2) . ' ' . CurrencyService::getStoredCurrency($product->price_currency_id),
                            'quantity' => round($variant_qty, 2) . ' ' . $product['unit']->ShortName,
                            'last_purchase_cost' => round($last_purchase_cost, 2) . ' ' . $lastPurchaseCurrency,
                            'average_cost' => round($average_cost, 2) . ' ' . CurrencyService::getStoredCurrency($product->price_currency_id)
                        ];
                    }
                }
            }
        }

        // Prepare the total data for response
        $sumLastPurchaseCostFormatted = implode(' | ', array_map(function ($currency, $amount) {
            return $amount . ' ' . $currency;
        }, array_keys($sumLastPurchaseCostByCurrency), $sumLastPurchaseCostByCurrency));

        $sumPriceInDifferetnCurrencyFormatted = [];
        foreach ($sumPriceInDifferetnCurrency as $currency_id => $amount) {
            $currencyCode = CurrencyService::getStoredCurrency($currency_id);
            $roundedAmount = round($amount, 2);
            $sumPriceInDifferetnCurrencyFormatted[] = "{$roundedAmount} {$currencyCode}";
        }

        $averageCostInDifferentCurrenciesFormatted = [];
        foreach ($averageCostInDifferentCurrencies as $currency_id => $amount) {
            $currencyCode = CurrencyService::getStoredCurrency($currency_id);
            $roundedAmount = round($amount, 2);
            $averageCostInDifferentCurrenciesFormatted[] = "{$roundedAmount} {$currencyCode}";
        }

        return response()->json([
            'report' => $data,
            'totalRows' => $totalRows,
            'warehouses' => $warehouses,
            'sum_quantity' => $sumQuantities,
            'sum_price' => !empty($sumPriceInDifferetnCurrencyFormatted) ? implode(' | ', $sumPriceInDifferetnCurrencyFormatted) : '',
            'sum_average_cost' => !empty($averageCostInDifferentCurrenciesFormatted) ? implode(' | ', $averageCostInDifferentCurrenciesFormatted) : '',
            'sum_last_purchse_cost' => $sumLastPurchaseCostFormatted
        ]);
    }

    //-------------------- Get Sales By product -------------\\

    public function get_sales_by_product(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'stock_report', Product::class);
        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $sale_details_data = SaleDetail::with('product', 'sale', 'sale.people', 'sale.warehouse')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->whereHas('sale', function ($q) {
                        $q->where('user_id', '=', Auth::user()->id);
                    });
                }
            })
         
            ->where('product_id', $request->id)
            // Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where(function ($query) use ($request) {
                        return $query->whereHas('sale.people', function ($q) use ($request) {
                            $q->where('name', 'LIKE', "%{$request->search}%");
                        });
                    })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('sale.warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('sale', function ($q) use ($request) {
                                $q->where('Ref', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('product', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });

        $totalRows = $sale_details_data->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $sale_details = $sale_details_data->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        $data = [];
        foreach ($sale_details as $detail) {

            //check if detail has sale_unit_id Or Null
            if ($detail->sale_unit_id !== null) {
                $unit = Unit::where('id', $detail->sale_unit_id)->first();
            } else {
                $product_unit_sale_id = Product::with('unitSale')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
            }

            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $product_name = $productsVariants->name . '-' . $detail['product']['name'];
            } else {
                $product_name = $detail['product']['name'];
            }
            $formatedDate = DateFormatter::format($detail->date);

            $item['date'] = $formatedDate;
            $item['Ref'] = $detail['sale']->Ref;
            $item['sale_id'] = $detail['sale']->id;
            $item['client_name'] = $detail['sale']['people']->name ?? 'NA';
            $item['warehouse_name'] = $detail['sale']['warehouse']->name ?? 'NA';
            $item['quantity'] = $detail->quantity . ' ' . $unit->ShortName;
            $item['price'] = $detail->price . ' ' . CurrencyService::getStoredCurrency($detail['sale']->currency_id);
            $item['total'] = $detail->total . ' ' . CurrencyService::getStoredCurrency($detail['sale']->currency_id);
            $item['product_name'] = $product_name;
            $item['unit_sale'] = $unit->ShortName;

            $data[] = $item;
        }
        return response()->json([
            'totalRows' => $totalRows,
            'sales' => $data,
        ]);
    }

    //-------------------- Get quotations By product -------------\\

    public function get_quotations_by_product(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'stock_report', Product::class);
        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $quotation_details_data = QuotationDetail::with('product', 'quotation', 'quotation.people', 'quotation.warehouse')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->whereHas('quotation', function ($q) {
                        $q->where('user_id', '=', Auth::user()->id);
                    });
                }
            })
            ->where('product_id', $request->id)
            // Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where(function ($query) use ($request) {
                        return $query->whereHas('quotation.people', function ($q) use ($request) {
                            $q->where('name', 'LIKE', "%{$request->search}%");
                        });
                    })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('quotation.warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('quotation', function ($q) use ($request) {
                                $q->where('Ref', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('product', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });

        $totalRows = $quotation_details_data->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $quotation_details = $quotation_details_data->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        $data = [];
        foreach ($quotation_details as $detail) {

            //check if detail has sale_unit_id Or Null
            if ($detail->sale_unit_id !== null) {
                $unit = Unit::where('id', $detail->sale_unit_id)->first();
            } else {
                $product_unit_sale_id = Product::with('unitSale')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
            }

            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $product_name = $productsVariants->name . '-' . $detail['product']['name'];
            } else {
                $product_name = $detail['product']['name'];
            }
            $formatedDate = DateFormatter::format($detail['quotation']->date);

            $item['date'] = $formatedDate;
            $item['Ref'] = $detail['quotation']->Ref;
            $item['quotation_id'] = $detail['quotation']->id;
            $item['client_name'] = $detail['quotation']['people']->name;
            $item['warehouse_name'] = $detail['quotation']['warehouse']->name;
            $item['quantity'] = $detail->quantity . ' ' . $unit->ShortName;
            $item['price'] = $detail->price . ' ' . CurrencyService::getStoredCurrency($detail['product']->currency_id);
            $item['total'] = $detail->total . ' ' . CurrencyService::getStoredCurrency($detail['product']->currency_id);
            $item['product_name'] = $product_name;
            $item['unit_sale'] = $unit->ShortName;

            $data[] = $item;
        }
        return response()->json([
            'totalRows' => $totalRows,
            'quotations' => $data,
        ]);
    }

    //-------------------- Get purchases By product -------------\\

    public function get_purchases_by_product(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'stock_report', Product::class);
        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $purchase_details_data = PurchaseDetail::with('product', 'purchase', 'purchase.people', 'purchase.warehouse')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->whereHas('purchase', function ($q) {
                        $q->where('user_id', '=', Auth::user()->id);
                    });
                }
            })

            ->where('product_id', $request->id)
            // Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where(function ($query) use ($request) {
                        return $query->whereHas('purchase.people', function ($q) use ($request) {
                            $q->where('name', 'LIKE', "%{$request->search}%");
                        });
                    })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('purchase.warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('purchase', function ($q) use ($request) {
                                $q->where('Ref', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('product', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });

        $totalRows = $purchase_details_data->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $purchase_details = $purchase_details_data->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        $data = [];
        foreach ($purchase_details as $detail) {

            //-------check if detail has purchase_unit_id Or Null
            if ($detail->purchase_unit_id !== null) {
                $unit = Unit::where('id', $detail->purchase_unit_id)->first();
            } else {
                $product_unit_purchase_id = Product::with('unitPurchase')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
            }

            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $product_name = $productsVariants->name . '-' . $detail['product']['name'];
            } else {
                $product_name = $detail['product']['name'];
            }
            $formatedDate = DateFormatter::format($detail['purchase']->date);

            $item['date'] = $formatedDate;
            $item['Ref'] = $detail['purchase']->Ref;
            $item['purchase_id'] = $detail['purchase']->id;
            $item['provider_name'] = $detail['purchase']['people']->name;
            $item['warehouse_name'] = $detail['purchase']['warehouse']->name;
            $item['quantity'] = $detail->quantity . ' ' . $unit->ShortName;
            $item['cost'] = $detail->cost . ' ' . CurrencyService::getStoredCurrency($detail['purchase']->currency_id);
            $item['total'] = $detail->total . ' ' . CurrencyService::getStoredCurrency($detail['purchase']->currency_id);
            $item['product_name'] = $product_name;
            $item['unit_purchase'] = $unit->ShortName;

            $data[] = $item;
        }
        return response()->json([
            'totalRows' => $totalRows,
            'purchases' => $data,
        ]);
    }

    //-------------------- Get purchases return By product -------------\\

    public function get_purchase_return_by_product(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'stock_report', Product::class);
        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $purchase_return_details_data = PurchaseReturnDetails::with('product', 'PurchaseReturn', 'PurchaseReturn.people', 'PurchaseReturn.warehouse')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->whereHas('PurchaseReturn', function ($q) {
                        $q->where('user_id', '=', Auth::user()->id);
                    });
                }
            })
            ->where('product_id', $request->id)
            // Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where(function ($query) use ($request) {
                        return $query->whereHas('PurchaseReturn.people', function ($q) use ($request) {
                            $q->where('name', 'LIKE', "%{$request->search}%");
                        });
                    })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('PurchaseReturn.warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('PurchaseReturn', function ($q) use ($request) {
                                $q->where('Ref', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('product', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });

        $totalRows = $purchase_return_details_data->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $purchase_return_details = $purchase_return_details_data->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        $data = [];
        foreach ($purchase_return_details as $detail) {
            //-------check if detail has purchase_unit_id Or Null
            if ($detail->purchase_unit_id !== null) {
                $unit = Unit::where('id', $detail->purchase_unit_id)->first();
            } else {
                $product_unit_purchase_id = Product::with('unitPurchase')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
            }

            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $product_name = $productsVariants->name . '-' . $detail['product']['name'];
            } else {
                $product_name = $detail['product']['name'];
            }
            $formatedDate = DateFormatter::format($detail['PurchaseReturn']->date);

            $item['date'] = $formatedDate;
            $item['Ref'] = $detail['PurchaseReturn']->Ref;
            $item['return_purchase_id'] = $detail['PurchaseReturn']->id;
            $item['provider_name'] = $detail['PurchaseReturn']['people']->name;
            $item['warehouse_name'] = $detail['PurchaseReturn']['warehouse']->name;
            $item['quantity'] = $detail->quantity . ' ' . $unit->ShortName;
            $item['cost'] = $detail->cost . ' ' . CurrencyService::getStoredCurrency($detail->currency_id);
            $item['total'] = $detail->total . ' ' . CurrencyService::getStoredCurrency($detail->currency_id);
            $item['product_name'] = $product_name;
            $item['unit_purchase'] = $unit->ShortName;

            $data[] = $item;
        }
        return response()->json([
            'totalRows' => $totalRows,
            'purchases_return' => $data,
        ]);
    }

    //-------------------- Get sales return By product -------------\\

    public function get_sales_return_by_product(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'stock_report', Product::class);
        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $Sale_Return_details_data = SaleReturnDetails::with('product', 'SaleReturn', 'SaleReturn.people', 'SaleReturn.warehouse')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->whereHas('SaleReturn', function ($q) {
                        $q->where('user_id', '=', Auth::user()->id);
                    });
                }
            })
            ->where('product_id', $request->id)
            // Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where(function ($query) use ($request) {
                        return $query->whereHas('SaleReturn.people', function ($q) use ($request) {
                            $q->where('name', 'LIKE', "%{$request->search}%");
                        });
                    })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('SaleReturn.warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('SaleReturn', function ($q) use ($request) {
                                $q->where('Ref', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('product', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });

        $totalRows = $Sale_Return_details_data->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $Sale_Return_details = $Sale_Return_details_data->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        $data = [];
        foreach ($Sale_Return_details as $detail) {

            //check if detail has sale_unit_id Or Null
            if ($detail->sale_unit_id !== null) {
                $unit = Unit::where('id', $detail->sale_unit_id)->first();
            } else {
                $product_unit_sale_id = Product::with('unitSale')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
            }

            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $product_name = $productsVariants->name . '-' . $detail['product']['name'];
            } else {
                $product_name = $detail['product']['name'];
            }
            $formatedDate = DateFormatter::format($detail['SaleReturn']->date);

            $item['date'] = $formatedDate;
            $item['Ref'] = $detail['SaleReturn']->Ref;
            $item['return_sale_id'] = $detail['SaleReturn']->id;
            $item['client_name'] = $detail['SaleReturn']['people']->name;
            $item['warehouse_name'] = $detail['SaleReturn']['warehouse']->name;
            $item['quantity'] = $detail->quantity . ' ' . $unit->ShortName;
            $item['price'] = $detail->price . ' ' . CurrencyService::getStoredCurrency($detail['saleReturn']->currency_id);
            $item['total'] = $detail->total . ' ' . CurrencyService::getStoredCurrency($detail['saleReturn']->currency_id);
            $item['product_name'] = $product_name;
            $item['unit_sale'] = $unit->ShortName;

            $data[] = $item;
        }
        return response()->json([
            'totalRows' => $totalRows,
            'sales_return' => $data,
        ]);
    }
    public function get_transfer_by_product(request $request)
    {
        $this->authorizeForUser($request->user('api'), 'stock_report', Product::class);
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $transfer_details_data = TransferDetail::with('product', 'transfer', 'transfer.from_warehouse', 'transfer.to_warehouse')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->whereHas('transfer', function ($q) {
                        $q->where('user_id', '=', Auth::user()->id);
                    });
                }
            })
            
            ->where('product_id', $request->id)
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->whereHas('transfer.from_warehouse', function ($q) use ($request) {
                        $q->where('name', 'LIKE', "%{$request->search}%");
                    })
                        ->orWhereHas('transfer.to_warehouse', function ($q) use ($request) {
                            $q->where('name', 'LIKE', "%{$request->search}%");
                        })
                        ->orWhereHas('transfer', function ($q) use ($request) {
                            $q->where('Ref', 'LIKE', "%{$request->search}%");
                        })
                        ->orWhereHas('product', function ($q) use ($request) {
                            $q->where('name', 'LIKE', "%{$request->search}%");
                        });
                });
            });

        $totalRows = $transfer_details_data->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $transfer_details = $transfer_details_data->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        $data = [];
        foreach ($transfer_details as $detail) {

            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $product_name = $productsVariants->name . '-' . $detail['product']['name'];
            } else {
                $product_name = $detail['product']['name'];
            }
            $formatedDate = DateFormatter::format($detail['transfer']->date);

            $item['date'] = $formatedDate;
            $item['Ref'] = $detail['transfer']->Ref;
            $item['from_warehouse'] = $detail['transfer']['from_warehouse']->name;
            $item['to_warehouse'] = $detail['transfer']['to_warehouse']->name;
            $item['product_name'] = $product_name;
            $item['quantity'] = $detail->quantity;

            $data[] = $item;
        }

        return response()->json([
            'totalRows' => $totalRows,
            'transfers' => $data,
        ]);
    }


    //-------------------- Get adjustments By product -------------\\

    public function get_adjustment_by_product(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'stock_report', Product::class);
        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $adjustment_details_data = AdjustmentDetail::with('product', 'adjustment', 'adjustment.warehouse')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->whereHas('adjustment', function ($q) {
                        $q->where('user_id', '=', Auth::user()->id);
                    });
                }
            })
            ->where('product_id', $request->id)
            // Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where(function ($query) use ($request) {
                        return $query->whereHas('adjustment.warehouse', function ($q) use ($request) {
                            $q->where('name', 'LIKE', "%{$request->search}%");
                        });
                    })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('adjustment', function ($q) use ($request) {
                                $q->where('Ref', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('product', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });

        $totalRows = $adjustment_details_data->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $adjustment_details = $adjustment_details_data->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        $data = [];
        foreach ($adjustment_details as $detail) {

            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $product_name = $productsVariants->name . '-' . $detail['product']['name'];
            } else {
                $product_name = $detail['product']['name'];
            }
            $formatedDate = DateFormatter::format($detail['adjustment']->date);

            $item['date'] = $formatedDate;
            $item['Ref'] = $detail['adjustment']->Ref;
            $item['warehouse_name'] = $detail['adjustment']['warehouse']->name;
            $item['product_name'] = $product_name;

            $data[] = $item;
        }
        return response()->json([
            'totalRows' => $totalRows,
            'adjustments' => $data,
        ]);
    }

    //------------- download_report_client_pdf -----------\\
    //! multiple clients at a time report
    public function download_report_multiple_client_pdf(Request $request)
    {
        // $this->authorizeForUser($request->user('api'), 'Reports_customers', Client::class);
        $clientIds = $request->input('selectedIds');
        $helpers = new helpers();
        $default_currency = Currency::where('default_currency', '=', true)->first();
        $all_clients_data = [];

        foreach ($clientIds as $client_id) {
            $client = People::where('deleted_at', '=', null)->findOrFail($client_id);
            $Sales = Sale::where('deleted_at', '=', null)
                ->where([
                    // ['payment_statut', '!=', 'paid'],
                    ['people_id', $client->id]
                ])->get();

            $sales_details = [];

            foreach ($Sales as $Sale) {
                $item_sale['date'] = $Sale['date'];
                $item_sale['Ref'] = $Sale['Ref'];
                $item_sale['GrandTotal'] = $Sale['GrandTotal'] . ' ' . CurrencyService::getStoredCurrency($Sale['currency_id']);


                $sales_details[] = $item_sale;
            }

            $data['client_name'] = $client->name;
            $data['phone'] = $client->phone;
            $data['total_sales'] = DB::table('sales')->where('deleted_at', '=', null)->where('people_id', $client->id)->count();

            // Calculate total amount
            $data_total_amount = DB::table('sales')
                ->where('sales.deleted_at', '=', null)
                ->where('sales.people_id', $client->id)
                ->join('currencies as source_currency', 'sales.currency_id', '=', 'source_currency.id')
                ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
                ->select(DB::raw('SUM(GrandTotal / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total'))
                ->first();

            $data['total_amount'] = $data_total_amount->total ?? 0;

            // Calculate total paid
            $data_total_paid = DB::table('sales')
                ->where('sales.deleted_at', '=', null)
                ->where('sales.people_id', $client->id)
                ->join('currencies as source_currency', 'sales.currency_id', '=', 'source_currency.id')
                ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
                ->select(DB::raw('SUM(paid_amount / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total'))
                ->first();

            $data['total_paid'] = $data_total_paid->total ?? 0;
            $data['due'] = $data['total_amount'] - $data['total_paid'];

            // Return amounts
            $data_total_amount_return = DB::table('sale_returns')
                ->where('sale_returns.deleted_at', '=', null)
                ->where('sale_returns.people_id', $client->id)
                ->join('currencies as source_currency', 'sale_returns.currency_id', '=', 'source_currency.id')
                ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
                ->select(DB::raw('SUM(GrandTotal / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total'))
                ->first();

            $data['total_amount_return'] = $data_total_amount_return->total ?? 0;

            $data_total_paid_return = DB::table('sale_returns')
                ->where('sale_returns.deleted_at', '=', null)
                ->where('sale_returns.people_id', $client->id)
                ->join('currencies as source_currency', 'sale_returns.currency_id', '=', 'source_currency.id')
                ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
                ->select(DB::raw('SUM(paid_amount / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total'))
                ->first();

            $data['total_paid_return'] = $data_total_paid_return->total ?? 0;
            $data['return_Due'] = $data['total_amount_return'] - $data['total_paid_return'];

            // Add this client's data to the array
            $all_clients_data[] = [
                'client' => $data,
                'sales' => $sales_details
            ];
        }

        // Render the PDF with all clients' data
        $settings = Setting::where('deleted_at', '=', null)->first();
        $pdf = view('pdf.report_client_multiple', [
            'symbol' => $default_currency->code,
            'all_clients_data' => $all_clients_data,
            'setting' => $settings,
        ])->render();

        $mpdf = new Mpdf();
        $mpdf->WriteHTML($pdf);
        $mpdf->Output('report_client_multiple.pdf', 'D');  // Output the single PDF with all clients
    }

    public function download_report_client_pdf(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'Reports_customers', People::class);

        $helpers = new helpers();
        $client = People::where('deleted_at', '=', null)->findOrFail($id);

        $default_currency = Currency::where('default_currency', '=', true)->first();
        $Sales = Sale::where('deleted_at', '=', null)
            ->where([
                // ['payment_statut', '!=', 'paid'],
                ['people_id', $id]
            ])->get();

        $sales_details = [];


        foreach ($Sales as $Sale) {

            $item_sale['date'] = $Sale['date'];
            $item_sale['Ref'] = $Sale['Ref'];
            $item_sale['GrandTotal'] = $Sale['GrandTotal'] . ' ' . CurrencyService::getStoredCurrency($Sale['currency_id']);


            $sales_details[] = $item_sale;
        }

        $data['client_name'] = $client->name;
        $data['phone'] = $client->phone;

        $data['total_sales'] = DB::table('sales')->where('deleted_at', '=', null)->where('people_id', $id)->count();


        $data_total_amount = DB::table('sales')
            ->where('sales.deleted_at', '=', null)
            ->where('sales.people_id', $client->id)
            ->join('currencies as source_currency', 'sales.currency_id', '=', 'source_currency.id')
            ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
            ->select(
                DB::raw('SUM(GrandTotal / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total')
            )->first();


        $data['total_amount'] = $data_total_amount->total ?? 0;


        $data_total_paid = DB::table('sales')
            ->where('sales.deleted_at', '=', null)
            ->where('sales.people_id', $client->id)
            ->join('currencies as source_currency', 'sales.currency_id', '=', 'source_currency.id')
            ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
            ->select(
                DB::raw('SUM(paid_amount / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total')
            )->first();

        $data['total_paid'] = $data_total_paid->total ?? 0;

        $data['due'] = $data['total_amount'] - $data['total_paid'];


        $data_total_amount_return = DB::table('sale_returns')
            ->where('sale_returns.deleted_at', '=', null)
            ->where('sale_returns.people_id', $client->id)
            ->join('currencies as source_currency', 'sale_returns.currency_id', '=', 'source_currency.id')
            ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
            ->select(
                DB::raw('SUM(GrandTotal / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total')
            )->first();

        $data['total_amount_return'] = $data_total_amount_return->total ?? 0;


        $data_total_paid_return = DB::table('sale_returns')
            ->where('sale_returns.deleted_at', '=', null)
            ->where('sale_returns.people_id', $client->id)
            ->join('currencies as source_currency', 'sale_returns.currency_id', '=', 'source_currency.id')
            ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
            ->select(
                DB::raw('SUM(paid_amount / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total')
            )->first();

        $data['total_paid_return'] = $data_total_paid_return->total ?? 0;

        $data['return_Due'] = $data['total_amount_return'] - $data['total_paid_return'];


        // $symbol = $helpers->Get_Currency();
        $settings = Setting::where('deleted_at', '=', null)->first();

        $pdf = view('pdf.report_client_pdf', [
            'symbol' => $default_currency->code,
            'client' => $data,
            'sales' => $sales_details,
            'setting' => $settings,
        ])->render();
        $mpdf = new Mpdf();
        // Load the HTML content with Arabic text
        $mpdf->WriteHTML($pdf);
        $mpdf->Output('report_client.pdf', 'D');
    }

    //------------- download_report_provider_pdf -----------\\
    //!multiple suppliers pdf at a time
    public function download_report_multiple_provider_pdf(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'Reports_suppliers', People::class);
        $default_currency = Currency::where('default_currency', '=', true)->first();
        $helpers = new helpers();
        $providerIds = $request->input('selectedIds');
        $all_providers_data = [];
        foreach ($providerIds as $providerId) {

            $provider = People::where('deleted_at', '=', null)->findOrFail($providerId);

            $purchases = Purchase::where('deleted_at', '=', null)
                ->where('payment_statut', '!=', 'paid')
                ->where('people_id', $providerId)
                ->get();

            $purchases_details = [];

            foreach ($purchases as $purchase) {

                $item_purchase['date'] = $purchase['date'];
                $item_purchase['Ref'] = $purchase['Ref'];
                $item_purchase['GrandTotal'] = $purchase['GrandTotal'] . ' ' . CurrencyService::getStoredCurrency($purchase['currency_id']);
                $purchases_details[] = $item_purchase;
            }

            $data['provider_name'] = $provider->name;
            $data['phone'] = $provider->phone;

            $data['total_purchase'] = DB::table('purchases')->where('deleted_at', '=', null)->where('people_id', $providerId)->count();




            $data_total_amount =
                DB::table('purchases')
                    ->where('purchases.deleted_at', '=', null)
                    ->where('purchases.people_id', $providerId)
                    ->join('currencies as source_currency', 'purchases.currency_id', '=', 'source_currency.id')
                    ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
                    ->select(
                        DB::raw('SUM(GrandTotal / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total')
                    )->first();





            $data['total_amount'] = $data_total_amount->total;

            $data_total_paid = DB::table('purchases')
                ->where('purchases.deleted_at', '=', null)
                ->where('purchases.people_id', $providerId)
                ->join('currencies as source_currency', 'purchases.currency_id', '=', 'source_currency.id')
                ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
                ->select(
                    DB::raw('SUM(paid_amount / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total')
                )->first();

            $data['total_paid'] = $data_total_paid->total;
            // CurrencyService::getCurrency($data['total_paid'], $purchase['currency_id']);

            $data['due'] = $data['total_amount'] - $data['total_paid'];
            // $data['due'] = CurrencyService::getCurrency($data['due'], $purchase['currency_id']);

            $data_total_amount_return = DB::table('purchase_returns')
                ->where('purchase_returns.deleted_at', '=', null)
                ->where('purchase_returns.people_id', $providerId)
                ->join('currencies as source_currency', 'purchase_returns.currency_id', '=', 'source_currency.id')
                ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
                ->select(
                    DB::raw('SUM(GrandTotal / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total')
                )->first();


            $data['total_amount_return'] = $data_total_amount_return->total;
            // CurrencyService::getCurrency($data['total_amount_return'], $purchase['currency_id']);

            $data_total_paid_return = DB::table('purchase_returns')
                ->where('purchase_returns.deleted_at', '=', null)
                ->where('purchase_returns.people_id', $providerId)
                ->join('currencies as source_currency', 'purchase_returns.currency_id', '=', 'source_currency.id')
                ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
                ->select(
                    DB::raw('SUM(paid_amount / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total')
                )->first();

            $data['total_paid_return'] = $data_total_paid_return->total;
            // CurrencyService::getCurrency($data['total_paid_return'], $purchase['currency_id']);

            $data['return_Due'] = $data['total_amount_return'] - $data['total_paid_return'];
            $all_providers_data[] = [
                'providers' => $data,
                'purchases' => $purchases_details
            ];
        }


        $settings = Setting::where('deleted_at', '=', null)->first();
        $pdf = view('pdf.report_provider_multiple', [
            'symbol' => $default_currency->code,
            'all_providers_data' => $all_providers_data,
            'setting' => $settings,
        ])->render();

        $mpdf = new Mpdf();
        $mpdf->WriteHTML($pdf);
        $mpdf->Output('report_provider_multiple.pdf', 'D');  // Output the single PDF with all clients
    }
    public function download_report_provider_pdf(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'Reports_suppliers', People::class);
        $default_currency = Currency::where('default_currency', '=', true)->first();
        $helpers = new helpers();
        $provider = People::where('deleted_at', '=', null)->findOrFail($id);

        $purchases = Purchase::where('deleted_at', '=', null)
            ->where('payment_statut', '!=', 'paid')
            ->where('people_id', $id)
            ->get();

        $purchases_details = [];

        foreach ($purchases as $purchase) {

            $item_purchase['date'] = $purchase['date'];
            $item_purchase['Ref'] = $purchase['Ref'];
            $item_purchase['GrandTotal'] = $purchase['GrandTotal'] . ' ' . CurrencyService::getStoredCurrency($purchase['currency_id']);


            $purchases_details[] = $item_purchase;
        }

        $data['provider_name'] = $provider->name;
        $data['phone'] = $provider->phone;

        $data['total_purchase'] = DB::table('purchases')->where('deleted_at', '=', null)->where('people_id', $id)->count();




        $data_total_amount =
            DB::table('purchases')
                ->where('purchases.deleted_at', '=', null)
                ->where('purchases.people_id', $id)
                ->join('currencies as source_currency', 'purchases.currency_id', '=', 'source_currency.id')
                ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
                ->select(
                    DB::raw('SUM(GrandTotal / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total')
                )->first();





        $data['total_amount'] = $data_total_amount->total;
        // CurrencyService::getCurrency($data['total_amount'], $purchase['currency_id']);

        $data_total_paid = DB::table('purchases')
            ->where('purchases.deleted_at', '=', null)
            ->where('purchases.people_id', $id)
            ->join('currencies as source_currency', 'purchases.currency_id', '=', 'source_currency.id')
            ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
            ->select(
                DB::raw('SUM(paid_amount / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total')
            )->first();

        $data['total_paid'] = $data_total_paid->total;
        // CurrencyService::getCurrency($data['total_paid'], $purchase['currency_id']);

        $data['due'] = $data['total_amount'] - $data['total_paid'];
        // $data['due'] = CurrencyService::getCurrency($data['due'], $purchase['currency_id']);

        $data_total_amount_return = DB::table('purchase_returns')
            ->where('purchase_returns.deleted_at', '=', null)
            ->where('purchase_returns.people_id', $id)
            ->join('currencies as source_currency', 'purchase_returns.currency_id', '=', 'source_currency.id')
            ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
            ->select(
                DB::raw('SUM(GrandTotal / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total')
            )->first();


        $data['total_amount_return'] = $data_total_amount_return->total;
        // CurrencyService::getCurrency($data['total_amount_return'], $purchase['currency_id']);

        $data_total_paid_return = DB::table('purchase_returns')
            ->where('purchase_returns.deleted_at', '=', null)
            ->where('purchase_returns.people_id', $id)
            ->join('currencies as source_currency', 'purchase_returns.currency_id', '=', 'source_currency.id')
            ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
            ->select(
                DB::raw('SUM(paid_amount / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)) as total')
            )->first();

        $data['total_paid_return'] = $data_total_paid_return->total;
        // CurrencyService::getCurrency($data['total_paid_return'], $purchase['currency_id']);

        $data['return_Due'] = $data['total_amount_return'] - $data['total_paid_return'];

        // $data['return_Due'] = CurrencyService::getCurrency($data['return_Due'], $purchase['currency_id']);

        // $symbol = $helpers->Get_Currency();
        $settings = Setting::where('deleted_at', '=', null)->first();

        $pdf = view('pdf.report_provider_pdf', [
            'symbol' => $default_currency->code,
            'provider' => $data,
            'purchases' => $purchases_details,
            'setting' => $settings,
        ])->render();
        $mpdf = new Mpdf();
        $mpdf->WriteHTML($pdf);
        $mpdf->Output('report_provider.pdf', 'D');
    }


    //-------------------- expense product report -------------\\
    public function expenseProductReport(Request $request)
    {
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;

        $user_auth = auth()->user();
        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);
            $array_warehouses_id = Warehouse::where('deleted_at', '=', null)->pluck('id')->toArray();
        } else {
            $array_warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $array_warehouses_id)->get(['id', 'name']);
        }

        $products_data = ExpenseProduct::with('expenseWarehouses')->whereNull('deleted_at')
            ->when($request->filled('search'), function ($query) use ($request) {
                return $query->where('name', 'LIKE', "%{$request->search}%");
            })
            ->when($request->filled('warehouse_id'), function ($query) use ($request) {
                return $query->whereHas('expenseWarehouses', function ($q) use ($request) {
                    $q->where('warehouse_id', $request->warehouse_id)
                        ->where('qte', '>', 0);
                });
            });

        $products = $products_data->get();
        $totalRows = $products_data->count();

        if ($perPage == "-1") {
            $perPage = $totalRows;
        }

        $products = $products_data->offset($offSet)->limit($perPage)->get();

        $productDetails = [];
        $totalInDifferentCurrencies = [];
        $total_expense_amount = 0;

        $total_expense_amount = 0;
        $productDetails = [];

        foreach ($products as $product) {
            Log::info('Processing Product', ['product_id' => $product->id, 'product_name' => $product->name]);

            $totalExpensesQuery = BillableExpenseDetail::join('billable_expenses', 'billable_expense_details.billable_expense_id', '=', 'billable_expenses.id')
                ->where('billable_expense_details.expense_product_id', $product->id)
                ->whereNull('billable_expenses.deleted_at')
                ->select('billable_expense_details.sub_total', 'billable_expenses.currency_id')
                ->groupBy('billable_expenses.currency_id', 'billable_expense_details.id')
                ->get();

            $productCurrencyTotals = [];
            foreach ($totalExpensesQuery as $expense) {
                $currencyId = $expense->currency_id;
                $subTotal = $expense->sub_total;

                if (!isset($productCurrencyTotals[$currencyId])) {
                    $productCurrencyTotals[$currencyId] = 0;
                }
                $productCurrencyTotals[$currencyId] += $subTotal;

                if (!isset($totalInDifferentCurrencies[$currencyId])) {
                    $totalInDifferentCurrencies[$currencyId] = 0;
                }
                $totalInDifferentCurrencies[$currencyId] += $subTotal;
            }

            $productFormattedAmounts = [];
            foreach ($productCurrencyTotals as $currencyId => $amount) {
                $currencyCode = CurrencyService::getStoredCurrency($currencyId);
                $productFormattedAmounts[] = round($amount, 2) . $currencyCode;
            }

            $productDetails[] = [
                'product_name' => $product->name,
                'expense_amount' => implode(' | ', $productFormattedAmounts),
            ];
        }

        // Format total expenses across all products
        $totalFormattedAmounts = [];
        foreach ($totalInDifferentCurrencies as $currencyId => $amount) {
            $currencyCode = CurrencyService::getStoredCurrency($currencyId);
            $totalFormattedAmounts[] = round($amount, 2) . $currencyCode;
        }
        $formattedAmount = implode(' | ', $totalFormattedAmounts);

        return response()->json([
            'data' => $productDetails,
            'totalRows' => $totalRows,
            'warehouses' => $warehouses,
            'total_expense_amount' => $formattedAmount,
        ]);
    }



    //-------------------- product_report -------------\\

    public function product_report(request $request)
    {
        $this->authorizeForUser($request->user('api'), 'product_report', Product::class);

        $Role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($Role->id)->inRole('record_view');
        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $warehouse_id = $request->query('warehouse_id');
        $offSet = ($pageStart * $perPage) - $perPage;

        //get warehouses assigned to user
        $user_auth = auth()->user();

        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);
            $array_warehouses_id = Warehouse::where('deleted_at', '=', null)->pluck('id')->toArray();
        } else {
            $array_warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $array_warehouses_id)->get(['id', 'name']);
        }



        $products_data = Product::with('warehouses')->whereNull('deleted_at')
            ->when($request->filled('search'), function ($query) use ($request) {
                return $query->where('name', 'LIKE', "%{$request->search}%")
                    ->orWhere('code', 'LIKE', "%{$request->search}%");
            })
            ->when($request->filled('warehouse_id'), function ($query) use ($request) {
                return $query->whereHas('warehouses', function ($q) use ($request) {
                    $q->where('warehouse_id', $request->warehouse_id)
                        // ->where('qte', '>', 0)
                    ;
                });
            });

        $products = $products_data->get();
 
        $totalRows = $products_data->count();

        if ($perPage == "-1") {
            $perPage = $totalRows;
        }

        $products = $products_data->offset($offSet)
            ->limit($perPage)
            ->get();

        Log::info('Filtered Products: ' . $products);



        $product_details = [];
        $total_sales = 0;
        $calculate_Total_sale_profit = 0;
        $total_stock = 0;
        $total_purchased = 0;
        $total_sales_count = 0;
        $total_average_cost = 0;
        $sale_profit = 0;
        $total_sales_amount = 0;
        $total_purchase_amount = 0;
        $total_sold_product_cost = 0;


        $default_currency_code = Currency::where('default_currency', '=', true)->first()->code;
        foreach ($products as $product) {



            if ($product->is_variant) {
                $variant_id_all = ProductVariant::where('product_id', $product->id)->pluck('id');

                foreach ($variant_id_all as $key => $variant_id) {
                    $currenct_Stock = product_warehouse::where('product_id', $product->id)
                        ->where('product_variant_id', $variant_id)
                        ->when($request->filled('warehouse_id'), function ($query) use ($request) {
                            return $query->whereHas('warehouse', function ($q) use ($request) {
                                $q->where('warehouse_id', $request->warehouse_id)
                                    // ->where('qte', '>', 0)
                                ;
                            });
                        })->sum('qte');
                    ;
                    $total_stock += $currenct_Stock;
                    $variant_data = ProductVariant::select('name')->find($variant_id);

                    $nestedData['id'] = $product->id;
                    $nestedData['name'] = ' [' . $variant_data->name . ']' . $product->name;
                    $nestedData['code'] = $product->code;
                    $nestedData['current_stock'] = $currenct_Stock;

                    $default_currency_id = Currency::where('default_currency', true)->value('id');

                    $product_costs = PurchaseDetail::where('product_id', '=', $product->id)
                    ->where('combo_type','!=',ComboType::COMBO_MAIN)

                        ->selectRaw(
                            "(SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.total ELSE 0 END))/SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.quantity ELSE 0 END) AS output, currency_id"
                        )

                        ->groupBy('currency_id')

                        ->get();

                    $totalPurchases = PurchaseDetail::join('purchases', 'purchase_details.purchase_id', '=', 'purchases.id')
                        ->where('purchase_details.product_id', $product->id)
                        ->whereNull('purchases.deleted_at')
                        ->where('combo_type','!=',ComboType::COMBO_MAIN)
                        ->where(function ($query) use ($view_records) {
                            if (!$view_records) {
                                return $query->where('purchases.user_id', Auth::user()->id);
                            }
                        })
                        ->where(function ($query) use ($request, $array_warehouses_id) {
                            if ($request->warehouse_id) {
                                return $query->where('purchases.warehouse_id', $request->warehouse_id);
                            } else {
                                return $query->whereIn('purchases.warehouse_id', $array_warehouses_id);
                            }
                        })
                        ->whereBetween('purchases.date', [$request->from, $request->to])
                        ->select(PurchaseDetail::raw("SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.total ELSE 0 END) as output"), 'purchase_details.currency_id', 
                        PurchaseDetail::raw("SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.quantity ELSE 0 END ) as qty"))
                        ->groupBy('purchase_details.currency_id')
                        ->get();



                  
                    $nestedData['product_average_cost'] = round(ProductService::remainingAverageCostVariant($product->id, $variant_id), 2);
                    $total_average_cost += $nestedData['product_average_cost'];

                    // old sold amount end here =================

                    $sold_amounts = SaleDetail::join('sales', 'sale_details.sale_id', '=', 'sales.id')
                        ->where([
                            ['sale_details.product_id', $product->id],
                            ['sale_details.product_variant_id', $variant_id]
                        ])
                        ->where('combo_type','!=',ComboType::COMBO_MAIN)
                        ->where(function ($query) use ($view_records) {
                            if (!$view_records) {
                                return $query->where('sales.user_id', Auth::user()->id);
                            }
                        })
                        ->where(function ($query) use ($request, $array_warehouses_id) {
                            if ($request->warehouse_id) {
                                return $query->where('sales.warehouse_id', $request->warehouse_id);
                            } else {
                                return $query->whereIn('sales.warehouse_id', $array_warehouses_id);
                            }
                        })
                        ->whereBetween('sales.date', [$request->from, $request->to]) // specify the table alias
                        ->select(SaleDetail::raw("SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN sale_details.total ELSE 0 END) as output"), 'sale_details.currency_id')
                        ->groupBy('sale_details.currency_id')
                        ->get();

                    $nestedData['sold_amount'] = ReportService::loopOverIt($sold_amounts);


                    $purchased_amounts = PurchaseDetail::join('purchases', 'purchase_details.purchase_id', '=', 'purchases.id')
                        ->where([
                            ['purchase_details.product_id', $product->id],
                            ['purchase_details.product_variant_id', $variant_id]
                        ])
                        ->where('combo_type','!=',ComboType::COMBO_MAIN)
                        ->where(function ($query) use ($view_records) {
                            if (!$view_records) {
                                return $query->where('purchases.user_id', Auth::user()->id);
                            }
                        })
                        ->where(function ($query) use ($request, $array_warehouses_id) {
                            if ($request->warehouse_id) {
                                return $query->where('purchases.warehouse_id', $request->warehouse_id);
                            } else {
                                return $query->whereIn('purchases.warehouse_id', $array_warehouses_id);
                            }
                        })
                        ->whereBetween('purchases.date', [$request->from, $request->to]) // specify the table alias
                        ->select('purchase_details.currency_id', 
                        PurchaseDetail::raw("SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.total ELSE 0 END) as output "))
                        ->groupBy('purchase_details.currency_id')
                        ->get();
                    $nestedData['purchase_amount'] = ReportService::loopOverIt($purchased_amounts);
                    $total_purchase_amount += ReportService::loopOverIt($purchased_amounts);
                    $total_sales_amount += ReportService::loopOverIt($sold_amounts);
                    $lims_product_sale_data = SaleDetail::select('sale_unit_id', 'quantity')->with('sale')
                    ->where('combo_type','!=',ComboType::COMBO_MAIN)
                        ->where(function ($query) use ($view_records) {
                            if (!$view_records) {
                                return $query->whereHas('sale', function ($q) {
                                    $q->where('user_id', '=', Auth::user()->id);
                                });
                            }
                        })->where([
                                ['product_id', $product->id],
                                ['product_variant_id', $variant_id]
                            ])
                            
                        ->where(function ($query) use ($request, $array_warehouses_id) {
                            if ($request->warehouse_id) {
                                return $query->whereHas('sale', function ($q) use ($request, $array_warehouses_id) {
                                    $q->where('warehouse_id', $request->warehouse_id);
                                });
                            } else {
                                return $query->whereHas('sale', function ($q) use ($request, $array_warehouses_id) {
                                    $q->whereIn('warehouse_id', $array_warehouses_id);
                                });
                            }
                        })
                        ->whereBetween('sale_details.date', array($request->from, $request->to))->get();

                    $sold_qty = 0;
                    if (count($lims_product_sale_data)) {
                        foreach ($lims_product_sale_data as $product_sale) {
                            $unit = Unit::find($product_sale->sale_unit_id);
                            if ($unit->operator == '*') {
                                $sold_qty += $product_sale->quantity * $unit->operator_value;
                            } elseif ($unit->operator == '/') {
                                $sold_qty += $product_sale->quantity / $unit->operator_value;
                            }
                        }
                    }


                    $unit_shortname = Unit::where('id', $product->unit_id)->first();
                    $nestedData['sold_qty'] = $sold_qty . ' ' . $unit_shortname->ShortName;



                    $lims_product_purchase_data = PurchaseDetail::select('purchase_unit_id', 'quantity')->with('purchase')
                        ->where(function ($query) use ($view_records) {
                            if (!$view_records) {
                                return $query->whereHas('sale', function ($q) {
                                    $q->where('user_id', '=', Auth::user()->id);
                                });
                            }
                        })->where([
                                ['product_id', $product->id],
                                ['product_variant_id', $variant_id]
                            ])
                            ->where('combo_type','!=',ComboType::COMBO_MAIN)
                        ->where(function ($query) use ($request, $array_warehouses_id) {
                            if ($request->warehouse_id) {
                                return $query->whereHas('purchase', function ($q) use ($request, $array_warehouses_id) {
                                    $q->where('warehouse_id', $request->warehouse_id);
                                });
                            } else {
                                return $query->whereHas('purchase', function ($q) use ($request, $array_warehouses_id) {
                                    $q->whereIn('warehouse_id', $array_warehouses_id);
                                });
                            }
                        })
                        // ->whereBetween('date', array($request->from, $request->to))

                        ->get();

                    $purchase_qty = 0;
                    if (count($lims_product_purchase_data)) {
                        foreach ($lims_product_purchase_data as $product_sale) {
                            $unit = Unit::find($product_sale->purchase_unit_id);
                            if ($unit->operator == '*') {
                                $purchase_qty += $product_sale->quantity * $unit->operator_value;
                            } elseif ($unit->operator == '/') {
                                $purchase_qty += $product_sale->quantity / $unit->operator_value;
                            }
                        }
                    }


                    $unit_shortname = Unit::where('id', $product->unit_id)->first();
                    $nestedData['purchase_qty'] = $purchase_qty . ' ' . $unit_shortname->ShortName;
                    $total_purchased += $purchase_qty;

                    /*==================
                    ====== total purchase end here ====+==========
                    ==================

                    */

                    $total_purchase_cost = $purchase_qty != 0 ? $nestedData['purchase_amount'] / $purchase_qty : 0;
                    $nestedData['total_purchase_cost'] = round($total_purchase_cost * $sold_qty, 2) . ' ' . $default_currency_code;
                    // dd($nestedData['total_purchase_cost']);

                    $nestedData['total_sale_profit'] = $nestedData['sold_amount'] - round(($total_purchase_cost * $sold_qty), 2) . ' ' . $default_currency_code;
                    $sale_profit += $nestedData['sold_amount'] - round(($total_purchase_cost * $sold_qty), 2);

                    $new_value = $nestedData['sold_amount'] - round(($total_purchase_cost * $sold_qty), 2);
                    $calculate_Total_sale_profit += $new_value;


                    $nestedData['sold_amount'] = round($nestedData['sold_amount'], 2) . ' ' . $default_currency_code;
                    $nestedData['purchase_amount'] = round($nestedData['purchase_amount'], 2) . ' ' . $default_currency_code;



                    $product_details[] = $nestedData;
                }
            } else {
                $currenct_Stock = product_warehouse::where('product_id', $product->id)
                    ->when($request->filled('warehouse_id'), function ($query) use ($request) {
                        return $query->whereHas('warehouse', function ($q) use ($request) {
                            $q->where('warehouse_id', $request->warehouse_id);
                                // ->where('qte', '>', 0);
                        });
                    })->sum('qte');
                $total_stock += $currenct_Stock;
                $nestedData['id'] = $product->id;
                $nestedData['name'] = $product->name;
                $nestedData['code'] = $product->code;
                $nestedData['currenct_Stock'] = $currenct_Stock;

                $product_costs = PurchaseDetail::where('product_id', '=', $product->id)

                    ->selectRaw(
                        "(SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.total ELSE 0 END ))/SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.quantity ELSE 0 END) AS output, currency_id"
                    )
                    ->where('combo_type','!=',ComboType::COMBO_MAIN)
                    ->groupBy('currency_id')
                    ->get();


                $nestedData['product_average_cost'] = round(ProductService::remainingAverageCost($product->id), 2);
                $total_average_cost = $nestedData['product_average_cost'];

                $sold_amounts = SaleDetail::join('sales', 'sale_details.sale_id', '=', 'sales.id')
                    ->where('sale_details.product_id', $product->id)
                    ->where('combo_type','!=',ComboType::COMBO_MAIN)
                    ->whereNull('sales.deleted_at')
                    ->where(function ($query) use ($view_records) {
                        if (!$view_records) {
                            return $query->where('sales.user_id', Auth::user()->id);
                        }
                    })
                    ->where(function ($query) use ($request, $array_warehouses_id) {
                        if ($request->warehouse_id) {
                            return $query->where('sales.warehouse_id', $request->warehouse_id);
                        } else {
                            return $query->whereIn('sales.warehouse_id', $array_warehouses_id);
                        }
                    })
                    ->whereBetween('sales.date', [$request->from, $request->to]) // specify the table alias
                    ->select(SaleDetail::raw("SUM( CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN sale_details.total ELSE 0 END) as output"), 'sale_details.currency_id')
                    ->groupBy('sale_details.currency_id')
                    ->get();

                $nestedData['sold_amount'] = ReportService::loopOverIt($sold_amounts);
                Log::info('initial sold amount', [$nestedData['sold_amount']]);

                $purchased_amounts = PurchaseDetail::join('purchases', 'purchase_details.purchase_id', '=', 'purchases.id')
                    ->where('purchase_details.product_id', $product->id)
                    ->whereNull('purchases.deleted_at')
                    ->where(function ($query) use ($view_records) {
                        if (!$view_records) {
                            return $query->where('purchases.user_id', Auth::user()->id);
                        }
                    })
                    ->where('combo_type','!=',ComboType::COMBO_MAIN)
                    ->where(function ($query) use ($request, $array_warehouses_id) {
                        if ($request->warehouse_id) {
                            return $query->where('purchases.warehouse_id', $request->warehouse_id);
                        } else {
                            return $query->whereIn('purchases.warehouse_id', $array_warehouses_id);
                        }
                    })
                    ->whereBetween('purchases.date', [$request->from, $request->to]) // specify the table alias
                    ->select('purchase_details.currency_id', PurchaseDetail::raw("SUM(CASE WHEN combo_type != '" . ComboType::COMBO_MAIN . "' THEN purchase_details.total ELSE 0 END) as output"))
                    ->groupBy('purchase_details.currency_id')
                    ->get();
                $nestedData['purchase_amount'] = ReportService::loopOverIt($purchased_amounts);

                $total_purchase_amount += ReportService::loopOverIt($purchased_amounts);
                $total_sales_amount += ReportService::loopOverIt($sold_amounts);

                $lims_product_sale_data = SaleDetail::select('sale_unit_id', 'quantity')->with('sale')->where('product_id', $product->id)
                    ->where(function ($query) use ($view_records) {
                        if (!$view_records) {
                            return $query->whereHas('sale', function ($q) {
                                $q->where('user_id', '=', Auth::user()->id);
                            });
                        }
                    })
                    ->where('combo_type','!=',ComboType::COMBO_MAIN)
                    ->where(function ($query) use ($request, $array_warehouses_id) {
                        if ($request->warehouse_id) {
                            return $query->whereHas('sale', function ($q) use ($request, $array_warehouses_id) {
                                $q->where('warehouse_id', $request->warehouse_id);
                            });
                        } else {
                            return $query->whereHas('sale', function ($q) use ($request, $array_warehouses_id) {
                                $q->whereIn('warehouse_id', $array_warehouses_id);
                            });
                        }
                    })
                    ->whereBetween('date', array($request->from, $request->to))
                    ->get();

                $sale_qty = 0;
                if (count($lims_product_sale_data)) {
                    foreach ($lims_product_sale_data as $product_sale) {
                        $unit = Unit::find($product_sale->sale_unit_id);

                        if ($unit->operator == '*') {
                            $sale_qty += $product_sale->quantity * $unit->operator_value;
                        } elseif ($unit->operator == '/') {
                            $sale_qty += $product_sale->quantity / $unit->operator_value;
                        }
                    }
                }
                Log::info('saleqty', [$sale_qty]);

                $unit_shortname = Unit::where('id', $product->unit_id)->first();


                $nestedData['sold_qty'] = $sale_qty . ' ' . $unit_shortname->ShortName;
                $total_sales_count += $sale_qty;


                $lims_product_purchase_data = PurchaseDetail::select('purchase_unit_id', 'quantity')->with('purchase')->where('product_id', $product->id)
                    ->where(function ($query) use ($view_records) {
                        if (!$view_records) {
                            return $query->whereHas('purchase', function ($q) {
                                $q->where('user_id', '=', Auth::user()->id);
                            });
                        }
                    })
                    ->where('combo_type','!=',ComboType::COMBO_MAIN)
                    ->where(function ($query) use ($request, $array_warehouses_id) {
                        if ($request->warehouse_id) {
                            return $query->whereHas('purchase', function ($q) use ($request, $array_warehouses_id) {
                                $q->where('warehouse_id', $request->warehouse_id);
                            });
                        } else {
                            return $query->whereHas('purchase', function ($q) use ($request, $array_warehouses_id) {
                                $q->whereIn('warehouse_id', $array_warehouses_id);
                            });
                        }
                    })
                    // ->whereBetween('date', array($request->from, $request->to))
                    ->get();

                $purchase_qty = 0;
                if (count($lims_product_purchase_data)) {
                    foreach ($lims_product_purchase_data as $product_sale) {
                        $unit = Unit::find($product_sale->purchase_unit_id);

                        if ($unit->operator == '*') {
                            $purchase_qty += $product_sale->quantity * $unit->operator_value;
                        } elseif ($unit->operator == '/') {
                            $purchase_qty += $product_sale->quantity / $unit->operator_value;
                        }
                    }
                }

                $unit_shortname = Unit::where('id', $product->unit_id)->first();


                // dd($nestedData['sold_qty']);
                $nestedData['purchase_qty'] = $purchase_qty . ' ' . $unit_shortname->ShortName;
                $total_purchased += $purchase_qty;

                $total_purchase_cost = $purchase_qty != 0 ? $nestedData['purchase_amount'] / $purchase_qty : 0;
                $nestedData['total_purchase_cost'] = round($total_purchase_cost * $sale_qty, 2) . ' ' . $default_currency_code;
                $total_sold_product_cost += round($total_purchase_cost * $sale_qty, 2);
                // dd($nestedData['total_purchase_cost']);

                $nestedData['total_sale_profit'] = round($nestedData['sold_amount'], 2) - round(($total_purchase_cost * $sale_qty), 2) . ' ' . $default_currency_code;
                $sale_profit += $nestedData['sold_amount'] - round(($total_purchase_cost * $sale_qty), 2);


                $new_value = $nestedData['sold_amount'] - round(($total_purchase_cost * $sale_qty), 2);


                $calculate_Total_sale_profit += $new_value;
                // }

                $nestedData['sold_amount'] = round($nestedData['sold_amount'], 2) . ' ' . $default_currency_code;

                $nestedData['purchase_amount'] = round($nestedData['purchase_amount'], 2) . ' ' . $default_currency_code;


                $product_details[] = $nestedData;
            }
        }

        return response()->json([
            'products' => $product_details,
            'total_stock' => round($total_stock, 2),
            'total_purchase' => round($total_purchased, 2),
            'total_sales' => round($total_sales_count, 2),
            'total_average_cost' => round($total_average_cost, 2),
            'total_sale_profit' => round($sale_profit, 2),
            'total_purchase_amount' => round($total_purchase_amount, 2),
            'total_sales_amount' => round($total_sales_amount, 2),
            'total_sold_product_cost' => round($total_sold_product_cost, 2),
            'totalRows' => $totalRows,
            'warehouses' => $warehouses,
        ]);
    }



    //-------------------- sale product details -------------\\

    public function sale_products_details(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'product_report', Product::class);
        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;

        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $sale_details_data = SaleDetail::with('product', 'sale', 'sale.people', 'sale.warehouse', 'sale.user')
            ->where(function ($query) use ($ShowRecord) {
                if (!$ShowRecord) {
                    return $query->whereHas('sale', function ($q) {
                        $q->where('user_id', '=', Auth::user()->id);
                    });
                }
            })
            ->where('combo_type','!=',ComboType::COMBO_MAIN)
            ->whereBetween('date', array($request->from, $request->to))
            ->where('product_id', $request->id)

            //Filters
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('Ref'), function ($query) use ($request) {
                    return $query->where(function ($query) use ($request) {
                        return $query->whereHas('sale', function ($q) use ($request) {
                            $q->where('Ref', 'LIKE', "{$request->Ref}");
                        });
                    });
                });
            })

            ->where(function ($query) use ($request) {
                return $query->when($request->filled('people_id'), function ($query) use ($request) {
                    return $query->where(function ($query) use ($request) {
                        return $query->whereHas('sale.people', function ($q) use ($request) {
                            $q->where('people_id', $request->people_id);
                        });
                    });
                });
            })

            ->where(function ($query) use ($request) {
                return $query->when($request->filled('warehouse_id'), function ($query) use ($request) {
                    return $query->where(function ($query) use ($request) {
                        return $query->whereHas('sale.warehouse', function ($q) use ($request) {
                            $q->where('warehouse_id', $request->warehouse_id);
                        });
                    });
                });
            })

            ->where(function ($query) use ($request) {
                return $query->when($request->filled('user_id'), function ($query) use ($request) {
                    return $query->where(function ($query) use ($request) {
                        return $query->whereHas('sale.user', function ($q) use ($request) {
                            $q->where('user_id', $request->user_id);
                        });
                    });
                });
            })

            //search
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where(function ($query) use ($request) {
                        return $query->whereHas('sale.people', function ($q) use ($request) {
                            $q->where('name', 'LIKE', "%{$request->search}%");
                        });
                    })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('sale.warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('sale', function ($q) use ($request) {
                                $q->where('Ref', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('product', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });

        $totalRows = $sale_details_data->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $sale_details = $sale_details_data->offset($offSet)
            ->limit($perPage)
            ->orderBy('id', 'desc')
            ->get();

        $data = [];
        foreach ($sale_details as $detail) {
            //check if detail has sale_unit_id Or Null
            if ($detail->sale_unit_id !== null) {
                $unit = Unit::where('id', $detail->sale_unit_id)->first();
            } else {
                $product_unit_sale_id = Product::with('unitSale')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
            }


            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $product_name = $productsVariants->name . '-' . $detail['product']['name'];
            } else {
                $product_name = $detail['product']['name'];
            }
            $formatedDate = DateFormatter::format($detail->date);

            $item['date'] = $formatedDate;
            $item['profit'] = $detail->billProfit;
            $item['Ref'] = $detail['sale']->Ref;
            $item['sale_id'] = $detail['sale']->id;
            $item['client_name'] = $detail['sale']['people']->name;
            $item['warehouse_name'] = $detail['sale']['warehouse']->name;
            $item['quantity'] = $detail->quantity . ' ' . $unit->ShortName;
            $item['total'] = $detail->total . ' ' . CurrencyService::getStoredCurrency($detail->currency_id);
            $item['product_name'] = $product_name;
            $item['unit_sale'] = $unit->ShortName;

            $data[] = $item;
        }

        $customers = People::where('deleted_at', '=', null)->filter($request)->get(['id', 'name']);
        $users = User::get(['id', 'username']);

        //get warehouses assigned to user
        $user_auth = auth()->user();
        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);
        } else {
            $warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $warehouses_id)->get(['id', 'name']);
        }

        return response()->json([
            'totalRows' => $totalRows,
            'sales' => $data,
            'customers' => $customers,
            'warehouses' => $warehouses,
            'users' => $users,
        ]);
    }


    //-------------------- product_sales_report  -------------\\

    public function product_sales_report_customer(request $request, $id)
    {

        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        // How many items do you want to display.
        $perPage = $request->limit;

        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;
    
        $search = $request->search;
        $helpers = new helpers();
        // Filter fields With Params to retrieve
        $param = array(
            0 => '=',
            1 => '=',
        );
        $columns = array(
            0 => 'people_id',
            1 => 'warehouse_id',
        );
        $data = array();

        $sale_details_data = SaleDetail::with('product', 'sale', 'sale.people', 'sale.warehouse')
        ->where('combo_type','!=',ComboType::COMBO_MAIN)
            ->when($request->from && $request->to, function ($query) use ($request) {
                $query->whereBetween('date', array($request->from, $request->to));
            });

        // Filter
        $sale_details_Filtred = $sale_details_data->where(function ($query) use ($id) {
            return $query->whereHas('sale.people', function ($q) use ($id) {
                $q->where('people_id', '=', $id);
            });
        })
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where(function ($query) use ($request) {
                        return $query->whereHas('sale.people', function ($q) use ($request) {
                            $q->where('name', 'LIKE', "%{$request->search}%");
                        });
                    })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('sale', function ($q) use ($request) {
                                $q->where('Ref', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('product', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });



        $totalRows = $sale_details_Filtred->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }

        $sale_details = $sale_details_Filtred
            ->offset($offSet)
            ->limit($perPage)
            ->get();

        $total_amount = 0;
        $totalInDifferentCurrencies = [];
        foreach ($sale_details as $detail) {
            if (!isset($totalInDifferentCurrencies[$detail->currency_id])) {
                $totalInDifferentCurrencies[$detail->currency_id] = round($detail->total, 2);
            } else {
                $totalInDifferentCurrencies[$detail->currency_id] += round($detail->total, 2);
            }
            $totalInDifferentCurrenciesFormatted = [];
            foreach ($totalInDifferentCurrencies as $currency_id => $amount) {
                $currencyCode = CurrencyService::getStoredCurrency($currency_id);
                $totalInDifferentCurrenciesFormatted[] = "{$amount}{$currencyCode}";
            }
            //check if detail has sale_unit_id Or Null
            if ($detail->sale_unit_id !== null) {
                $unit = Unit::where('id', $detail->sale_unit_id)->first();
            } else {
                $product_unit_sale_id = Product::with('unitSale')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
            }

            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $product_name = $productsVariants->name . '-' . $detail['product']['name'];
                $product_code = $productsVariants->code;
            } else {
                $product_name = $detail['product']['name'];
                $product_code = $detail['product']['code'];
            }


            $formatedDate = DateFormatter::format($detail->date);

            $currencySymbol = $this->getCurrencySymbol($detail->currency_id);

            $item['id'] = $detail['sale']->id;
            $item['date'] = $formatedDate;
            $item['Ref'] = $detail['sale']->Ref;
            $item['client_name'] = $detail['sale']['people']->name;
            $item['warehouse_name'] = $detail['sale']['warehouse']->name;
            $item['quantity'] = $detail->quantity;
            $item['total'] = $detail->total . ' ' . CurrencyService::getStoredCurrency($detail->currency_id);
            $item['product_name'] = $product_name;
            $item['unit_sale'] = $unit->ShortName;

          
            $item['cost'] = $detail->quantity != 0 ?  $currencySymbol . ' ' . $detail->total_cost / $detail->quantity  : 0;
            $item['total_cost'] = $currencySymbol  . ' ' .  $detail->total_cost;
            $item['price'] = $currencySymbol  . ' ' .  $detail->price;
            $item['discount'] = $currencySymbol  . ' ' .  $detail->discount;
            $item['profit'] = $currencySymbol  . ' ' .  $detail->profit;
     

            $total_amount += CurrencyService::convertfromBaseCurrencyToDefaultCurrency($detail->total_in_base_currency * $detail->quantity);

            $data[] = $item;
        }


        //get warehouses assigned to user
        $user_auth = auth()->user();
        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);
        } else {
            $warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $warehouses_id)->get(['id', 'name']);
        }

        $customers = People::where('deleted_at', '=', null)->filter($request)->get(['id', 'name']);

        return response()->json([
            'totalRows' => $totalRows,
            'sales' => $data,
            'customers' => $customers,
            'warehouses' => $warehouses,
            'totalAmount' => !empty($totalInDifferentCurrenciesFormatted) ? implode(' | ', $totalInDifferentCurrenciesFormatted) : '',
        ]);
    }
    public function product_purchase_report_supplier(request $request, $id)
    {
        // $this->authorizeForUser($request->user('api'), 'product_sales_report', Sale::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        // How many items do you want to display.
        $perPage = $request->limit;

        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;

        $search = $request->search;
        $helpers = new helpers();
        // Filter fields With Params to retrieve
        $param = array(
            0 => '=',
            1 => '=',
        );
        $columns = array(
            0 => 'people_id',
            1 => 'warehouse_id',
        );
        $data = array();

        $purchase_details_data = PurchaseDetail::with('product', 'purchase', 'purchase.people', 'purchase.warehouse')
        ->where('combo_type','!=',ComboType::COMBO_MAIN)

            ->when($request->from && $request->to, function ($query) use ($request) {
                $query->whereBetween('date', array($request->from, $request->to));
            });

        // Filter
        $purchase_details_Filtred = $purchase_details_data->where(function ($query) use ($id) {
            return $query->whereHas('purchase.people', function ($q) use ($id) {
                $q->where('people_id', '=', $id);
            });
        })
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where(function ($query) use ($request) {
                        return $query->whereHas('sale.people', function ($q) use ($request) {
                            $q->where('name', 'LIKE', "%{$request->search}%");
                        });
                    })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('purchase', function ($q) use ($request) {
                                $q->where('Ref', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('product', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });



        $totalRows = $purchase_details_Filtred->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }

        $purchase_details = $purchase_details_Filtred
            ->offset($offSet)
            ->limit($perPage)
            // ->orderBy($order, $dir)
            ->get();

        $total_amount = 0;
        $totalInDifferentCurrencies = [];
        foreach ($purchase_details as $detail) {
            if (!isset($totalInDifferentCurrencies[$detail->currency_id])) {
                $totalInDifferentCurrencies[$detail->currency_id] = round($detail->total, 2);
            } else {
                $totalInDifferentCurrencies[$detail->currency_id] += round($detail->total, 2);
            }
            $totalInDifferentCurrenciesFormatted = [];
            foreach ($totalInDifferentCurrencies as $currency_id => $amount) {
                $currencyCode = CurrencyService::getStoredCurrency($currency_id);
                $totalInDifferentCurrenciesFormatted[] = "{$amount}{$currencyCode}";
            }
            //check if detail has purchase_unit_id Or Null
            if ($detail->purchase_unit_id !== null) {
                $unit = Unit::where('id', $detail->purchase_unit_id)->first();
            } else {
                $product_unit_purchase_id = Product::with('unitPurchase')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
            }


            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $product_name = $productsVariants->name . '-' . $detail['product']['name'];
                $product_code = $productsVariants->code;
            } else {
                $product_name = $detail['product']['name'];
                $product_code = $detail['product']['code'];
            }

            
            $formatedDate = DateFormatter::format($detail['purchase']->date);

            $currencySymbol = $this->getCurrencySymbol($detail->currency_id);

            $item['id'] = $detail['purchase']->id;
            $item['date'] = $formatedDate;
            $item['Ref'] = $detail['purchase']->Ref;
            $item['provider_name'] = $detail['purchase']['people']->name;
            $item['warehouse_name'] = $detail['purchase']['warehouse']->name;
            $item['quantity'] = $detail->quantity;
            $item['total'] = $detail->total . ' ' . CurrencyService::getStoredCurrency($detail->currency_id);
            $item['product_name'] = $product_name;
            $item['unit_purchase'] = $unit->ShortName;

            $item['cost'] = $currencySymbol . ' ' .  $detail->cost;
            $item['discount'] = $currencySymbol . ' ' .  $detail->discount;
            $item['price'] = $this->getCurrencySymbol($detail['product']->price_currency_id) . '' . $detail['product']->price;
            $item['product_code'] = $product_code;

            $total_amount += CurrencyService::convertfromBaseCurrencyToDefaultCurrency($detail->total_in_base_currency * $detail->quantity);

            $data[] = $item;
        }


        //get warehouses assigned to user
        $user_auth = auth()->user();
        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);
        } else {
            $warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $warehouses_id)->get(['id', 'name']);
        }

        $providers = People::where('deleted_at', '=', null)->filter($request)->get(['id', 'name']);

        return response()->json([
            'totalRows' => $totalRows,
            'purchases' => $data,
            'providers' => $providers,
            'warehouses' => $warehouses,
            'totalAmount' => !empty($totalInDifferentCurrenciesFormatted) ? implode(' | ', $totalInDifferentCurrenciesFormatted) : '',
        ]);
    }
    public function product_sales_report(request $request)
    {

        // dd($request->search);

        $this->authorizeForUser($request->user('api'), 'product_sales_report', Sale::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        // How many items do you want to display.
        $perPage = $request->limit;

        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;
        $search = $request->search;
        $helpers = new helpers();
        // Filter fields With Params to retrieve
        $param = array(
            0 => '=',
            1 => '=',
        );
        $columns = array(
            0 => 'people_id',
            1 => 'warehouse_id',
        );
        $data = array();

        $sale_details_data = SaleDetail::with('product', 'sale', 'sale.people', 'sale.warehouse')
        ->where('combo_type','!=',ComboType::COMBO_MAIN)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->whereHas('sale', function ($q) {
                        $q->where('user_id', '=', Auth::user()->id);
                    });
                }
            })
            ->whereBetween('date', array($request->from, $request->to));

        // Filter
        $sale_details_Filtred = $sale_details_data->where(function ($query) use ($request) {
            return $query->when($request->filled('people_id'), function ($query) use ($request) {
                return $query->whereHas('sale.people', function ($q) use ($request) {
                    $q->where('people_id', '=', $request->people_id);
                });
            });
        })

            ->where(function ($query) use ($request) {
                return $query->when($request->filled('warehouse_id'), function ($query) use ($request) {
                    return $query->whereHas('sale.warehouse', function ($q) use ($request) {
                        $q->where('warehouse_id', '=', $request->warehouse_id);
                    });
                });
            })

            // Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where(function ($query) use ($request) {
                        return $query->whereHas('sale.people', function ($q) use ($request) {
                            $q->where('name', 'LIKE', "%{$request->search}%");
                        });
                    })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('sale.warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('sale', function ($q) use ($request) {
                                $q->where('Ref', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('product', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('product', function ($q) use ($request) {
                                $q->where('code',$request->search);
                            });
                        });
                });
            });



        $totalRows = $sale_details_Filtred->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }

        $sale_details = $sale_details_Filtred
            ->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();

        $total_amount = 0;
        $totalInDifferentCurrencies = [];
        foreach ($sale_details as $detail) {
            if (!isset($totalInDifferentCurrencies[$detail->currency_id])) {
                $totalInDifferentCurrencies[$detail->currency_id] = round($detail->total, 2);
            } else {
                $totalInDifferentCurrencies[$detail->currency_id] += round($detail->total, 2);
            }
            $totalInDifferentCurrenciesFormatted = [];
            foreach ($totalInDifferentCurrencies as $currency_id => $amount) {
                $currencyCode = CurrencyService::getStoredCurrency($currency_id);
                $totalInDifferentCurrenciesFormatted[] = "{$amount}{$currencyCode}";
            }
            //check if detail has sale_unit_id Or Null
            if ($detail->sale_unit_id !== null) {
                $unit = Unit::where('id', $detail->sale_unit_id)->first();
            } else {
                $product_unit_sale_id = Product::with('unitSale')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
            }


            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $product_name = $productsVariants->name . '-' . $detail['product']['name'];
                $product_code = $productsVariants->code;
            } else {
                $product_name = $detail['product']['name'];
                $product_code = $detail['product']['code'];
            }
            $formatedDate = DateFormatter::format($detail->date);

          
            $currencySymbol = $this->getCurrencySymbol($detail->currency_id);

            $item['id'] = $detail['sale']->id;
            $item['date'] = $formatedDate;
            $item['Ref'] = $detail['sale']->Ref;
            $item['client_name'] = $detail['sale']['people']->name;
            $item['warehouse_name'] = $detail['sale']['warehouse']->name;
            $item['quantity'] = $detail->quantity;
            $item['cost'] = $detail->quantity != 0 ?  $currencySymbol . ' ' . $detail->total_cost / $detail->quantity  : 0;
            $item['total_cost'] = $currencySymbol  . ' ' .  $detail->total_cost;
            $item['price'] = $currencySymbol  . ' ' .  $detail->price;
            $item['discount'] = $currencySymbol  . ' ' .  $detail->discount;
            $item['total'] =  $currencySymbol  . ' ' . $detail->total;
            $item['profit'] = $currencySymbol  . ' ' .  $detail->profit;
     
            
            $item['product_name'] = $product_name;
            $item['product_code'] = $product_code;
            $item['unit_sale'] = $unit->ShortName;

            $total_amount += CurrencyService::convertfromBaseCurrencyToDefaultCurrency($detail->total_in_base_currency * $detail->quantity);

            $data[] = $item;
        }


        //get warehouses assigned to user
        $user_auth = auth()->user();
        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);
        } else {
            $warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $warehouses_id)->get(['id', 'name']);
        }

        $customers = People::where('deleted_at', '=', null)->filter($request)->get(['id', 'name']);

        return response()->json([
            'totalRows' => $totalRows,
            'sales' => $data,
            'customers' => $customers,
            'warehouses' => $warehouses,
            'totalAmount' => !empty($totalInDifferentCurrenciesFormatted) ? implode(' | ', $totalInDifferentCurrenciesFormatted) : '',
        ]);
    }


    //-------------------- product_purchases_report  -------------\\

    public function product_purchases_report(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'product_purchases_report', Purchase::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        // How many items do you want to display.
        $perPage = $request->limit;

        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;
        $helpers = new helpers();
        // Filter fields With Params to retrieve
        $param = array(
            0 => '=',
            1 => '=',
        );
        $columns = array(
            0 => 'people_id',
            1 => 'warehouse_id',
        );
        $data = array();

        $purchase_details_data = PurchaseDetail::with('product', 'purchase', 'purchase.people', 'purchase.warehouse')
        ->where('combo_type','!=',ComboType::COMBO_MAIN)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->whereHas('purchase', function ($q) {
                        $q->where('user_id', '=', Auth::user()->id);
                    });
                }
            })
            ->where('combo_type','!=',ComboType::COMBO_MAIN)

            ->where(function ($query) use ($request) {
                return $query->whereHas('purchase', function ($q) use ($request) {
                    $q->whereBetween('date', array($request->from, $request->to));
                });
            });

        // Filter
        $purchase_details_Filtred = $purchase_details_data->where(function ($query) use ($request) {
            return $query->when($request->filled('people_id'), function ($query) use ($request) {
                return $query->whereHas('purchase.people', function ($q) use ($request) {
                    $q->where('people_id', '=', $request->people_id);
                });
            });
        })

            ->where(function ($query) use ($request) {
                return $query->when($request->filled('warehouse_id'), function ($query) use ($request) {
                    return $query->whereHas('purchase.warehouse', function ($q) use ($request) {
                        $q->where('warehouse_id', '=', $request->warehouse_id);
                    });
                });
            })

            // Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where(function ($query) use ($request) {
                        return $query->whereHas('purchase.people', function ($q) use ($request) {
                            $q->where('name', 'LIKE', "%{$request->search}%");
                        });
                    })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('purchase', function ($q) use ($request) {
                                $q->where('Ref', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('product', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('product', function ($q) use ($request) {
                                $q->where('code',$request->search);
                            });
                        })
                        ->orWhere(function ($query) use ($request) {
                            return $query->whereHas('purchase.warehouse', function ($q) use ($request) {
                                $q->where('name', 'LIKE', "%{$request->search}%");
                            });
                        });
                });
            });



        $totalRows = $purchase_details_Filtred->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }

        $purchase_details = $purchase_details_Filtred
            ->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();
        $totalAmount = 0;
        $totalAmountInDifferentCurrencies = [];

        foreach ($purchase_details as $detail) {

            if (!isset($totalAmountInDifferentCurrencies[$detail->currency_id])) {
                $totalAmountInDifferentCurrencies[$detail->currency_id] = $detail->total;
            } else {
                $totalAmountInDifferentCurrencies[$detail->currency_id] += $detail->total;
            }
            $totalAmountInDifferentCurrenciesFormatted = [];
            foreach ($totalAmountInDifferentCurrencies as $currency_id => $amount) {
                $currencyCode = CurrencyService::getStoredCurrency($currency_id);
                $totalAmountInDifferentCurrenciesFormatted[] = "{$amount}{$currencyCode}";
            }

            //-------check if detail has purchase_unit_id Or Null
            if ($detail->purchase_unit_id !== null) {
                $unit = Unit::where('id', $detail->purchase_unit_id)->first();
            } else {
                $product_unit_purchase_id = Product::with('unitPurchase')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
            }

            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $product_name = $productsVariants->name . '-' . $detail['product']['name'];
                $product_code = $productsVariants->name . '-' . $detail['product']['code'];
            } else {
                $product_name = $detail['product']['name'];
                $product_code = $detail['product']['code'];
            }
            $formatedDate = DateFormatter::format($detail['purchase']->date);

            $currencySymbol = $this->getCurrencySymbol($detail->currency_id);

            // dd($detail);

            $item['date'] = $formatedDate;
            $item['Ref'] = $detail['purchase']->Ref;
            $item['id'] = $detail['purchase']->id;
            $item['provider_name'] = $detail['purchase']['people']->name;
            $item['warehouse_name'] = $detail['purchase']['warehouse']->name;
            $item['quantity'] = $detail->quantity;
            $item['cost'] = $currencySymbol . ' ' .  $detail->cost;
            $item['discount'] = $currencySymbol . ' ' .  $detail->discount;
            $item['price'] = $this->getCurrencySymbol($detail['product']->price_currency_id) . '' . $detail['product']->price;
            $item['total'] = $currencySymbol . ' ' .  $detail->total;
            $item['product_name'] = $product_name;
            $item['product_code'] = $product_code;
            $item['unit_purchase'] = $unit->ShortName;
            $totalAmount += CurrencyService::convertfromBaseCurrencyToDefaultCurrency($detail->total, $detail['purchase']->currency_id);

            $data[] = $item;
        }

        //get warehouses assigned to user
        $user_auth = auth()->user();
        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);
        } else {
            $warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $warehouses_id)->get(['id', 'name']);
        }

        $suppliers = People::where('deleted_at', '=', null)->filter($request)->get(['id', 'name']);

        return response()->json([
            'totalRows' => $totalRows,
            'purchases' => $data,
            'suppliers' => $suppliers,
            'warehouses' => $warehouses,
            'totalAmount' => !empty($totalAmountInDifferentCurrenciesFormatted) ? implode(' | ', $totalAmountInDifferentCurrenciesFormatted) : "",
        ]);
    }


    public function Client_Receivable(Request $request)
    {
        $receivables = DB::table('people')
            ->join('people_accounts', 'people.id', '=', 'people_accounts.people_id')
            ->join('currencies', 'people_accounts.currency_id', '=', 'currencies.id')
            ->select(
                'people.id as people_id',
                'people.name as people_name',
                'people.phone as people_phone',
                'currencies.code as currency_code',
                'currencies.id as currency_id',
                DB::raw('SUM(people_accounts.amount) as total_balance')
            )
            ->where('people.type', '!=', 'owner')
            ->whereNull('people.deleted_at')
            ->groupBy('people.id', 'currencies.id')
            ->havingRaw('SUM(people_accounts.amount) > 0')
            ->get();

        $totalBalanceInDifferentCurrencies = [];
        $formattedReceivables = $receivables->groupBy('people_id')->map(function ($accounts, $peopleId) use (&$totalBalanceInDifferentCurrencies) {
            $balances = $accounts->map(function ($account) use (&$totalBalanceInDifferentCurrencies) {
                if (isset($totalBalanceInDifferentCurrencies[$account->currency_id])) {
                    $totalBalanceInDifferentCurrencies[$account->currency_id] += $account->total_balance;
                } else {
                    $totalBalanceInDifferentCurrencies[$account->currency_id] = $account->total_balance;
                }

                return $account->total_balance . ' ' . $account->currency_code;
            })->implode(' | ');

            $firstAccount = $accounts->first();
            return [
                'id' => $peopleId,
                'name' => $firstAccount->people_name,
                'phone' => $firstAccount->people_phone,
                'balances' => $balances,
            ];
        });

        $totalBalanceInDifferentCurrenciesFormatted = [];
        foreach ($totalBalanceInDifferentCurrencies as $currency_id => $amount) {
            $currencyCode = CurrencyService::getStoredCurrency($currency_id);
            $roundedAmount = round($amount, 2);

            $totalBalanceInDifferentCurrenciesFormatted[] = "{$roundedAmount} {$currencyCode}";
        }

        return response()->json([
            'report' => $formattedReceivables->values(),
            'total_balances' => implode(' | ', $totalBalanceInDifferentCurrenciesFormatted)
        ]);
    }

    //!new provider payable function
    public function ProvidersPayable_Report(Request $request)
    {

        $payables = DB::table('people')
            ->join('people_accounts', 'people.id', '=', 'people_accounts.people_id')
            ->join('currencies', 'people_accounts.currency_id', '=', 'currencies.id')
            ->select(
                'people.id as people_id',
                'people.name as people_name',
                'people.phone as people_phone',
                'currencies.code as currency_code',
                'currencies.id as currency_id',
                DB::raw('SUM(people_accounts.amount) as total_balance')
            )
            ->where('people.type', '!=', 'owner')
            ->whereNull('people.deleted_at')
            ->groupBy('people.id', 'currencies.id')
            ->havingRaw('SUM(people_accounts.amount) < 0')
            ->get();

        $totalBalanceInDifferentCurrencies = [];
        $formattedpayables = $payables->groupBy('people_id')->map(function ($accounts, $peopleId) use (&$totalBalanceInDifferentCurrencies) {
            $balances = $accounts->map(function ($account) use (&$totalBalanceInDifferentCurrencies) {
                if (isset($totalBalanceInDifferentCurrencies[$account->currency_id])) {
                    $totalBalanceInDifferentCurrencies[$account->currency_id] += $account->total_balance;
                } else {
                    $totalBalanceInDifferentCurrencies[$account->currency_id] = $account->total_balance;
                }
                return $account->total_balance . ' ' . $account->currency_code;
            })->implode(' | ');

            $firstAccount = $accounts->first();
            return [
                'id' => $peopleId,
                'name' => $firstAccount->people_name,
                'phone' => $firstAccount->people_phone,
                'balances' => $balances,
            ];
        });

        $totalBalanceInDifferentCurrenciesFormatted = [];
        foreach ($totalBalanceInDifferentCurrencies as $currency_id => $amount) {
            $currencyCode = CurrencyService::getStoredCurrency($currency_id);
            $roundedAmount = round($amount, 2);

            $totalBalanceInDifferentCurrenciesFormatted[] = "{$roundedAmount} {$currencyCode}";
        }

        return response()->json([
            'report' => $formattedpayables->values(),
            'total_balances' => implode(' | ', $totalBalanceInDifferentCurrenciesFormatted)
        ]);
    }


    //! added by haroon to get the report for incomming product expire days remaining
    public function get_products_soon_to_expire(Request $request)
    {
        $products = Product::where('is_expire_date', true)
            ->whereNull('deleted_at')
            ->get(['id', 'name', 'code', 'expiry_date', 'expire_alert']);

        $data = [];
        foreach ($products as $product) {
            $productWarQty = product_warehouse::where("product_id", $product->id)->sum('qte');
            // Skip products with no quantity
            if ($productWarQty <= 0) {
                continue;
            }
            if (is_null($product->expiry_date)) {
                continue;
            }
            $expiryDate = $product->expiry_date;
            if ($expiryDate) {
                $daysLeft = now()->diffInDays($expiryDate, false);
                if ($daysLeft >= $product->expire_alert) {
                    continue;
                }
            } else {
                $daysLeft = null;
            }

            $data[] = [
                'code' => $product->code,
                'name' => $product->name,
                'expireAlert' => $product->expire_alert,
                'quantity' => $productWarQty,
                'expiryDate' => $expiryDate,
                'daysLeft' => $daysLeft,
            ];
        }

        return response()->json([
            'report' => $data
        ]); // Return the data as a JSON response (or any other desi


    }


    public function expense_report(Request $request){

        $this->authorizeForUser($request->user('api'), 'view', Expense::class);

        $warehouseId = $request->query('warehouse_id');
        $categoryId = $request->query('expense_category_id');
        $fromDate = $request->query('from');
        $toDate = $request->query('to');
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;
        $view_records = Auth::user()->roles()->first()->inRole('record_view');
        $data = [];

        $defaultCurrency = Currency::where('default_currency', 1)->first();

            // First get all expenses grouped by category and currency
        $expensesData = Expense::select([
            'expense_category_id',
            'expense_categories.name as category_name',
            'currencies.code as currency_code',
            DB::raw('SUM(amount) as amount'),
            DB::raw('SUM(ConvertToDefaultCurrency(amount, expenses.currency_id)) as converted_amount')
        ])
        ->with('expense_category', 'currency')
        ->join('expense_categories', 'expenses.expense_category_id', '=', 'expense_categories.id')
        ->join('currencies', 'expenses.currency_id', '=', 'currencies.id')
        ->whereNull('expenses.deleted_at')
        ->when($warehouseId, function ($query) use ($warehouseId) {
            return $query->where('warehouse_id', $warehouseId);
        })
        ->when($categoryId, function ($query) use ($categoryId) {
            return $query->where('expense_category_id', $categoryId);
        })
        ->when($fromDate && $toDate, function ($query) use ($fromDate, $toDate) {
            return $query->whereBetween('date', [$fromDate, $toDate]);
        })
        // ->groupBy('expense_category_id', 'expense_categories.name', 'currencies.code')
        // ->get();

        ->where(function ($query) use ($view_records) {
            if (!$view_records) {
                return $query->where('user_id', '=', Auth::user()->id);
            }
        });

        $totalRows = $expensesData->groupBy('expense_category_id')->get()->count();


        if ($perPage == "-1") {
            $perPage = $totalRows;
        }

        $expensesData = $expensesData->groupBy('expense_category_id','currencies.code')->offset($offSet)->limit($perPage)->get();

  

        // Format the results
        $expensesByCategory = $expensesData->groupBy('expense_category_id')->map(function ($categoryGroup) use ($defaultCurrency) {
            $firstItem = $categoryGroup->first();
            
            $amount = $categoryGroup->map(function ($item) {
                return $item->currency_code . ': ' . number_format($item->amount, 2);
            })->implode(' | ');
            
            $totalConverted = $categoryGroup->sum('converted_amount');
           
            return [
                'expense_category_id' => $firstItem->expense_category_id,
                'category_name' => $firstItem->category_name,
                'amount' => $amount,
                'total_amount' => $defaultCurrency->code . ' ' . number_format($totalConverted, 2)
            ];
        })->values();

        $grandTotalExpense = $expensesData->sum('converted_amount');
        $grandTotalExpenseFormatted = $defaultCurrency->code . ' ' . number_format($grandTotalExpense, 2);

        // Calculate GRAND TOTALS across all records
        $totalExpenses = $expensesData->groupBy('currency_code')->map(function ($currencyGroup) {
            return strtoupper($currencyGroup->first()->currency_code) . ' ' . number_format($currencyGroup->sum('amount'), 2);
        })->implode(' | ');

        
        
        $Expenses_category = ExpenseCategory::where('deleted_at', '=', null)->get(['id', 'name']);

        // dd($grandTotalExpenseFormatted);


        return response()->json([
            'expenses' => $expensesByCategory,
            'total_expenses' => $totalExpenses,
            'totalRows' => $totalRows,
            'grand_total_expense' => $grandTotalExpenseFormatted,
            'Expenses_category' => $Expenses_category,
        ]);
            

        
    }



    public function get_purchase_with_expire_date(Request $request)
    {

        $purchased_with_expiry_products = DB::table('purchase_details')
            ->join('products', 'products.id', '=', 'purchase_details.product_id')
            ->join('units', 'units.id', '=', 'purchase_details.purchase_unit_id')
            ->select(
                'products.code',
                'products.name AS product_name',
                'purchase_details.expiry_date',
                DB::raw("CONCAT(purchase_details.quantity, ' ', units.name) AS quantity")
            )
            ->get();


        return response()->json([

            'data' => $purchased_with_expiry_products,

        ]);
    }

    public function identifierReport(PaginateRequest $request)
    {
        $records = $this->listRecord($request,ProductUniqueNumber::class,null,['products']);
        return  UniqueIdentifierResource::collection($records);
    }

    
    public function getProductIdentfiersDetail(Request $request, $id)
    {
        $perPage = $request->limit;
        $search = $request->search;
        
        $identifier = ProductUniqueNumber::where('id', $id)->first();

        $operations = ProductUniqueNumberOperation::where('custom_unique_number1', $identifier['custom_unique_number1'])
        ->where('custom_unique_number2', $identifier['custom_unique_number2'])
        ->where('custom_unique_number3', $identifier['custom_unique_number3'])
            ->when($search, function ($query) use ($search) {
                $query->where('operation_type', 'like', '%' . $search . '%')
                    ->orWhere('operation_ref', 'like', '%' . $search . '%');
            })
            ->select('id', 'operation_ref', 'operation_type','operation_id','created_at');
       
        $operations = $operations->paginate($perPage);
        //  dd($operations);
        $totalRows = $operations->count();
        return response()->json(['data' => $operations, 'totalRows' => $totalRows]);
    }
}
