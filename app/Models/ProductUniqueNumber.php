<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductUniqueNumber extends Model
{
    use HasFactory;


    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    public function scopeFilter($query, $request)
    {
        // return $query;
        return $query->when($request->input('search'), function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->whereNotNull('custom_unique_number1')
                    ->where('custom_unique_number1', 'like', '%' . $search . '%')
                    ->orWhereNotNull('custom_unique_number2')
                    ->where('custom_unique_number2', 'like', '%' . $search . '%')
                    ->orWhereNotNull('custom_unique_number3')
                    ->where('custom_unique_number3', 'like', '%' . $search . '%')
                    ->orWhereHas('product', function ($subQuery) use ($search) {
                        $subQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        });
        // $search = $request->input('search');
        // if ($search) {
        //     $query->where(function ($q) use ($search) {
        //         $q->where(function ($subQuery) use ($search) {
        //             $subQuery->whereNotNull('custom_unique_number1')
        //                 ->where('custom_unique_number1', 'like', '%' . $search . '%');
        //         })
        //         ->orWhere(function ($subQuery) use ($search) {
        //             $subQuery->whereNotNull('custom_unique_number2')
        //                 ->where('custom_unique_number2', 'like', '%' . $search . '%');
        //         })
        //         ->orWhere(function ($subQuery) use ($search) {
        //             $subQuery->whereNotNull('custom_unique_number3')
        //                 ->where('custom_unique_number3', 'like', '%' . $search . '%');
        //         })
        //         ->orWhereHas('product', function ($subQuery) use ($search) {
        //             $subQuery->where('name', 'like', '%' . $search . '%');
        //         });
        //     });
        // }
    }
}
