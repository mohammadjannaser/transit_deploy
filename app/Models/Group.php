<?php

namespace App\Models;

use App\Models\People;
use App\Models\BaseModel;
use Laravel\Passport\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Group extends BaseModel
{
    use HasFactory, SoftDeletes, HasApiTokens;

    protected $table = 'groups';
    protected $primaryKey = 'id';

    public const COLUMN_ID = 'id';
    public const COLUMN_NAME = 'name';

    protected $fillable = [
        self::COLUMN_NAME,
    ];

    protected $casts = [
        self::COLUMN_NAME => 'string',
    ];
        
    public function scopeSearch($query, $request)
    {
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%");
        }
        return $query;
    }

    public function scopeFilter($query, $request)
    {
        $query->when($request->input('search'), function ($query, $search) {
            $query->search($search);
        });

        return $query;
    }
}