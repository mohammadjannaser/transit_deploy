<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\MoneyAccount;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;
use App\Models\MoneyExchange;
use App\Models\MoneyAccountUser;
use Illuminate\Support\Facades\DB;
use App\Models\MoneyAccountStatement;
use App\Http\Requests\MoneyAccountRequest;
use App\Http\Requests\MoneyExchangeRequest;
use App\Http\Resources\MoneyAccountResource;
use App\Http\Resources\MoneyTransferResource;
use App\Repositories\MoneyAccountRepositoryInterface;

class MoneyAccountController extends Controller
{
    protected $moneyAccountRepository;

    public function __construct(MoneyAccountRepositoryInterface $moneyAccountRepository)
    {
        $this->moneyAccountRepository = $moneyAccountRepository;

    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $moneyAccounts = DB::table('money_accounts')
                ->whereNull('money_accounts.deleted_at')
                ->select(
                    'money_accounts.id',
                    'currencies.code as currency',
                    'currencies.rate',
                    'money_accounts.amount',
                    'money_accounts.currency_id',
                    'money_accounts.name',
                    DB::raw('CONCAT(money_accounts.amount, " (", currencies.code, ")") as amountWithCode') // Added here
                )
                ->leftJoin('currencies', 'money_accounts.currency_id', '=', 'currencies.id')
                ->get();
        return [
            'money_accounts' => $moneyAccounts,
            'currencies' => $this->moneyAccountRepository->getAllCurrencies(),
        ];
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MoneyAccountRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['initial_amount'] = $validatedData['amount'];
        $validatedData['debit_or_Credit'] ='ReceiveMoney';
        return [
            $this->moneyAccountRepository->storeMoneyAccount($validatedData),
        ];

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\MoneyAccount  $moneyAccount
     * @return \Illuminate\Http\Response
     */
    public function show(MoneyAccount $moneyAccount)
    {
        return new MoneyAccountResource($moneyAccount);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\MoneyAccount  $moneyAccount
     * @return \Illuminate\Http\Response
     */
    public function update(MoneyAccountRequest $request, MoneyAccount $moneyAccount)
    {

        return [
            $this->moneyAccountRepository->updateMoneyAccount($request->validated(), $moneyAccount),
        ];


    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\MoneyAccount  $moneyAccount
     * @return \Illuminate\Http\Response
     */
    public function destroy(MoneyAccount $moneyAccount)
    {
        return $this->moneyAccountRepository->deleteMoneyAccount($moneyAccount);
    }

    public function deleteBySelection(Request $request)
    {
        return [
            $this->moneyAccountRepository->deleteMoneyAccountBySelection($request->input('selectedIds')),
        ];
    }
    // added by haroon the money transfer cruds
    public function indexMoneyTransfer(Request $request)
    {
        if(auth()->user()->is_all_moneyAccounts == 1){
            $authMoneyAccounts = MoneyAccount::pluck('id')->toArray();
        }
        else {
            $authMoneyAccounts = MoneyAccountUser::where('user_id', auth()->id()) ->pluck('money_account_id') ->toArray();
        }

        $perPage = $request->query('per_page');
        $search = $request->query('search');
        $fromAccount = $request->query('fromAccount');
        $toAccount = $request->query('toAccount');

        $query = MoneyExchange::where('exchange_type', 'MoneyAccount')
            ->when($fromAccount, function ($query) use ($fromAccount) {
                $query->where('from_account_id', $fromAccount);
            })
            ->when($toAccount, function ($query) use ($toAccount) {
                $query->where('to_account_id', $toAccount);
            })
            ->when($authMoneyAccounts, function ($query) use ($authMoneyAccounts) {
                $query->whereIn('from_account_id', $authMoneyAccounts);
            })
            ->search($search);

        $moneyTransfers = $perPage ? $query->latest()->paginate($perPage) : $query->latest()->get();
        $response = MoneyTransferResource::collection($moneyTransfers);

        // dd($moneyTransfers);
    
        return [
            'data' => $response,
            'total' => $moneyTransfers->total() ?? sizeOf($response),
            'money_accounts' =>$this->moneyAccountRepository->getAllMoneyAccounts(),
            'auth_money_accounts' => $this->moneyAccountRepository->getAuthMoneyAccounts(),
            'currencies' => $this->moneyAccountRepository->getAllCurrencies(),
        ];

    }
    public function showMoneyTransfer($id)
    {
        $moneyTransfer = MoneyExchange::where('id', $id)->first();
        return MoneyTransferResource::make($moneyTransfer);

    }
    public function storeMoneyTransfer(MoneyExchangeRequest $request)
    {
        return [
            $this->moneyAccountRepository->storeMoneyExchange($request->validated()),
        ];
    }
    public function updateMoneyTransfer(MoneyExchangeRequest $request, $id)
    {
  
        \DB::beginTransaction();
        try {
            $moneyTransfer = MoneyExchange::findOrFail($id);


            MoneyAccountStatement::where('record_id', $id)
                ->where('type', 'money_transfer')->where('money_account_id', $moneyTransfer->from_account_id)
                ->update([
                    'amount' => $request['from_account_amount'],
                    'date' => $request['date'],
                    'hijri_date' => Jalalian::fromDateTime($request['date'])->format('Y/m/d'),
                    'description' => $request['notes'],
                ]);
            
            MoneyAccountStatement::where('record_id', $id)
                ->where('type', 'money_transfer')->where('money_account_id', $moneyTransfer->to_account_id)
                ->update([
                    'amount' => $request['to_account_amount'],
                    'date' => $request['date'],
                    'hijri_date' => Jalalian::fromDateTime($request['date'])->format('Y/m/d'),
                    'description' => $request['notes'],
                ]);

            // dd($request->validated());

            $moneyTransfer->update($request->validated());

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['error' => 'An error occurred while updating the money exchange.'], 500);
        }

        return response()->json(['success' => 'Money exchange updated successfully.']);
    }

    public function destroyMoneyTransfer($id)
    {
        DB::beginTransaction();

        try {
            
            MoneyExchange::where('id', $id)->delete();
            MoneyAccountStatement::where('record_id', $id)->where('type', 'money_transfer')->delete();

            DB::commit();
            return response()->noContent();
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'An error occurred while deleting the money exchange.'], 500);
        }

    }
    public function getSpecificStatements(Request $request, $id)
    {
        $statements = MoneyAccountStatement::where('money_acount_id', $id)->get();
        return response()->json(['data' => $statements]);
    }
}
