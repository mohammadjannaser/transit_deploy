<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductUniqueNumberOperation extends Model
{
    use HasFactory;

    protected $fillable = [
        'custom_unique_number1',
        'custom_unique_number2',
        'custom_unique_number3',
        'product_id',
        'warehouse_id',
        'product_variant_id',
        'is_exist',
        'operation_type',
        'operation_id',
        'operation_details_id',
        'operation_ref',
        'note',
        'product_unique_number_id',
    ];

    public static function booted()
    {
        parent::boot();

        static::created(function ($model) {
            self::insertOrUpdateUniqueIdentifier($model);
        });

        static::deleted(function ($model)
        {
            self::deleteUniqueIdentifier($model);
        });


    }

    public function productUniqueNumber()
    {
        return $this->belongsTo(ProductUniqueNumber::class);
    }

    public function insertOrUpdateUniqueIdentifier($productUniqueNumberOperation)
    {
        $existingIdentifier = DB::table('product_unique_numbers');
        $existingIdentifier = self::commonQuery($existingIdentifier,$productUniqueNumberOperation)->first();

        if ($existingIdentifier) {
            DB::table('product_unique_numbers')
                ->where('id', $existingIdentifier->id)
                ->update([
                    'is_exist' => $productUniqueNumberOperation['is_exist'] ? 1 : 0,
                    'product_id' => $productUniqueNumberOperation['product_id'],
                    'warehouse_id' => $productUniqueNumberOperation['warehouse_id'],
                    'product_variant_id' => $productUniqueNumberOperation['product_variant_id'],
                ]);

            $uniqueIdentifierId = $existingIdentifier->id; 
        } else {
            $uniqueIdentifierId = DB::table('product_unique_numbers')->insertGetId([
                'custom_unique_number1' => $productUniqueNumberOperation['custom_unique_number1'] ?? null,
                'custom_unique_number2' => $productUniqueNumberOperation['custom_unique_number2'] ?? null,
                'custom_unique_number3' => $productUniqueNumberOperation['custom_unique_number3'] ?? null,
                'product_id' => $productUniqueNumberOperation['product_id'],
                'warehouse_id' => $productUniqueNumberOperation['warehouse_id'],
                'product_variant_id' => $productUniqueNumberOperation['product_variant_id'],
                'is_exist' => $productUniqueNumberOperation['is_exist'],
            ]);
        }
    }

    
    
    public function deleteUniqueIdentifier($productUniqueNumberOperation)
    {

        $lastOperation = DB::table('product_unique_number_operations');
        $lastOperation = self::commonQuery($lastOperation,$productUniqueNumberOperation)->orderBy('id', 'desc')->first();

        $identifier =  DB::table('product_unique_numbers');
        $identifier = self::commonQuery($identifier,$productUniqueNumberOperation);
        
        if ($lastOperation) {

            $identifier->update([
                'warehouse_id' => $lastOperation->warehouse_id,
                'is_exist' => $lastOperation->is_exist,
                'product_id' => $lastOperation->product_id,
                'product_variant_id' => $lastOperation->product_variant_id,
            ]);
            
        }
        else $identifier->delete();
        
    }

    public function commonQuery($query,$model)
    {
        return $query
        ->where('custom_unique_number1', $model['custom_unique_number1'] ?? null)
        ->where('custom_unique_number2', $model['custom_unique_number2'] ?? null)
        ->where('custom_unique_number3', $model['custom_unique_number3'] ?? null);
    }


}
