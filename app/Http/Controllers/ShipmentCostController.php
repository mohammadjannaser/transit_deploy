<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShippmentCostRequest;
use App\Http\Requests\UpdateShippmentCostRequest;
use App\Http\Resources\ShippmentCostResource;
use App\Models\Currency;
use App\Models\MoneyAccount;
use App\Models\MoneyAccountStatement;
use App\Models\ShippmentCost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Morilog\Jalali\Jalalian;

class ShipmentCostController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('perPage');
        $shipment = ShippmentCost::query();
        $shipments = $perPage ? $shipment->latest()->paginate($perPage) : $shipment->latest()->get();
        return
            // ShippmentCostResource
            ShippmentCostResource::collection($shipments);

    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreShippmentCostRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['user_id'] = Auth::id();
        $validatedData['hijri_date'] = Jalalian::fromDateTime($validatedData['date'])->format('Y/m/d');


        $currencyId = MoneyAccount::where('id', $validatedData['money_account_id'])->value('currency_id');
        $rate = Currency::where('id', $currencyId)->value('rate');
        $validatedData['rate'] = $rate;
        $shipment = ShippmentCost::create($validatedData);

        MoneyAccountStatement::create([
            'currency_id' => $currencyId,
            'money_account_id' => $validatedData['money_account_id'],
            'type' => 'shipment',
            'date' => $validatedData['date'],
            'hijri_date' => Jalalian::fromDateTime($validatedData['date'])->format('Y/m/d'),
            'amount' => $validatedData['amount'],
            'record_id' => $shipment->id,
            'parent_id' => $shipment->id,
            'description' => $validatedData['description'],
            'debit_or_credit' => 'PayMoney',
            'rate' => $rate,
        ]);

        MoneyAccount::find($validatedData['money_account_id'])->decrement('amount', $validatedData['amount']);

        return response()->json('shipment created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(ShippmentCost $ShippmentCost)
    {
        return ShippmentCostResource::make($ShippmentCost);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateShippmentCostRequest $request, $id)
    {

        $ShippmentCost = ShippmentCost::find($id);
        $validatedData = $request->validated();
        $validatedData['hijri_date'] = Jalalian::fromDateTime($validatedData['date'])->format('Y/m/d');

        MoneyAccount::find($ShippmentCost->money_account_id)->increment('amount', $ShippmentCost->amount);

        $statement = MoneyAccountStatement::where('record_id', $id)
            ->where('type', 'shipment')->first();
        // $statement

        $currency_id = MoneyAccount::where('id', $validatedData['money_account_id'])->value('currency_id');
        $currency = Currency::where('id', $currency_id)->first();

        $statement->update([
            'money_account_id' => $validatedData['money_account_id'],
            'date' => $validatedData['date'],
            'hijri_date' => Jalalian::fromDateTime($validatedData['date'])->format('Y/m/d'),
            'amount' => $validatedData['amount'],
            'currency_id' => $currency_id,
            'rate' => $currency->rate,
        ]);
        $validatedData['rate'] = $currency->rate;
        $ShippmentCost->update($validatedData);
        MoneyAccount::find($ShippmentCost->money_account_id)->decrement('amount', $ShippmentCost->amount);

        return response()->json('shipment updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Find the shipment cost record
        $shipmentCost = ShippmentCost::find($id);

        // If not found, return a 404 response
        if (!$shipmentCost) {
            return response()->json(['message' => 'Shipment cost not found'], 404);
        }

        // Delete the related money account statement (if exists)
        MoneyAccountStatement::where('record_id', $id)
            ->where('type', 'shipment')
            ->delete();

        // Delete the shipment cost
        $shipmentCost->delete();

        // Return a 204 No Content response
        return response()->noContent();
    }


    public function purchaseShipments($id)
    {

        $ShippmentCosts = ShippmentCost::where('purchase_id', $id)->orderByDesc('created_at')->get();

        return ShippmentCostResource::collection($ShippmentCosts);

    }
}
