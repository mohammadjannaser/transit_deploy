<?php

namespace App\Http\Controllers;

use App\Http\Requests\BillableExpenseRequest;
use App\Http\Resources\BillableExpenseResource;
use App\Http\Resources\BillableExpenseShowResource;
use App\Models\BillableExpense;
use App\Models\BillableExpenseDetail;
use App\Models\Currency;
use App\Models\CustomBillSetting;
use App\Models\ExpenseCategory;
use App\Models\ExpenseProduct;
use App\Models\MoneyAccount;
use App\Models\MoneyAccountStatement;
use App\Models\People;
use App\Models\PeopleAccount;
use App\Models\PeopleStatement;
use App\Models\ProductExpenseWarehouse;
use App\Models\Setting;
use App\Models\SystemBill;
use App\Models\Warehouse;
use App\Services\CurrencyService;
use App\Services\DateFormatter;
use App\Services\StatementService;
use App\Services\UserAccountWarehouseService;
use App\Traits\Filters\FilterBillableExpense;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Morilog\Jalali\Jalalian;
use Mpdf\Mpdf;

class BillableExpenseController extends Controller
{
    use FilterBillableExpense;
    public function index(Request $request)
    {
        $perPage = $request->query('limit');
        $query = BillableExpense::with('expenseCategory:id,name', 'warehouse:id,name', 'expenseSupplier:id,name', 'currency:id,code,rate');
        $query = $this->applyFilters($query, $request);
        if ($perPage == "-1") {
            $expenses = $query->latest()->get();
        } else {
            $expenses = $query->latest()->paginate($perPage);
        }
        $totalRows = $expenses->count();

        $additionalData = $this->getCommonData($request);

        return BillableExpenseResource::collection($expenses)
            ->additional($additionalData, );
    }
    public function createBillableExpense(Request $request)
    {
        $response = $this->getCommonData($request);
        return response()->json(['data' => $response]);
    }

    public function show(BillableExpense $billableExpense)
    {
        $additionalData = $this->getCommonData($request);
        return BillableExpenseShowResource::make($billableExpense)->additional($additionalData);
    }

    public function store(BillableExpenseRequest $request)
    {
        $validated = $request->validated();

        $validated['user_id'] = Auth::id();
      
        $validated['paid_amount'] = $validated['paid_amount'] ?? 0;
        $validated['hijri_date'] = Jalalian::fromDateTime($validated['date'])->format('Y/m/d');
        DB::transaction(function () use ($validated) {


            $expense = BillableExpense::create($validated);

            $currency = Currency::where('id', $validated['currency_id'])->first();

            $paid_amount = 0;
            $statementCurrency = null;
            if (!empty($validated['account'])) {
                $statementCurrency = Currency::findOrFail($validated['account']['currency_id']);
            }

            if (!empty($statementCurrency)) {
                $paid_amount = CurrencyService::convertFromOneCurrencyToAnotherCurrency($validated['paid_amount'], $validated['account']['currency_id'], $expense->currency_id);
            }

            $exchangeAmountInStatementCurrency = 0;
            if ($validated['exchangeMoneyAccount_id']) {
                $exchange_moneyAccount = MoneyAccount::find($validated['exchangeMoneyAccount_id']);
                $exchangeCurrency = Currency::find($exchange_moneyAccount->currency_id);
                $exchangeAmountInStatementCurrency = CurrencyService::convertFromOneCurrencyToAnotherCurrency($validated['exchangeAmount'], $exchange_moneyAccount->currency_id, $expense->currency_id);
            }

            $amount_to_be_add_in_statement = $paid_amount - $exchangeAmountInStatementCurrency;

            $newAccountPayment = StatementService::getPeopleAccount($validated['supplier_id'], $validated['account']['currency_id']);
            $newAccountExpense = StatementService::getPeopleAccount($validated['supplier_id'], $expense->currency_id);

            PeopleStatement::create([
                'user_id' => Auth::id(),
                'currency_id' => $validated['currency_id'],
                'people_account_id' => $newAccountExpense->id,
                'people_id' => $validated['supplier_id'],
                'record_id' => $expense->id,
                'type' => 'bill_expense',
                'date' => $validated['date'],
                'amount' => $validated['grand_total'],
                'ref' => $expense->Ref,
                'debit_or_credit' => 'ReceiveMoney',
                'rate' => $currency->rate,
            ]);

            if ($validated['payment']['status'] != 'pending') {

                $peopleStatement = PeopleStatement::create([
                        'user_id' => Auth::id(),
                        'currency_id' => $validated['account']['currency_id'],
                        'people_account_id' => $newAccountPayment->id,
                        'money_account_id' => $validated['account']['id'],
                        'people_id' => $validated['supplier_id'],
                        'record_id' => $expense->id,
                        'type' => 'payment_bill_expense',
                        'date' => $validated['date'],
                        'amount' => $amount_to_be_add_in_statement,
                        'ref' => $expense->Ref,
                        'debit_or_credit' => 'PayMoney',
                        'rate' => $statementCurrency->rate,
                    ]);
                

                MoneyAccountStatement::create([
                    'user_id' => Auth::id(),
                    'currency_id' => $validated['account']['currency_id'],
                    'money_account_id' => $validated['account']['id'],
                    'record_id' => $expense->id,
                    'parent_id' => $peopleStatement->id,
                    'people_id' => $peopleStatement->people_id,
                    'type' => 'payment_bill_expense',
                    'date' => $validated['date'],
                    'amount' => $validated['paid_amount'],
                    'ref' => $expense->Ref,
                    'debit_or_credit' => 'PayMoney',
                    'rate' => $statementCurrency->rate,
                ]);

                if ($validated['exchangeAmount'] > 0) {

                    MoneyAccountStatement::create([
                        'user_id' => Auth::id(),
                        'currency_id' => $exchange_moneyAccount->currency_id,
                        'money_account_id' => $exchange_moneyAccount->id,
                        'record_id' => $expense->id,
                        'parent_id' => $peopleStatement->id,
                        'people_id' => $peopleStatement->people_id,
                        'type' => 'return_amount',
                        'date' => $validated['date'],
                        'amount' => $validated['exchangeAmount'],
                        'ref' => $expense->Ref,
                        'debit_or_credit' => 'ReceiveMoney',
                        'rate' => $exchangeCurrency->rate ?? 1,
                    ]);

                }
            
            } 

            $currencyRate = Currency::where('id', $expense->currency_id)->value('rate');
            $expense->update(['rate' => $currencyRate]);
            foreach ($validated['details'] as $detail) {
                BillableExpenseDetail::create([
                    'billable_expense_id' => $expense->id,
                    'expense_product_id' => $detail['id'],
                    'cost' => $detail['cost'],
                    'unit' => $detail['unit'],
                    'quantity' => $detail['quantity'],
                    'sub_total' => $detail['subtotal'],
                ]);

                $expenseProductWarehouse = ProductExpenseWarehouse::whereNull('deleted_at')
                    ->where('warehouse_id', $expense->warehouse_id)
                    ->where('expense_product_id', $detail['id'])
                    ->first();

                if ($expenseProductWarehouse) {
                    $expenseProductWarehouse->quantity += $detail['quantity'];
                    $expenseProductWarehouse->save();
                }
            }
        }, 10);
        return response()->json(['message' => "Expense created successfully"]);

    }
    public function update(BillableExpenseRequest $request, BillableExpense $billableExpense)
    {
        $validated = $request->validated();
        DB::transaction(function () use ($request, $billableExpense, $validated) {
            $billableExpense->details()->delete();
            $billableExpense->update($validated);
            $currencyRate = Currency::where('id', $billableExpense->currency_id)->value('rate');
            $billableExpense->update(['rate' => $currencyRate]);

            $peopleAccount = StatementService::getPeopleAccount($billableExpense->supplier_id, $billableExpense->currency_id);
            $statement = PeopleStatement::where('record_id', $billableExpense->id)->where('type', 'bill_expense')->first();
            if (!empty($statement)) {
                $statement->update([
                    'amount' => $billableExpense->grand_total,
                    'date' => $billableExpense->date,
                    'hijri_date' => Jalalian::fromDateTime($billableExpense->date)->format('Y/m/d'),
                    'currency_id' => $billableExpense->currency_id,
                    'people_account_id' => $peopleAccount->id,
                    'rate' => $currencyRate,
                ]);
            }

            foreach ($validated['details'] as $detail) {
                BillableExpenseDetail::create([
                    'billable_expense_id' => $billableExpense->id,
                    'expense_product_id' => $detail['id'],
                    'cost' => $detail['cost'],
                    'quantity' => $detail['quantity'],
                    'sub_total' => $detail['subtotal'],
                ]);

                $expenseProductWarehouse = ProductExpenseWarehouse::whereNull('deleted_at')
                    ->where('warehouse_id', $billableExpense->warehouse_id)
                    ->where('expense_product_id', $detail['id'])
                    ->first();

                if ($expenseProductWarehouse) {
                    $expenseProductWarehouse->quantity += $detail['quantity'];
                    $expenseProductWarehouse->save();
                }
            }

        }, 10);
        return response()->json(['message' => "Expense updated successfully"]);

    }


    public function destroy(Request $request, $id)
    {
        DB::transaction(function () use ($id) {
            $current_expense = BillableExpense::findOrFail($id);

            StatementService::reverseTransactions(
                $id,
                ['bill_expense', 'payment_bill_expense'],
                'payment_bill_expense'
            );

            $old_expense_details = BillableExpenseDetail::where('billable_expense_id', $id)->get();
            foreach ($old_expense_details as $detail) {
                $product_warehouse = ProductExpenseWarehouse::whereNull('deleted_at')
                    ->where('warehouse_id', $current_expense->warehouse_id)
                    ->where('expense_product_id', $detail->expense_product_id)
                    ->first();

                if ($product_warehouse) {
                    $product_warehouse->decrement('quantity', $detail->quantity);
                }
            }

            $current_expense->details()->delete();

            $current_expense->delete();
        });

        return response()->json(['success' => true, 'message' => 'Expense Deleted!']);
    }

    private function getCommonData($request)
    {
        $suppliers = People::whereNull('deleted_at')->filter($request)->get(['id', 'name']);
        $expensePeoples = People::whereNull('deleted_at')->where('type', 'expensePeople')

            ->get(['id', 'name']);
        $expenseCategories = ExpenseCategory::whereNull('deleted_at')->get(['id', 'name']);
        $user_auth = auth()->user();
        $settings = Setting::where('deleted_at', '=', null)->first();

        $defaultWarehouse = $user_auth->default_warehouse && Warehouse::where('id', $user_auth->default_warehouse)->whereNull('deleted_at')->exists()
            ?  $user_auth->default_warehouse
            : '';
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
        $moneyAccounts = UserAccountWarehouseService::getMoneyAccounts($user_auth);

        $currencies = Currency::whereNull('deleted_at')->get();
        $defaultCurrencyId = Currency::where('default_currency', true)->first()->id;
        $company = Setting::where('deleted_at', '=', null)->first();

        return [
            'warehouses' => $warehouses,
            'defaultWarehouse' => $defaultWarehouse,
            'moneyAccounts' => $moneyAccounts,
            'expensePeoples' => $expensePeoples,
            'suppliers' => $suppliers,
            'expenseCategories' => $expenseCategories,
            'currencies' => $currencies,
            'currency_id' => $defaultCurrencyId,
            'company' => $company
        ];
    }

    public function Print_Invoice(Request $request, $id)
    {
        $expense_data = BillableExpense::with('details.expenseProduct')
        ->where('deleted_at', '=', null)
        ->findOrFail($id);
    $expenseResource = new BillableExpenseShowResource($expense_data);
    $expenseData = $expenseResource->toArray($request);

    $expense = $expenseData['expense'];
    $details = $expenseData['details'];

    $settings = Setting::where('deleted_at', '=', null)->first();
    $symbol = Currency::where('id', '=', $expense_data->currency_id)->first()->code;

    $Html = view('pdf.invoice_expense', [
        'symbol' => $symbol,
        'setting' => $settings,
        'expense' => $expense,
        'details' => $details,
    ])->render();

    $mpdf = new Mpdf();
    $mpdf->WriteHTML($Html);
    $mpdf->Output('expense.pdf', 'D');
    }
}
