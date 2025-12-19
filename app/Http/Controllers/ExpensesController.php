<?php

namespace App\Http\Controllers;
use App\Http\Requests\ExpenseRequest;
use App\Http\Resources\ExpenseResource;
use App\Models\MoneyAccountStatement;
use App\Models\UserWarehouse;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Role;
use App\Models\Warehouse;
use App\Services\CurrencyService;
use App\Services\UserAccountWarehouseService;
use App\utils\helpers;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Currency;
use App\Http\Resources\MoneyAccountResource;
use App\Models\MoneyAccount;
use Morilog\Jalali\Jalalian;

class ExpensesController extends BaseController
{

    //-------------- Show All  Expenses -----------\\

    public function index(request $request)
    {
        $this->authorizeForUser($request->user('api'), 'view', Expense::class);

        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $columns = [0 => 'Ref', 1 => 'warehouse_id', 2 => 'date', 3 => 'expense_category_id'];
        $param = [0 => 'like', 1 => '=', 2 => '=', 3 => '='];

        $Expenses = Expense::with('expense_category', 'warehouse')
            ->where('deleted_at', '=', null)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })->filter($request, $columns, $param);

        $totalRows = $Expenses->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }

        $Expenses = $Expenses->offset($offSet)->limit($perPage)->orderBy($order, $dir)->get();

        $expenseSummary = $Expenses->groupBy('currency_id')->map(function ($group) {
            $currency = Currency::find($group->first()->currency_id);
            $totalAmount = $group->sum('amount');
            return $currency->code . ' ' . $totalAmount;
        })->values()->implode(' | ');


        $Expenses_category = ExpenseCategory::where('deleted_at', '=', null)->get(['id', 'name']);
        $user_auth = auth()->user();
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
        return ExpenseResource::collection($Expenses)->additional([
            'Expenses_category' => $Expenses_category,
            'warehouses' => $warehouses,
            'totalRows' => $totalRows,
            'total_expenses' => $expenseSummary,
        ]);

    }
    //-------------- Store New Expense -----------\\

    public function store(ExpenseRequest $request)
    {

        $this->authorizeForUser($request->user('api'), 'create', Expense::class);
        $expense = null;
        DB::transaction(function () use ($request, &$expense) {
            $validated = $request->validated();
            $moneyAccount = MoneyAccount::where('id', $validated['money_account_id'])->first();

            $validated['user_id'] = Auth::id();
           
            $validated['hijri_date'] = Jalalian::fromDateTime($validated['date'])->format('Y/m/d');
            $validated['currency_id'] = $moneyAccount->currency_id;
            $validated['rate'] = Currency::where('id', $validated['currency_id'])->value('rate');

            // dd($validated);
            $expense = Expense::create($validated);

            MoneyAccountStatement::create([
                'currency_id' => $expense->currency_id,
                'money_account_id' => $expense->money_account_id,
                'type' => 'expense',
                'date' => $expense->date,
                'hijri_date' => $expense->hijri_date,
                'amount' => $expense->amount,
                'ref' => $expense->Ref,
                'description' => $expense->details,
                'debit_or_credit' => 'PayMoney',
                'rate' => $expense->rate,
                'record_id' => $expense->id,
                'parent_id' => $expense->id,
            ]);

        }, 10);
        return response()->json(['success' => true, 'category' => $expense]);
    }

    //-------------- Update  Expense -----------\\

    public function update(ExpenseRequest $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'update', Expense::class);
        DB::transaction(function () use ($request, $id) {

            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $expense = Expense::findOrFail($id);

            if (!$view_records) {
                $this->authorizeForUser($request->user('api'), 'check_record', $expense);
            }
            MoneyAccountStatement::where('record_id', $id)->where('type', 'expense')->delete();


            $validated = $request->validated();
            $new_money_account_id = $validated['money_account_id'];
            $new_money_account = MoneyAccount::where('id', $new_money_account_id)->first();
            $new_currency_id = $new_money_account->currency_id;
            $validated['currency_id'] = $new_currency_id;

            $validated['hijri_date'] = Jalalian::fromDateTime($validated['date'])->format('Y/m/d');
            $validated['rate'] = Currency::where('id', $validated['currency_id'])->value('rate');

            $expense->update($validated);


            MoneyAccountStatement::create([
                'money_account_id' => $new_money_account_id,
                'amount' => $validated['amount'],
                'date' => $validated['date'],
                'hijri_date' => Jalalian::fromDateTime($validated['date'])->format('Y/m/d'),
                'currency_id' => $new_currency_id,
                'record_id' => $id,
                'parent_id' => $id,
                'type' => 'expense',
                'debit_or_credit' => 'PayMoney',
                'rate' => $expense->rate,
                'ref' => $expense->Ref,
            ]);
        }, 10);

        return response()->json(['success' => true]);
    }

    //-------------- Delete Expense -----------\\

    public function destroy(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'delete', Expense::class);
        DB::transaction(function () use ($request, $id) {

            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $expense = Expense::findOrFail($id);

            if (!$view_records) {
                $this->authorizeForUser($request->user('api'), 'check_record', $expense);
            }

            MoneyAccountStatement::where('record_id', $id)->where('type', 'expense')->delete();

            $expense->update([ 'deleted_at' => Carbon::now(),]);
        }, 10);
        return response()->json(['success' => true]);
    }

    //-------------- Delete by selection  ---------------\\

    public function delete_by_selection(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'delete', Expense::class);
        DB::transaction(function () use ($request) {

            $selectedIds = $request->selectedIds;
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');

            foreach ($selectedIds as $expense_id) {
                $expense = Expense::findOrFail($expense_id);

                MoneyAccountStatement::where('record_id', $expense_id)->where('type', 'expense')->delete();

                if (!$view_records) {
                    $this->authorizeForUser($request->user('api'), 'check_record', $expense);
                }
                $expense->update([
                    'deleted_at' => Carbon::now(),
                ]);
            }
        }, 10);

        return response()->json(['success' => true]);
    }


    //---------------- Show Form Create Expense ---------------\\

    public function create(Request $request)
    {

        // $this->authorizeForUser($request->user('api'), 'create', Expense::class);

        $user_auth = auth()->user();
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
        $moneyAccounts = UserAccountWarehouseService::getMoneyAccounts($user_auth);

        $Expenses_category = ExpenseCategory::where('deleted_at', '=', null)->get(['id', 'name']);
        $currency = Currency::where('default_currency', '=', true)->first()->code;
        return response()->json([
            'Expenses_category' => $Expenses_category,
            'currency' => $currency,
            'warehouses' => $warehouses,
            'currencies' => Currency::whereNull('deleted_at')->get(),
            'money_accounts' => $moneyAccounts,
        ]);
    }

    //------------- Show Form Edit Expense -----------\\

    public function edit(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'update', Expense::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $Expense = Expense::where('deleted_at', '=', null)->findOrFail($id);

        if (!$view_records) {
            $this->authorizeForUser($request->user('api'), 'check_record', $Expense);
        }


        $user_auth = auth()->user();
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
        $moneyAccounts = UserAccountWarehouseService::getMoneyAccounts($user_auth);


        $Expenses_category = ExpenseCategory::where('deleted_at', '=', null)->get(['id', 'name']);
        return ExpenseResource::make($Expense)->additional([
            'currency' => CurrencyService::getStoredCurrency($Expense->currency_id),
            'expense_Category' => $Expenses_category,
            'warehouses' => $warehouses,
            'currencies' => Currency::whereNull('deleted_at')->get(),
            'money_accounts' => $moneyAccounts,
        ]);

    }

}
