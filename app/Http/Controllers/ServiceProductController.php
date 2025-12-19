<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceProductRequest;
use App\Http\Resources\ServiceProductResource;
use App\Models\Currency;
use App\Models\product_warehouse;
use App\Models\ServiceProduct;
use App\Models\Warehouse;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ServiceProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     */
    public function index(Request $request)
    {
        $perPage = $request->query('limit');
        $search = $request->query('search');
        $query = ServiceProduct::with('user:id,firstname', 'currency:id,code,rate')->search($search);
        $products = $query->latest()->paginate($perPage);
        $totalRows = $products->count();
        
        $currencies = Currency::whereNull('deleted_at')->get();

        $defaultCurrency = Currency::where('default_currency', '=', true)->first();
        $currency_id = $defaultCurrency->id;

        $filteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($currency_id) {
            return $currency['id'] == $currency_id;
        });
        $currentIndex = key($filteredCurrency);

        return ServiceProductResource::collection($products)->additional(['totalRows' => $totalRows, 'currencies' => $currencies, 'currentIndex' => $currentIndex, 'currency_id' => $currency_id]);
    }
    /**
     * Store a newly created resource in storage.
     *
    
     */
    public function store(ServiceProductRequest $request)
    {
        $validated = $request->validated();
        DB::beginTransaction();
        try {

            $validated['user_id'] = Auth::id();
            ServiceProduct::create($validated);
            DB::commit();
            return response()->json(['message' => 'service product created successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     */
    public function show(ServiceProduct $serviceProduct)
    {
        return ServiceProductResource::make($serviceProduct);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     */
    public function update(ServiceProductRequest $request, ServiceProduct $serviceProduct)
    {
        $serviceProduct->update(
            $request->validated()
        );
        return response()->json(['message' => 'service product updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     */
    public function destroy(ServiceProduct $serviceProduct)
    {
        $serviceProduct->delete();
        return response()->noContent();
    }
}
