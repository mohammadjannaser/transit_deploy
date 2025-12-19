<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\ProductUniqueNumber;
use App\Models\ProductUniqueNumberOperation;
use App\Models\Setting;

class UniqIdentifierService
{
    public static function deleteOperations($operation_type , $operation_id,$product_id)
    {
        $recordToDelete = ProductUniqueNumberOperation::where('operation_type', $operation_type)
            ->where('operation_id', $operation_id)
            ->where('product_id', $product_id)->get();

        $recordToDelete->each(function ($record) {
            $record->delete();
        });
        
    }

    public static function handleItendifierOperation(
        $identifiers,
        $product_id,
        $warehouse_id,
        $product_variant_id,
        $is_exist,
        $operation_type,
        $operation_id,
        $operation_detail_id,
        $operation_ref,
        $note
    )
    {
        DB::beginTransaction();
    
        try {
            $oldIdentifiers = ProductUniqueNumberOperation::where('operation_type', $operation_type)
                ->where('product_id', $product_id)
                ->where('operation_id', $operation_id)
                ->where('operation_details_id', $operation_detail_id)
                ->get(['custom_unique_number1', 'custom_unique_number2', 'custom_unique_number3'])
                ->toArray();
    
            $newIdentifiers = collect($identifiers)
                ->map(function ($item) {
                    return [
                        'custom_unique_number1' => $item['custom_unique_number1'] ?? null,
                        'custom_unique_number2' => $item['custom_unique_number2'] ?? null,
                        'custom_unique_number3' => $item['custom_unique_number3'] ?? null,
                    ];
                })
                ->toArray();
            // dd($oldIdentifiers,$newIdentifiers,$operation_type,$product_id,$is_exist );

    
            $identifiersToDelete = array_udiff($oldIdentifiers, $newIdentifiers, function ($a, $b) {
                return strcmp(json_encode($a), json_encode($b));
            });
    
            $identifiersToInsert = array_udiff($newIdentifiers, $oldIdentifiers, function ($a, $b) {
                return strcmp(json_encode($a), json_encode($b));
            });

            // dd($identifiersToDelete,$identifiersToInsert);

    
            // Delete the old identifiers
            foreach($identifiersToDelete as $identifier){
         
                $record = ProductUniqueNumberOperation::where('operation_type', $operation_type)
                ->where('product_id', $product_id)
                ->where('operation_id', $operation_id)
                ->where('operation_details_id', $operation_detail_id)
                ->where('custom_unique_number1', $identifier['custom_unique_number1'])
                ->where('custom_unique_number2', $identifier['custom_unique_number2'])
                ->where('custom_unique_number3', $identifier['custom_unique_number3'])
                ->first();

                $record->delete();
            
            }

            
            // Insert the new identifiers operation
            foreach ($identifiersToInsert as $identifier) {
                ProductUniqueNumberOperation::create([
                    'product_unique_number_id' => 1, // This should be dynamically set
                    'custom_unique_number1' => $identifier['custom_unique_number1'],
                    'custom_unique_number2' => $identifier['custom_unique_number2'],
                    'custom_unique_number3' => $identifier['custom_unique_number3'],
                    'product_id' => $product_id,
                    'warehouse_id' => $warehouse_id,
                    'product_variant_id' => $product_variant_id,
                    'is_exist' => $is_exist,
                    'operation_type' => $operation_type,
                    'operation_id' => $operation_id,
                    'operation_details_id' => $operation_detail_id,
                    'operation_ref' => $operation_ref,
                    'note' => $note,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
    
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
      

    public static function uniqueIdentifierUpdate($operation_id, $operation_type, $is_exist = false, $isAdjustment = false)
    {
        $identifiers = ProductUniqueNumberOperation::where('operation_type', $operation_type)
            ->where('operation_id', $operation_id)
            ->pluck('product_unique_number_id');

        if ($operation_type === 'purchase' || $isAdjustment) {
            ProductUniqueNumber::whereIn('id', $identifiers)->delete();
        } else {
            ProductUniqueNumber::whereIn('id', $identifiers)->update(['is_exist' => $is_exist]);
        }

        ProductUniqueNumberOperation::where('operation_type', $operation_type)
            ->where('operation_id', $operation_id)
            ->delete();
    }

    /**
     * Mark identifiers as destroyed and log the operation.
     */
    public static function destroyIdentifiers($operation_id, $operation_type, $is_exist)
    {
        $identifiers = ProductUniqueNumberOperation::where('operation_type', $operation_type)
            ->where('operation_id', $operation_id)
            ->get();


        foreach ($identifiers as $identifier) {
            ProductUniqueNumber::where('id', $identifier->product_unique_number_id)
                ->update(['is_exist' => $is_exist]);
            $identifier->delete();
        }
    }

    /**
     * Insert a record into the operations table.
     */
    private static function insertOperation(
        $uniqueNumberId,
        $operation_type,
        $operation_id,
        $operation_detail_id,
        $operation_ref,
        $note = null
    ) {
        DB::table('product_unique_number_operations')->insert([
            'product_unique_number_id' => $uniqueNumberId,
            'operation_type' => $operation_type,
            'operation_id' => $operation_id,
            'operation_details_id' => $operation_detail_id,
            'operation_ref' => $operation_ref,
            'note' => $note,
            'created_at' => Carbon::now(),
        ]);
    }


    public static function getIdentifiers($identifiers, $notIncludedIdentifiers = []){

       
       $data['returnIdentifiers'] = ProductUniqueNumber::whereIn('id', $identifiers)->whereNotIn('id', $notIncludedIdentifiers)
           ->select('custom_unique_number1', 'custom_unique_number2', 'custom_unique_number3', 'id', 'product_id')
           ->get()
           ->map(function ($item) {
               return collect($item->toArray())->map(function ($value, $key) {
                   return ['key' => $key, 'value' => $value];
               })->values()->toArray();
           })
           ->toArray();

           return $data['returnIdentifiers'];
    }


    public static function fetchUniqueIdentifiers($operation_type,$operation_detail_id)
    {
        $identifiers = ProductUniqueNumberOperation::where('operation_type', $operation_type)
            ->where('operation_details_id', $operation_detail_id)
            ->select('custom_unique_number1', 'custom_unique_number2', 'custom_unique_number3')
            ->get();

        return $identifiers;
    }

    public static function uniqueNumberNames()
    {
        $settings = Setting::first();
        $unique_product_identifiers = collect([
            'custom_unique_number1' => $settings->custom_unique_number1,
            'custom_unique_number2' => $settings->custom_unique_number2,
            'custom_unique_number3' => $settings->custom_unique_number3,
        ])->filter(function ($value) {
                return !is_null($value) && $value !== '';
        })->toArray();

        return $unique_product_identifiers;
    }
}
