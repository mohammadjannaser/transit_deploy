<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShipmentRequest;
use App\Http\Resources\ShipmentResource;
use App\Models\Shipment;
use App\Models\Sale;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShipmentController extends BaseController
{

    //----------- Get ALL Shipments-------\\

    public function index(request $request)
    {
        $this->authorizeForUser($request->user('api'), 'view', Shipment::class);

        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;

        $shipments = Shipment::with('sale', 'sale.people', 'sale.warehouse')->search($request->search);


        $totalRows = $shipments->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $shipments_data = $shipments->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();

        return ShipmentResource::collection($shipments_data)->additional([
            'totalRows' => $totalRows,
        ]);

    }



    //----------- Store new Shipment -------\\

    public function store(ShipmentRequest $request)
    {
        $this->authorizeForUser($request->user('api'), 'create', Shipment::class);

        \DB::transaction(function () use ($request) {
            $validated = $request->validated();
            $validated['Ref'] = uniqid('SH-', true);


            // dd($validated);

            $shipment = Shipment::updateOrCreate(
                ['Ref' => $validated['Ref'] ?? null], 
                [
                    'user_id' => Auth::id(),
                    'sale_id' => $validated['sale_id'],
                    'delivered_to' => $validated['delivered_to'],
                    'shipping_address' => $validated['shipping_address'],
                    'shipping_details' => $validated['shipping_details'],
                    'status' => $validated['status'],
                ]
            );

            // Update the sale's shipping status
            $sale = Sale::findOrFail($validated['sale_id']);
            $sale->update(['shipping_status' => $validated['status']]);
        }, 10);

        return response()->json(['success' => true]);
    }


    public function show($id)
    {

        $get_shipment = Shipment::where('sale_id', $id)->first();

        if ($get_shipment) {

            $shipment_data['Ref'] = $get_shipment->Ref;
            $shipment_data['sale_id'] = $get_shipment->sale_id;
            $shipment_data['delivered_to'] = $get_shipment->delivered_to;
            $shipment_data['shipping_address'] = $get_shipment->shipping_address;
            $shipment_data['status'] = $get_shipment->status;
            $shipment_data['shipping_details'] = $get_shipment->shipping_details;

        } else {


            $shipment_data['sale_id'] = $id;
            $shipment_data['delivered_to'] = '';
            $shipment_data['shipping_address'] = '';
            $shipment_data['status'] = '';
            $shipment_data['shipping_details'] = '';
        }
        return response()->json([
            'shipment' => $shipment_data,
        ]);

    }


    //----------- Update Shipment-------\\

    public function update(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'update', Shipment::class);

        request()->validate([
            'status' => 'required',
        ]);

        \DB::transaction(function () use ($request, $id) {

            Shipment::whereId($id)->update($request->all());

            $sale = Sale::findOrFail($request['sale_id']);
            $sale->update([
                'shipping_status' => $request['status'],
            ]);

        }, 10);

        return response()->json(['success' => true]);

    }

    //----------- delete Shipment-------\\

    public function destroy(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'delete', Shipment::class);

        \DB::transaction(function () use ($request, $id) {

            $shipment = Shipment::find($id);
            $shipment->delete();

            $sale = Sale::findOrFail($shipment->sale_id);
            $sale->update([
                'shipping_status' => $request['status'],
            ]);

        }, 10);

        return response()->json(['success' => true]);

    }



}
