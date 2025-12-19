<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'name', 'ShortName', 'base_unit', 'operator', 'operator_value', 'is_active',
    ];

    protected $casts = [
        'base_unit' => 'integer',
        'operator_value' => 'float',
        'is_active' => 'integer',

    ];
    public function scopeSearch($query, $request)
    {
        $query->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;
            $query->where('Ref', 'LIKE', "%{$search}%")
                ->orWhere('statut', 'LIKE', "%{$search}%"); 
        });

        return $query;
    }

}
