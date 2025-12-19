<?php

namespace App\Http\Controllers;

use App\Http\Requests\PeopleAccountRequest;
use App\Http\Resources\PeopleAccountResource;
use App\Models\People;
use App\Models\PeopleAccount;
use App\Models\PeopleStatement;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;
class PeopleAccountController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->limit;
        $accounts = PeopleAccount::whereNull('deleted_at')
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where('name', 'LIKE', "%{$request->search}%")
                        ->orWhereHas('people', function ($query) use ($request) {
                            $query->where('name', 'LIKE', "%{$request->search}%");
                        });
                });
            });
        $totalRows = $accounts->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $accounts = $accounts->latest()->paginate($perPage);
        return PeopleAccountResource::collection($accounts)->additional(['totalRows' => $totalRows]);
    }

    public function specificPeopleAccounts(Request $request, $id)
    {
        $perPage = $request->limit;
        $accounts = PeopleAccount::with('currency:id,code,rate')->whereNull('deleted_at')
            ->where('people_id', $id);
        $totalRows = $accounts->count();
        $accounts = $accounts->latest()->paginate($perPage);
        $customerAccounts = PeopleAccount::where('people_id', $id)
            ->with('currency')
            ->get();
        $balance = $customerAccounts->map(function ($account) {
            return number_format($account->amount, 2) . $account->currency->code;
        })->implode('|');
        return PeopleAccountResource::collection($accounts)->additional(['totalRows' => $totalRows, 'balance' => $balance]);
    }
    public function store(PeopleAccountRequest $request)
    {
        $account=null;
        DB::transaction(function () use ($request,&$account) {
            $validated = $request->validated();
            $people = People::find($validated['people_id']);
            if (!$people) {
                return response()->json(['success' => false, 'message' => 'Person not found'], 404);
            }
            $existingAccount = PeopleAccount::where('people_id', $people->id)
                ->where('currency_id', $validated['currency_id'])
                ->first();

            if ($existingAccount) {
                return response()->json(['success' => false, 'message' => 'Account already exists'], 409);
            }
            $validated['initial_amount'] = $validated['amount'];
            $validated['amount'] = 0;

            $account = PeopleAccount::create($validated);

            
        }, 10);

        return response()->json(['success' => true, 'id' => $account->id], 201);
    }
    public function update(Request $request, $id)
    {
        $account = PeopleAccount::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required'
        ]);
        $account->update($validated);
        return response()->json(['success' => true, 'message' => 'account updated successfully']);
    }
}