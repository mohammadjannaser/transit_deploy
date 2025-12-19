<?php

namespace App\Http\Controllers;

use App\Http\Requests\PeopleStatementRequest;
use App\Http\Resources\MoneyExchangeResource;
use App\Http\Resources\PeopleStatementResource;
use App\Models\Currency;
use App\Models\MoneyAccount;
use App\Models\MoneyAccountStatement;
use App\Models\MoneyExchange;
use App\Models\People;
use App\Models\PeopleAccount;
use App\Models\PeopleStatement;
use App\Services\CurrencyService;
use App\Services\StatementService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;
use Intervention\Image\ImageManagerStatic as Image;

class PeopleStatementController extends Controller
{
    public function specificPeopleStatements(Request $request, $id)
    {
        $perPage = $request->limit;
        $type = $request->type;
        $people_account = $request->people_account;
        $statements = PeopleStatement::with('currency', 'user', 'peopleAccount', 'people')
            ->whereNull('deleted_at')
            ->when($type, function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->when($people_account, function ($query) use ($people_account) {
                $query->where('people_account_id', $people_account);
            });
        $totalRows = $statements->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $statements = $statements->latest()->paginate($perPage);

        return PeopleStatementResource::collection($statements)->additional(['totalRows' => $totalRows]);
    }
    public function show(PeopleStatement $peopleStatement)
    {
        return PeopleStatementResource::make($peopleStatement);
    }
    
    public function store(PeopleStatementRequest $request)
    {
        DB::transaction(function () use ($request) {

            // dd($request->all());


            $validated = $request->validated();
            $validated['user_id'] = Auth::id();
            $people = People::where('id', $validated['people_id'])->value('name');
            $currency = Currency::where('id', $validated['currency_id'])->first();
            $moneyAccount = MoneyAccount::where('id', $validated['account_id'])->first();

            // dd($validated['stakeholderAccount']);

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
            $amount = $validated['amount'];
            $originalAmount = $validated['amount'];
            $baseCurrencyId = Currency::where('base_currency', '=', true)->value('id');
            
            if (isset($validated['moneyAccount']['currency_id']) && $validated['moneyAccount']['currency_id'] == $validated['stakeholderAccount']['currency_id']) {
                $amount = $validated['amount'];
            }if (isset($validated['moneyAccount']['currency_id']) && $validated['moneyAccount']['currency_id'] != $validated['stakeholderAccount']['currency_id']) {
                $amountInBaseCurrency = CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $validated['amount'],
                    $validated['moneyAccount']['currency_id'],
                    $baseCurrencyId
                );
                $amount = CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $amountInBaseCurrency,
                    $baseCurrencyId,
                    $validated['stakeholderAccount']['currency_id']
                );
            }

            $type = '';
            if ($validated['debit_or_credit'] === 'PayMoney') {
                $type = 'PaymentSent';
            }
            if ($validated['debit_or_credit'] === 'ReceiveMoney') {
                $type = 'PaymentReceived';
            }

            $validated['amount'] = $amount;
            $validated['people_account_id'] = $peopleAccount->id;
            $validated['money_account_id'] = $moneyAccount->id ?? null;
            $validated['currency_id'] = $validated['stakeholderAccount']['currency_id'];
            $validated['rate'] = $currency->rate;
            $validated['type'] = $type;

            $fileName = null;

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $extension = strtolower($file->getClientOriginalExtension());

                // Generate safe file name
                $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '_', $file->getClientOriginalName());

                $uploadPath = public_path('/images/statements/');

                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                // If file is PDF → store directly
                if ($extension === 'pdf') {
                    $file->move($uploadPath, $fileName);
                } else {
                    // Image → compress/resize before saving
                    $imageFile = \Intervention\Image\Facades\Image::make($file->getRealPath());
                    $imageFile->save($uploadPath . $fileName, 85);
                }
            }

            $validated['image'] = $fileName;




            $statement = PeopleStatement::create($validated);
            if ($statement->type == 'PaymentSent' || $statement->type == 'PaymentReceived') {
                $statement->record_id = $statement->id;
                $statement->save();
            }

            if ($moneyAccount) {
                MoneyAccountStatement::create([
                    'currency_id' => $moneyAccount->currency_id,
                    'money_account_id' => $moneyAccount->id,
                    'record_id' => $statement->id,
                    'parent_id' => $statement->id,
                    'people_id' => $statement->people_id,
                    'type' => $type,
                    'date' => $validated['date'],
                    'amount' => $originalAmount,
                    'description' => $validated['description'],
                    'debit_or_credit' => $validated['debit_or_credit'],
                    'rate' => $currency->rate,
                ]);
            }
        }, 10);
        return response()->json(['message' => 'statment created successfully']);

    }

    public function pay_or_generate_salary(PeopleStatementRequest $request)
    {
        DB::transaction(function () use ($request) {

            $validated = $request->validated();
            $validated['user_id'] = Auth::id();
            $currency = Currency::where('id', $validated['currency_id'])->first();
            $moneyAccount = MoneyAccount::where('id', $validated['account_id'])->first();

            $peopleAccount = StatementService::getPeopleAccount($validated['people_id'], $validated['stakeholderAccount']['currency_id']);
            $amount = $validated['amount'];
            $originalAmount = $validated['amount'];
            $baseCurrencyId = Currency::where('base_currency', '=', true)->value('id');
            if (isset($validated['moneyAccount']['currency_id']) && $validated['moneyAccount']['currency_id'] == $validated['stakeholderAccount']['currency_id']) {
                $amount = $validated['amount'];
            }
            if (isset($validated['moneyAccount']['currency_id']) && $validated['moneyAccount']['currency_id'] != $validated['stakeholderAccount']['currency_id']) {
                $amountInBaseCurrency = CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $validated['amount'],
                    $validated['moneyAccount']['currency_id'],
                    $baseCurrencyId
                );

                $amount = CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $amountInBaseCurrency,
                    $baseCurrencyId,
                    $validated['stakeholderAccount']['currency_id']
                );
            }
            $validated['amount'] = $amount;
            $validated['people_account_id'] = $peopleAccount->id;
            $validated['money_account_id'] = $moneyAccount->id ?? null;
            $validated['currency_id'] = $validated['stakeholderAccount']['currency_id'];
            $validated['rate'] = $currency->rate;
            $statement = PeopleStatement::create($validated);
            $statement->record_id = $statement->id;
            $statement->save();


            if ($moneyAccount) {
                if($statement->type=='GeneratePayslip'){
                    return;
                }else{

                    MoneyAccountStatement::create([
                        'currency_id' => $validated['currency_id'],
                        'money_account_id' => $moneyAccount->id,
                        'record_id' => $statement->id,
                        'parent_id' => $statement->id,
                        'people_id' => $statement->people_id,
                        'type' => $validated['type'],
                        'date' => $validated['date'],
                        'amount' => $originalAmount,
                        'description' => $validated['description'],
                        'debit_or_credit' => $validated['debit_or_credit'],
                        'rate' => $currency->rate,
                    ]);
                }

            }
        }, 10);
        return response()->json(['message' => 'salary created successfully']);

    }

    public function update(PeopleStatementRequest $request, PeopleStatement $peopleStatement)
    {
        DB::transaction(function () use ($request, $peopleStatement) {

            $validated = $request->validated();
            $fileName = $peopleStatement->image; // keep old file by default

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $extension = strtolower($file->getClientOriginalExtension());

                // Create folder if not exists
                $uploadPath = public_path('/images/statements/');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                // Generate new filename
                $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '_', $file->getClientOriginalName());

                // ✅ Delete old file if exists
                if ($peopleStatement->image && file_exists($uploadPath . $peopleStatement->image)) {
                    unlink($uploadPath . $peopleStatement->image);
                }

                // ✅ If file is PDF → move only
                if ($extension === 'pdf') {
                    $file->move($uploadPath, $fileName);
                } else {
                    // ✅ If image → compress & save with Intervention
                    $imageFile = \Intervention\Image\Facades\Image::make($file->getRealPath());
                    $imageFile->save($uploadPath . $fileName, 85);
                }
            }

            $peopleStatement->update([
                'date'           => $validated['date'],
                'hijri_date'     => Jalalian::fromDateTime($validated['date'])->format('Y/m/d'),
                'description'    => $validated['description'] ?? null,
                'amount'         => $validated['amount'],
                'invoice_number' => $validated['invoice_number'] ?? $peopleStatement->invoice_number,
                'image'          => $fileName
            ]);

        }, 10);

        return response()->json(['message' => 'Statement updated successfully']);
    }



    public function destroy(PeopleStatement $peopleStatement)
    {
        DB::beginTransaction();
        try {

            if($peopleStatement->transaction_type=='payment'){

                MoneyAccountStatement::whereIn('type',[$peopleStatement->type,'return_amount'])
                ->where('parent_id', $peopleStatement->id)->delete();
            }   

            $peopleStatement->delete();


            
            DB::commit();
            return response()->noContent();
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['success' => false]);
        }
    }
    public function specificPayslipPayments(Request $request, $id)
    {
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;
        $from = $request->query('from');
        $to = $request->query('to');
        $query = PeopleStatement::with('moneyAccount:id,name', 'currency:id,code,rate', )
            ->where('people_id', $id)
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('date', [$from, $to]);
            });

        $totalRows = $query->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }

        $payslipPayments = $query->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();
        $totalSalaryInDifferentCurrencies = [];
        $totalAmountInDifferentCurrencies = [];
        foreach ($payslipPayments as $payment) {
            if (!isset($totalSalaryInDifferentCurrencies[$payment->currency_id])) {
                $totalSalaryInDifferentCurrencies[$payment->currency_id] = $payment->net_saalry;
            }
            $totalSalaryInDifferentCurrencies[$payment->currency_id] += $payment->net_salary;

            if (!isset($totalAmountInDifferentCurrencies[$payment->currency_id])) {
                $totalAmountInDifferentCurrencies[$payment->currency_id] = 0;
            }
            $totalAmountInDifferentCurrencies[$payment->currency_id] += $payment->amount;
        }
        $totalSalaryInDifferentCurrenciesFormatted = [];
        foreach ($totalSalaryInDifferentCurrencies as $currency_id => $amount) {
            $currencyCode = CurrencyService::getStoredCurrency($currency_id);
            $roundedAmount = round($amount, 2);
            $totalSalaryInDifferentCurrenciesFormatted[] = "{$roundedAmount}{$currencyCode}";

        }

        $totalAmountInDifferentCurrenciesFormatted = [];
        foreach ($totalAmountInDifferentCurrencies as $currency_id => $amount) {
            $currencyCode = CurrencyService::getStoredCurrency($currency_id);
            $roundedAmount = round($amount, 2);
            $totalAmountInDifferentCurrenciesFormatted[] = "{$roundedAmount}{$currencyCode}";
        }
        $totalSalary = !empty($totalSalaryInDifferentCurrenciesFormatted) ? implode(' | ', $totalSalaryInDifferentCurrenciesFormatted) : '';
        $totalAmount = !empty($totalAmountInDifferentCurrenciesFormatted) ? implode(' | ', $totalAmountInDifferentCurrenciesFormatted) : '';
        $moneyAccounts = DB::table('money_accounts')
            ->where('money_accounts.amount', '>', 0)
            ->whereNull('money_accounts.deleted_at')
            ->select('money_accounts.id', 'currencies.code', 'currencies.rate', 'money_accounts.amount', 'money_accounts.currency_id', DB::raw('CONCAT(money_accounts.name," (", currencies.code, ")") as name'))
            ->leftJoin('currencies', 'money_accounts.currency_id', '=', 'currencies.id') // Assuming 'currencies' is the table for the 'currency' relationship
            ->get();
        return PeopleStatementResource::collection($payslipPayments)->additional(['totalRows' => $totalRows, 'moneyAccounts' => $moneyAccounts, 'total_salary' => $totalSalary, 'total_amount' => $totalAmount]);
    }
    public function exchange(Request $request)
    {
        DB::transaction(function () use ($request) {
            $fromAccount = PeopleAccount::findOrFail($request->from_account);
            $toAccount = PeopleAccount::findOrFail($request->to_account);
            $hijri_date = Jalalian::fromDateTime($request->date)->format('Y/m/d');

            $exchange = MoneyExchange::create([
                'from_account_id' => $fromAccount->id,
                'to_account_id' => $toAccount->id,
                'from_account_amount' => $request->from_amount,
                'to_account_amount' => $request->to_amount,
                'exchange_type' => 'PeopleAccount',
                'notes' => $request->description,
                'date' => $request->date,
                'hijri_date' => $hijri_date,
                'people_id' => $request->people_id,
            ]);
            $statements = [
                [
                    'date' => $request->date,
                    'hijri_date' => $hijri_date,
                    'record_id' => $exchange->id,
                    'currency_id' => $fromAccount->currency_id,
                    'people_id' => $request->people_id,
                    'people_account_id' => $fromAccount->id,
                    'amount' => $request->from_amount,
                    'description' => $request->description,
                    'type' => 'exchange_from',
                    'debit_or_credit' => 'ReceiveMoney',
                    'rate' => $fromAccount->currency->rate
                ],
                [
                    'date' => $request->date,
                    'hijri_date' => $hijri_date,
                    'record_id' => $exchange->id,
                    'currency_id' => $toAccount->currency_id,
                    'people_id' => $request->people_id,
                    'people_account_id' => $toAccount->id,
                    'amount' => $request->to_amount,
                    'description' => $request->description,
                    'type' => 'exchange_to',
                    'debit_or_credit' => 'PayMoney',
                    'rate' => $toAccount->currency->rate
                ],
            ];
            foreach ($statements as $statement) {
                PeopleStatement::create($statement);
            }
        }, 10);
        return response()->json(['success' => true, 'message' => 'exchange created successfully']);
    }
    public function peopleExchange(Request $request, $id)
    {
        $perPage = $request->limit ?? 15;
        $exchanges = MoneyExchange::where('people_id', $id)
            ->orderByDesc('id')
            ->get();
        $totalRows = $exchanges->count();

        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        return MoneyExchangeResource::collection($exchanges)->additional(['totalRows' => $totalRows]);
    }
    public function deletePeopleExchange($id)
    {
        DB::beginTransaction();
        try{

            $statements = PeopleStatement::whereIn('type', ['exchange_from','exchange_to'])->where('record_id', $id)->get();

            foreach ($statements as $statement) {
                $statement->delete();
            }
            
            MoneyExchange::where('id', $id)->delete();
            DB::commit();
            return response()->noContent();

        } catch(Exception $e){
            DB::rollback();
            return response()->json(['success' => false]);
        }

    }


    public function updatePeopleExchange(Request $request, $id)
    {
        $exchange = MoneyExchange::where('id', $id)->first();
        $fromAccount = PeopleAccount::findOrFail($request->from_account);
        $toAccount = PeopleAccount::findOrFail($request->to_account);
        $hijri_date = Jalalian::fromDateTime($request->date)->format('Y/m/d');

        PeopleStatement::where('record_id', $id)
            ->whereIn('type', ['exchange_from', 'exchange_to'])
            ->delete();

        $statements = [
            [
                'date' => $request->date,
                'hijri_date' => $hijri_date,
                'record_id' => $exchange->id,
                'currency_id' => $fromAccount->currency_id,
                'people_id' => $request->people_id,
                'people_account_id' => $fromAccount->id,
                'amount' => $request->from_amount,
                'description' => $request->description,
                'type' => 'exchange_from',
                'debit_or_credit' => 'ReceiveMoney',
                'rate' => $fromAccount->currency->rate
            ],
            [
                'date' => $request->date,
                'hijri_date' => $hijri_date,
                'record_id' => $exchange->id,
                'currency_id' => $toAccount->currency_id,
                'people_id' => $request->people_id,
                'people_account_id' => $toAccount->id,
                'amount' => $request->to_amount,
                'description' => $request->description,
                'type' => 'exchange_to',
                'debit_or_credit' => 'PayMoney',
                'rate' => $toAccount->currency->rate
            ],
        ];
        foreach ($statements as $statement) {
            PeopleStatement::create($statement);
        }
        $exchange->update([
            'from_account_id' => $fromAccount->id,
            'to_account_id' => $toAccount->id,
            'from_account_amount' => $request->from_amount,
            'to_account_amount' => $request->to_amount,
            'exchange_type' => 'PeopleAccount',
            'notes' => $request->description,
            'date' => $request->date,
            'hijri_date' => $hijri_date,
        ]);
        return response()->json(['success' => true, 'message' => 'Exchange updated successfully']);
    }
}
