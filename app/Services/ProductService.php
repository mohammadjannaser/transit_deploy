<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\Unit;
use App\Models\Product;
use App\Models\SaleDetail;
use App\Models\ProductVariant;
use App\Models\PurchaseDetail;
use App\Models\AdjustmentDetail;
use App\Models\ComboProductItem;
use App\Models\product_warehouse;
use App\Models\ProductUniqueNumber;
use Illuminate\Support\Facades\Log;
use App\Models\ProductUniqueNumberOperation;

class ProductService
{
    public static function adjustStock(
        int $product_id,
        int $warehouse_id,
        float $quantity,
        string $type,
        $unit,
        ?int $product_variant_id = null

    ) {

        
        // Get the Current Product Info
        $product = Product::find($product_id);

        // Check if product type is combo then ajust the combo product stock else ajust the currrent product stock

        if ($product->type_product === 'combo')
        {
            // Find the related products
            foreach ($product->comboProducts as $comboProduct){
                $product_warehouse = product_warehouse::where('warehouse_id', $warehouse_id)
                ->where('product_id', $comboProduct->product_id)->first();

                if ($product_warehouse) {
                   
                    // Adjust the quantity based on the unit operator
                    $type === 'increment' ? $product_warehouse->qte += $quantity : $product_warehouse->qte -= $quantity;
                    $product_warehouse->save();
                }
            }

            self::calculateComboProductQuantity($product_id,$warehouse_id,null);


        }
        else 
        {
            $query = product_warehouse::where('warehouse_id', $warehouse_id)->where('product_id', $product_id);

            if ($product_variant_id) {
                $query->where('product_variant_id', $product_variant_id);
            }
    
            $product_warehouse = $query->first();

            if ($product_warehouse) {
                // Adjust the quantity based on the unit operator
                $quantity =  $unit ? $unit->operator === '/' ? $quantity / $unit->operator_value : $quantity * $unit->operator_value : $quantity;
                $type === 'increment' ? $product_warehouse->qte += $quantity : $product_warehouse->qte -= $quantity;
                $product_warehouse->save();
            }

            // Check if this product is part of any Combo product then Re Calculate the quantity
            if(ComboProductItem::where('product_id',$product_id)->exists()){
                self::calculateComboProductQuantity(null,$warehouse_id,$product_id);
            }
        }



    }

    private function calculateComboProductQuantity($product_id = null,$warehouse_id,$child_product_id = null)
    {


        if($product_id != null){
            $product = Product::find($product_id);
        }
        else {

            $product = ComboProductItem::where('product_id',$child_product_id)->first()->product;

        }
       
        $quantities = [];

        foreach ($product->comboProducts as $comboProduct) {
            $product_warehouse = product_warehouse::where('warehouse_id', $warehouse_id)
                ->where('product_id', $comboProduct->product_id)
                ->first();

            if ($product_warehouse) {
                $quantities[] = $product_warehouse->qte / $comboProduct->quantity;
            }
        }

        if (!empty($quantities)) {
            $smallest_qte = min($quantities);

            $combo_product_warehouse = product_warehouse::where('warehouse_id', $warehouse_id)
                ->where('product_id', $product->id)
                ->first();

            if ($combo_product_warehouse) {
                $combo_product_warehouse->qte = $smallest_qte;
                $combo_product_warehouse->save();
            }
        }
    }

    public static function unitCheck($unitId, $average_cost)
    {

        $unit = Unit::find($unitId);

        if (!$unit) {

            throw new \InvalidArgumentException("Unit with ID $unitId not found.");
        }

        return $unit->operator === "*"
            ? (float) $average_cost * (float) $unit->operator_value
            : (float) $average_cost / (float) $unit->operator_value;
    }


    public static function unitSaleCheck($totalQuantitySolds, $productId, $priceSet = false)
    {
        $totalQuantitySold = 0;
        foreach ($totalQuantitySolds as $totalQuantity) {
            $totalQuantitySold += self::unitSaleCheckObject($totalQuantity, $productId);
        }
        return $totalQuantitySold;
    }


    // unit sale check for profit start here

    public static function unitSaleCheckProfit($totalQuantities, $productId, $is_sale = false)
    {
        $result = [
            'totalQuantity' => 0,
            'amount' => 0,
            'count' => 0,
        ];

        foreach ($totalQuantities as $totalQuantity) {
            $data = self::unitSaleCheckObjectProfit($totalQuantity, $productId, $is_sale);
            $amount = 0;
            $amount = CurrencyService::getCalculatedCurrency($data['amount'], $totalQuantity->currency_id);
            $result['totalQuantity'] += $data['totalQuantity'];
            $result['amount'] += $amount;
            $result['count'] += $data['count'];

        }
        return [
            'data' => $result,
        ];
    }

    public static function unitSaleCheckObject($object, $productId)
    {
        $totalSold = 0;

        $wantedUnit = Unit::where('base_unit', '=', $object->sale_unit_id)->first();

        if ($wantedUnit) {
            if ($wantedUnit->operator == '/') {
                $totalSold += $object->quantity * $wantedUnit->operator_value;
            } else {
                $totalSold += $object->quantity / $wantedUnit->operator_value;
            }
        } else {
            $totalSold += $object->quantity;
        }
        // }
        return $totalSold;
    }



 





    // Get average cost of a product
    public static function getAverageCost($product_id, $variant_id = null)
    {


        if($variant_id){
            // if moving average cost is 0 then recalculate the product remain cost 
            $variant_product = ProductVariant::where('id', $variant_id)->first();
            if($variant_product->moving_avg_cost == null || $variant_product->moving_avg_cost <= 0 ){
                $variant_product->moving_avg_cost = self::movingAvgCostVariant($product_id, $variant_id);
                $variant_product->save();
            }
            return $variant_product->moving_avg_cost ?? 0;
        }
        else
        {
            // if moving average cost is 0 then recalculate the product remain cost 
            $product = Product::where('id', $product_id)->first();
            if($product->moving_avg_cost == null || $product->moving_avg_cost <= 0 ){
                $product->moving_avg_cost = self::movingAvgCost($product_id);
                $product->save();
            }

            return $product->moving_avg_cost ?? 0;

        }

   
    }

    // Convert purchase unit to sale unit
    public static function convertUnitCost($cost, $purchase_unit_id, $sale_unit_id)
    {
        $purchaseUnit = Unit::find($purchase_unit_id);
        $saleUnit = Unit::find($sale_unit_id);

        if (!$purchaseUnit || !$saleUnit) {
            return $cost;
        }
        if ($purchaseUnit->operator == '/') {
            $cost_per_base_unit = $cost / $purchaseUnit->operator_value;
        } else {
            $cost_per_base_unit = $cost * $purchaseUnit->operator_value;
        }

        if ($saleUnit->operator == '/') {
            return $cost_per_base_unit / $saleUnit->operator_value;
        } else {
            return $cost_per_base_unit * $saleUnit->operator_value;
        }
    }

    public static function calculateLoss($sale_id, $product_id, $returned_quantity, $variant_id = null)
    {
        $sale_detail = SaleDetail::
            where('sale_id', $sale_id)
            ->where('product_id', $product_id)
            ->when($variant_id, function ($query) use ($variant_id) {
                $query->where('product_variant_id', $variant_id);
            })
            ->first();
        $singleItemProfit = $sale_detail->profit / $sale_detail->quantity;
        $loss = $singleItemProfit * $returned_quantity;
        return $loss;
    }


    // Convert currency
    public static function lastPurchaseCost($value)
    {
    
        $product_id = $value['product_id'];
        $sale_currency = $value['currency_id'];
        $identifiers = $value['identifiers'];

        // dd($identifiers);

        $total_cost = 0;
        foreach ($identifiers as $identifier) {

            $operationDetails = ProductUniqueNumberOperation::where('custom_unique_number1', $identifier['custom_unique_number1'] ?? null)
                ->where('custom_unique_number2', $identifier['custom_unique_number2'] ?? null)
                ->where('custom_unique_number3', $identifier['custom_unique_number3'] ?? null)
                ->where('operation_type','purchase')
                ->orderBy('id', 'desc')
                ->first();
            
                // dd($operationDetails);

            // if the Ime exist then find the cost from the purchase 
            if ($operationDetails) {
                // I will use this in the future

                // Find the cost from purchase details table based on the operation_details_id
                $detail = PurchaseDetail::where('product_id', $product_id)->where('purchase_id', $operationDetails->operation_id)->first();

                // dd($detail);
    
                if ($detail) {
                    $total_cost += self::convertCurrency($detail->cost, $detail->currency_id, $sale_currency);
                }
                else{
                    $total_cost += self::productLastPurchaseCost($product_id,$sale_currency);
                }
            }
            else
            {
                $total_cost += self::productLastPurchaseCost($product_id,$sale_currency);
            }
    
        }
        // dd($total_cost);

        return $total_cost;
    }

    public function productLastPurchaseCost($productId, $sale_currency)
    {
        $detail = PurchaseDetail::where('product_id', $productId)->orderBy('id', 'desc')->first();

        if($detail)
        {
            return self::convertCurrency($detail->cost, $detail->currency_id, $sale_currency);
        }
        else return 0;
    }

    public static function calculateProfit($value)
    {
 
        $product = Product::where('id', $value['product_id'])->first();

        if(isset($value['price_currency_id'])){
            $value['currency_id'] = $value['price_currency_id'];
        }

        // Get the average cost in purchase currency
        $average_cost = self::getAverageCost($value['product_id'], $value['product_variant_id']);

        // Convert purchase unit to sale unit
        $converted_cost = self::convertUnitCost($average_cost,$product->unit_purchase_id,$product->unit_sale_id);

        // Convert purchase currency to price currency
        $converted_cost_currency = self::convertCurrency($converted_cost, $product->currency_id, $value['currency_id']);

        // Calculate total profit
        $total_cost = $converted_cost_currency * $value['quantity'];
        $profit = $value['subtotal'] - $total_cost;

        return ['profit' => $profit, 'total_cost' => $total_cost];
    }


    public static function saleDetailProfit($product_id,$product_variant_id = null,$quantity,$total,$currency_id)
    {
 
        $product = Product::where('id', $product_id)->first();

        // Get the average cost in purchase currency
        $average_cost = self::getAverageCost($product_id, $product_variant_id);

        // Convert purchase unit to sale unit
        $converted_cost = self::convertUnitCost($average_cost,$product->unit_purchase_id,$product->unit_sale_id);

        // Convert purchase currency to price currency
        $converted_cost_currency = self::convertCurrency($converted_cost, $product->currency_id, $currency_id);

        // Calculate total profit
        $total_cost = $converted_cost_currency * $quantity;
        $profit = $total - $total_cost;

        return ['profit' => $profit, 'total_cost' => $total_cost];
    }


    public static function convertCurrency($amount, $from_currency_id, $to_currency_id)
    {
        return CurrencyService::convertFromOneCurrencyToAnotherCurrency($amount, $from_currency_id, $to_currency_id);
    }

    // for profit check 
    public static function unitSaleCheckObjectProfit($object, $productId, $is_sale = false)
    {

        $totalQuantity = 0;
        $count = 0;
        $amount = 0;
        $unit = Unit::find($object->unit_id);

        if ($unit) {
            if ($unit->operator == '/') {
                if ($is_sale) {
                    $totalQuantity += $object->quantity / $unit->operator_value;
                    $amount = $object->amount * $unit->operator_value;

                } else {
                    $totalQuantity += $object->quantity;
                    $amount = $object->amount;

                }
            } else {

                if ($is_sale) {
                    $totalQuantity += $object->quantity * $unit->operator_value;
                    $amount = $object->amount;
                } else {
                    $totalQuantity += $object->quantity;
                    //  * $unit->operator_value;
                    $amount = $object->amount;

                }
            }
        } else {
            $totalQuantity += $object->quantity;
            $amount = $object->amount;
        }
        $count = $object->count;
        // }


        return [
            'totalQuantity' => $totalQuantity,
            'amount' => $amount,
            'count' => $count
        ];
    }

    public static function unitPurchaseCheckObject($object)
    {


        $totalPurchased = 0;

        $wantedUnit = Unit::where('id', $object->purchase_unit_id)->first();
        if ($wantedUnit) {
            if ($wantedUnit->operator == '/') {
                $totalPurchased += $object->quantity * $wantedUnit->operator_value;
            } else {
                $totalPurchased += $object->quantity / $wantedUnit->operator_value;
            }
        } else {
            $totalPurchased += $object->quantity;
        }
        // }
        return $totalPurchased;
    }

    // Calculate the average cost of a product.
    public static function averageCost($product_id)
    {
        $product = Product::find($product_id);

        $purchases = PurchaseDetail::join('purchases', 'purchases.id', '=', 'purchase_details.purchase_id')
            ->where('product_id', $product_id)
            ->get();

        $purchase_cost = 0;
        $purchase_quantity = 0;

        foreach ($purchases as $purchase) {
            $purchase_cost += $purchase->quantity * $purchase->net_cost_in_base_currency;
            $purchase_quantity += $purchase->quantity;
        }

        // Get the total cost and quantity for all adjustments of the product
        $adjustments = AdjustmentDetail::where('product_id', $product_id)->get();

        $adjustment_cost = 0;
        $adjustment_quantity = 0;
        foreach ($adjustments as $adjustment) {
            if ($adjustment->type == 'add') {
                $adjustment_cost += $adjustment->quantity * $purchase_cost;
                $adjustment_quantity += $adjustment->quantity;
            } else {
                $adjustment_cost -= $adjustment->quantity * $purchase_cost;
                $adjustment_quantity -= $adjustment->quantity;
            }
        }

        // Calculate the average cost
        $total_cost = $purchase_cost + $adjustment_cost;
        $total_quantity = $purchase_quantity + $adjustment_quantity;
        if ($total_quantity != 0) {

            $average_cost = $total_cost / $total_quantity;
        } else {
            $average_cost = $total_cost;
        }
        return $average_cost;
    }

    //! modified by haroon
    public static function remainingAverageCost($product_id)
    {
        $purchaseData = PurchaseDetail::select('id', 'total_cost As cost', 'product_id', 'purchase_unit_id', 'quantity', 'total', 'currency_id')
            ->where('product_id', $product_id)
            ->latest()->get();

        $productWarQty = product_warehouse::select('qte')->where("product_id", $product_id)->sum('qte');

        $totalCost = 0;
        $totalQty = 0;

        foreach ($purchaseData as $purchase) {

            $purchase_quantity = self::unitPurchaseCheckObject($purchase);

            $product = Product::find($product_id);

            $product_currency = $product->price_currency_id;

     

            if ($productWarQty < 0) {
                return CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchase->cost,
                    $purchase->currency_id,
                    $product_currency
                );
            } else if ($productWarQty > 0 && $productWarQty < $purchase_quantity) {

                $totalCost += CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchase->cost,
                    $purchase->currency_id,
                    $product_currency
                ) * $productWarQty;
                $totalQty += $productWarQty;
                $productWarQty = 0; // No more quantity left to process
            } else if ($productWarQty > 0) {

                $productWarQty -= $purchase_quantity;
                $totalCost += ($purchase_quantity * CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchase->cost,
                    $purchase->currency_id,
                    $product_currency
                ));
                $totalQty += $purchase_quantity;
            } else {
                break;
            }

        }

        if ($totalQty > 0) {
            return $totalCost / $totalQty;
        } else {
            return 0;
        }
    }


    //!average with variant
    public static function remainingAverageCostVariant($product_id, $variant_id)
    {
        $purchaseData = PurchaseDetail::select('id', 'total_cost As cost', 'product_id', 'purchase_unit_id', 'quantity', 'total', 'currency_id')
            ->where('product_id', $product_id)->where('product_variant_id', $variant_id)
            ->latest()->get();

        $productWarQty = product_warehouse::select('qte')->where("product_id", $product_id)
            ->where('product_variant_id', $variant_id)
            ->sum('qte');

        $totalCost = 0;
        $totalQty = 0;

        foreach ($purchaseData as $purchase) {

            $purchase_quantity = self::unitPurchaseCheckObject($purchase);

            $productVariant = ProductVariant::where('product_id', $product_id)->where('id', $variant_id)->first();

            $product_variant_currency = $productVariant->price_currency_id;            //price_currency added instead of currency_id bcuase the sale should display the average cost in price_currency_id


            if ($productWarQty < 0) {
                return CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchase->cost,
                    $purchase->currency_id,
                    $product_variant_currency
                );
            } else if ($productWarQty > 0 && $productWarQty < $purchase_quantity) {

                $totalCost += CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchase->cost,
                    $purchase->currency_id,
                    $product_variant_currency
                ) * $productWarQty;
                $totalQty += $productWarQty;
                $productWarQty = 0; // No more quantity left to process
            } else if ($productWarQty > 0) {

                $productWarQty -= $purchase_quantity;
                $totalCost += ($purchase_quantity * CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchase->cost,
                    $purchase->currency_id,
                    $product_variant_currency
                ));
                $totalQty += $purchase_quantity;
            } else {
                break;
            }

        }

        if ($totalQty > 0) {
            return $totalCost / $totalQty;
        } else {
            return 0;
        }
    }

    //! modified by haroon
    public static function movingAvgCost($product_id)
    {
        $purchaseData = PurchaseDetail::select('id', 'cost', 'product_id', 'purchase_unit_id', 'quantity', 'total', 'currency_id')
            ->where('product_id', $product_id)
            ->latest()->get();

        // dd($purchaseData);

        $productWarQty = product_warehouse::select('qte')->where("product_id", $product_id)->sum('qte');

        $totalCost = 0;
        $totalQty = 0;


        foreach ($purchaseData as $purchase) {

            $purchase_quantity = self::unitPurchaseCheckObject($purchase);

            $product = Product::find($product_id);

            $product_currency = $product->currency_id; 

            if ($productWarQty < 0) {
                return CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchase->cost,
                    $purchase->currency_id,
                    $product_currency
                );
            } else if ($productWarQty > 0 && $productWarQty < $purchase_quantity) {

                $totalCost += CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchase->cost,
                    $purchase->currency_id,
                    $product_currency
                ) * $productWarQty;
                $totalQty += $productWarQty;
                $productWarQty = 0; // No more quantity left to process
            } else if ($productWarQty > 0) {

                $productWarQty -= $purchase_quantity;
                $totalCost += ($purchase_quantity * CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchase->cost,
                    $purchase->currency_id,
                    $product_currency
                ));
                $totalQty += $purchase_quantity;
            } else {
                break;
            }

        }

        // dd($totalCost / $totalQty);
        if ($totalQty > 0) {
            // Calculate the average cost
            // dd($totalCost / $totalQty);
            return $totalCost / $totalQty;
        } else {
            return 0;
        }
    }


    //!average with variant
    public static function movingAvgCostVariant($product_id, $variant_id)
    {
        $purchaseData = PurchaseDetail::select('id', 'cost', 'product_id', 'purchase_unit_id', 'quantity', 'total', 'currency_id')
            ->where('product_id', $product_id)->where('product_variant_id', $variant_id)
            ->latest()->get();

        $productWarQty = product_warehouse::select('qte')->where("product_id", $product_id)
            ->where('product_variant_id', $variant_id)
            ->sum('qte');

        $totalCost = 0;
        $totalQty = 0;

        foreach ($purchaseData as $purchase) {

            $purchase_quantity = self::unitPurchaseCheckObject($purchase);

            $productVariant = ProductVariant::where('product_id', $product_id)->where('id', $variant_id)->first();

            $product_variant_currency = $productVariant->currency_id;            //price_currency added instead of currency_id bcuase the sale should display the average cost in price_currency_id


            if ($productWarQty < 0) {
                return CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchase->cost,
                    $purchase->currency_id,
                    $product_variant_currency
                );
            } else if ($productWarQty > 0 && $productWarQty < $purchase_quantity) {

                $totalCost += CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchase->cost,
                    $purchase->currency_id,
                    $product_variant_currency
                ) * $productWarQty;
                $totalQty += $productWarQty;
                $productWarQty = 0; // No more quantity left to process
            } else if ($productWarQty > 0) {

                $productWarQty -= $purchase_quantity;
                $totalCost += ($purchase_quantity * CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchase->cost,
                    $purchase->currency_id,
                    $product_variant_currency
                ));
                $totalQty += $purchase_quantity;
            } else {
                break;
            }

        }

        if ($totalQty > 0) {
            return $totalCost / $totalQty;
        } else {
            return 0;
        }
    }
    



    public static function remainingProductCost($product_id, $variant_id = null,$warehouse_id = null)
    {
        
        $purchaseData = PurchaseDetail::select('id', 'total_cost As cost', 'product_id', 'purchase_unit_id', 'quantity', 'total', 'currency_id')
            ->where('product_id', $product_id)->where('product_variant_id', $variant_id)
            ->latest()->get();

        $productWarQty = product_warehouse::select('qte')->where("product_id", $product_id)
            ->when($variant_id, function ($query) use ($variant_id) {
                return $query->where('product_variant_id', '=', $variant_id);
            })
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                return $query->where('warehouse_id', '=', $warehouse_id);
            })
            ->sum('qte');

        $totalCost = 0;
        $totalQty = 0;

        foreach ($purchaseData as $purchase) {

            $purchase_quantity = self::unitPurchaseCheckObject($purchase);

            $productVariant = ProductVariant::where('product_id', $product_id)->where('id', $variant_id)->first();

            $product_variant_currency = $productVariant->price_currency_id;            //price_currency added instead of currency_id bcuase the sale should display the average cost in price_currency_id


            if ($productWarQty < 0) {
                return CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchase->cost,
                    $purchase->currency_id,
                    $product_variant_currency
                );
            } else if ($productWarQty > 0 && $productWarQty < $purchase_quantity) {

                $totalCost += CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchase->cost,
                    $purchase->currency_id,
                    $product_variant_currency
                ) * $productWarQty;

                $totalQty += $productWarQty;
                $productWarQty = 0; // No more quantity left to process
            } else if ($productWarQty > 0) {

                $productWarQty -= $purchase_quantity;
                $totalCost += ($purchase_quantity * CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchase->cost,
                    $purchase->currency_id,
                    $product_variant_currency
                ));
                $totalQty += $purchase_quantity;
            } else {
                break;
            }

        }

        return $totalCost;

    }
}