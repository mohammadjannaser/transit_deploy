<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'name',
        'mobile',
        'country',
        'city',
        'email',
        'zip',
        'logo',
        'footer',
        'is_branch',
    ];
    protected $casts = [
        'is_branch' => 'integer',
    ];

    public function assignedUsers()
    {
        return $this->belongsToMany('App\Models\User');
    }
    public function scopeSearch($query, $request)
    {
        $query->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%")
                ->orWhere('mobile', 'LIKE', "%{$search}%")
                ->orWhere('country', 'LIKE', "%{$search}%")
                ->orWhere('city', 'LIKE', "%{$search}%")
                ->orWhere('zip', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%");
        });

        return $query;
    }

}
