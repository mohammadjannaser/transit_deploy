<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseProductRequest;
use App\Http\Resources\ExpenseProductResource;
use App\Models\ExpenseProduct;
use App\Models\ProductExpenseWarehouse;
use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ExpenseProductController extends Controller
{

    public function index(Request $request)
    {
        $perPage = $request->query('limit');
        $search = $request->query('search');
        $query = ExpenseProduct::search($search);
        if ($perPage == "-1") {
            $suppliers = $query->latest()->get();
        } else {
            $suppliers = $query->latest()->paginate($perPage);
        }
        $totalRows = $suppliers->count();
        return ExpenseProductResource::collection($suppliers)->additional(['totalRows' => $totalRows]);
    }
    public function show(ExpenseProduct $expenseProduct)
    {
        return ExpenseProductResource::make($expenseProduct);
    }
    public function store(ExpenseProductRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = Auth::id();
        $ExpenseProduct = ExpenseProduct::create($validated);
        $warehouses = Warehouse::whereNull('deleted_at')->pluck('id');
        if ($warehouses) {
            foreach ($warehouses as $warehouse) {

                $productExpenseWarehouse[] = [
                    'expense_product_id' => $ExpenseProduct->id,
                    'warehouse_id' => $warehouse,
                    'quantity' => 0,
                ];

            }
            ProductExpenseWarehouse::insert($productExpenseWarehouse);
        }
        return response()->json(['message' => 'expense product created successfully']);
    }
    public function update(ExpenseProductRequest $request, ExpenseProduct $expenseProduct)
    {
        $validated = $request->validated();
        $expenseProduct->update($validated);
        return response()->json(['message' => 'expense product updated successfully']);
    }
    public function destroy(ExpenseProduct $expenseProduct)
    {

        $expenseProduct->delete();
        ProductExpenseWarehouse::where('expense_product_id', $expenseProduct->id)->update([
            'deleted_at' => Carbon::now(),
        ]);
        return response()->noContent();
    }

    public function searchProductByWarehouse(Request $request,$id)
    {
        $search = $request->query('search');
        if (empty($id)) {
            abort(400, 'Warehouse ID is required.');
        }
        $productsInWarehouse = ProductExpenseWarehouse::where('warehouse_id', $id)
            ->whereHas('expenseProduct', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->with('expenseProduct')
            ->get();
        if ($productsInWarehouse->isNotEmpty()) {
            $responseProducts = $productsInWarehouse->map(function ($item) {
                return [
                    'name' => $item->expenseProduct->name,
                    'unit' => $item->expenseProduct->unit,
                    'id' => $item->expenseProduct->id,
                ];
            });
            return response()->json(['products' => $responseProducts]);
        }
    }


}
