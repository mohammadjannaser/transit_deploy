<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Group;
use App\Models\People;
use App\Models\Setting;
use App\Models\Currency;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;
use App\Models\PeopleAccount;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\PeopleRequest;
use Illuminate\Support\Facades\File;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\PeopleResource;
use App\Http\Controllers\BaseController;
use App\Services\UserAccountWarehouseService;

class PeopleController extends BaseController
{

    protected $model = People::class;
    protected $resource = PeopleResource::class;

    public function index(PaginateRequest $request)
    {
        return $this->resource::collection($this->listRecord($request,$this->model,['type','group_id','name','phone','email']));
    }

    public function allPeople(Request $request)
    {
        return People::where('deleted_at', '=', null)->filter($request)->get(['id', 'name']);
    }


    public function store(PeopleRequest $request)
    {
        $validated = $request->validated();
        $people = null;
        DB::transaction(function () use ($validated, &$people) {

            $personalDocument = null;
            $tazkiraDocument = null;
            $otherDocument = null;

            if (isset($validated['personal_document'])) {
                $personalDocument = $validated['personal_document']->store('employee_documents/', 'public');
            }
            if (isset($validated['tazkira_document'])) {
                $tazkiraDocument = $validated['tazkira_document']->store('employee_documents/', 'public');
            }
            if (isset($validated['other_document'])) {
                $otherDocument = $validated['other_document']->store('employee_documents/', 'public');
            }
            $validated['personal_document'] = $personalDocument;
            $validated['tazkira_document'] = $tazkiraDocument;
            $validated['other_document'] = $otherDocument;
            $people = People::create($validated);

            if (isset($validated['account_name']) && isset($validated['amount']) && isset($validated['debit_or_credit']) && isset($validated['currency_id'])) {
                PeopleAccount::create([
                    'name' => $validated['account_name'],
                    'amount' => $validated['amount'],
                    'initial_amount' => $validated['amount'],
                    'currency_id' => $validated['currency_id'],
                    'debit_or_credit' => $validated['debit_or_credit'],
                    'date' => Carbon::now(),
                    'hijri_date' => Jalalian::fromDateTime(Carbon::now())->format('Y/m/d'),
                    'created_at' => Carbon::now(),
                    'people_id' => $people->id,
                ]);
            }
        }, 10);

        return response()->json(['success' => true, 'people' => $people]);
    }
    public function show($id)
    {
        $people = People::findOrFail($id);
        return PeopleResource::make($people);
    }

    public function edit(Request $request, $id)
    {
        $employee = People::where('type', 'employee')->whereNull('deleted_at')->findOrFail($id);
        $currencies = Currency::where('id', $employee->currency_id)->where('deleted_at', '=', null)->get();

        $employee->personal_document = $employee->personal_document ? asset('storage/' . $employee->personal_document) : null;
        $employee->tazkira_document = $employee->tazkira_document ? asset('storage/' . $employee->tazkira_document) : null;
        $employee->other_document = $employee->other_document ? asset('storage/' . $employee->other_document) : null;

        return response()->json([
            'employee' => $employee,
            'currencies' => $currencies,
        ]);
    }

    public function create()
    {
        $currencies = Currency::whereNull('deleted_at')->get();
        return response()->json([
            'currencies' => $currencies,

        ]);
    }


    public function updateEmployee(PeopleRequest $request, $id)
    {
        $people = People::where('id', $id)->first();
        $validatedData = $request->validated();

        $personalDocument = null;
        $tazkiraDocument = null;
        $otherDocument = null;
        if (isset($validatedData['personal_document'])) {
            $personalDocument = $validatedData['personal_document'];
        }

        if (isset($validatedData['tazkira_document'])) {
            $tazkiraDocument = $validatedData['tazkira_document'];
        }
        if (isset($validatedData['other_document'])) {
            $otherDocument = $validatedData['other_document'];
        }


        $personalDocumentPath = null;
        if (is_null($personalDocument)) {
            $oldpersonalDocument = public_path('storage/' . str_replace('/', DIRECTORY_SEPARATOR, $people->personal_document));
            if (File::exists($oldpersonalDocument)) {
                File::delete($oldpersonalDocument);
            }
        }
        if (is_string($personalDocument)) {
            $personalDocumentPath = $people->personal_document;
        }
        if
        ($personalDocument !== null && !is_string($personalDocument) && $personalDocument->isValid()) {
            $oldpersonalDocument = public_path('storage/' . str_replace('/', DIRECTORY_SEPARATOR, $people->personal_document));

            if (File::exists($oldpersonalDocument)) {
                File::delete($oldpersonalDocument);
            }
            $personalDocumentPath = $personalDocument->store('employee_documents', 'public');
        }
        $tazkiraDocumentPath = null;
        if (is_null($tazkiraDocument)) {
            $oldtazkiraDocument = public_path('storage/' . str_replace('/', DIRECTORY_SEPARATOR, $people->tazkira_document));
            if (File::exists($oldtazkiraDocument)) {
                File::delete($oldtazkiraDocument);
            }
        }
        if (is_string($tazkiraDocument)) {
            $tazkiraDocumentPath = $people->tazkira_document;
        }
        if ($tazkiraDocument !== null && !is_string($tazkiraDocument) && $tazkiraDocument->isValid()) {
            $oldtazkiraDocument = public_path('storage/' . str_replace('/', DIRECTORY_SEPARATOR, $people->tazkira_document));

            if (File::exists($oldtazkiraDocument)) {
                File::delete($oldtazkiraDocument);
            }
            $tazkiraDocumentPath = $tazkiraDocument->store('employee_documents', 'public');
        }
        $otherDocumentPath = null;
        if (is_null($otherDocument)) {
            $oldotherDocument = public_path('storage/' . str_replace('/', DIRECTORY_SEPARATOR, $people->other_document));
            if (File::exists($oldotherDocument)) {
                File::delete($oldotherDocument);
            }
        }
        if (is_string($otherDocument)) {
            $otherDocumentPath = $people->other_document;
        }
        if ($otherDocument !== null && !is_string($otherDocument) && $otherDocument->isValid()) {
            $oldotherDocument = public_path('storage/' . str_replace('/', DIRECTORY_SEPARATOR, $people->other_document));

            if (File::exists($oldotherDocument)) {
                File::delete($oldotherDocument);
            }
            $otherDocumentPath = $otherDocument->store('employee_documents', 'public');
        }
        $validatedData['personal_document'] = $personalDocumentPath;
        $validatedData['tazkira_document'] = $tazkiraDocumentPath;
        $validatedData['other_document'] = $otherDocumentPath;

        $people->update($validatedData);
        return response()->json(['success' => true]);
    }


    public function update(PeopleRequest $request, $id)
    {
        $people = People::where('id', $id)->first();
        $validatedData = $request->validated();
        $people->update($validatedData);
        return response()->json(['success' => true]);
    }


    public function destroy($id)
    {
        $people = People::findOrFail($id);
        if ($people->type === 'employee') {
            $documents = [
                $people->personal_document,
                $people->tazkira_document,
                $people->other_document,
            ];

            foreach ($documents as $document) {
                if ($document) {
                    $documentPath = public_path('storage/' . str_replace('/', DIRECTORY_SEPARATOR, $document));
                    if (File::exists($documentPath)) {
                        File::delete($documentPath);
                    }
                }
            }
        }
        $people->delete();
        return response()->noContent();
    }


    public function delete_by_selection(Request $request)
    {


        $selectedIds = $request->selectedIds;
        foreach ($selectedIds as $employee_id) {
            $employee = People::findOrFail($employee_id);
            $documents = [
                $employee->personal_document,
                $employee->tazkira_document,
                $employee->other_document,
            ];

            foreach ($documents as $document) {
                if ($document) {
                    $documentPath = public_path('storage/' . str_replace('/', DIRECTORY_SEPARATOR, $document));
                    if (File::exists($documentPath)) {
                        File::delete($documentPath);
                    }
                }
            }
            People::whereId($employee_id)->update([
                'deleted_at' => Carbon::now(),
            ]);
        }
        return response()->json(['success' => true]);

    }
    public function delete_by_selection_stakeholder(Request $request)
    {
        $selectedIds = $request->selectedIds;
        foreach ($selectedIds as $stakeholderId) {
            People::whereId($stakeholderId)->update([
                'deleted_at' => Carbon::now(),
            ]);
        }
        return response()->json(['success' => true]);

    }
    public function delete_by_selection_owner(Request $request)
    {
        $selectedIds = $request->selectedIds;
        foreach ($selectedIds as $ownerId) {

            People::whereId($ownerId)->update([
                'deleted_at' => Carbon::now(),
            ]);
        }
        return response()->json(['success' => true]);
    }

    public function getOwners(Request $request)
    {
        $request->merge(['type' => 'owner']);
        return $this->resource::collection($this->listRecord($request,$this->model,['type','group_id','name','phone','email']));
    }
    
    public function getEmployees(Request $request)
    {
        $perPage = $request->limit;
        $search = $request->query('search');

        $query = People::where('type', 'employee')->search($search);
        $totalRows = $query->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $query = $query->latest()->paginate($perPage);
        $additionalData = $this->commonData();
        $additionalData['totalRows'] = $totalRows;
        return PeopleResource::collection($query)->additional(
            [
                'additionalData' => $additionalData
            ]
        );

    }


    public function commonData()
    {
        $currency = Currency::where('default_currency', true)->first()->code;
        $currencies = Currency::whereNull('deleted_at')->get();
        $user_auth = auth()->user();

        $moneyAccounts = UserAccountWarehouseService::getMoneyAccounts($user_auth);
        return [
            'moneyAccounts' => $moneyAccounts,
            'currency' => $currency,
            'currencies' => $currencies,
        ];
    }
}
