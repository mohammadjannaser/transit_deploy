<?php

namespace App\Traits\Filters;
use Illuminate\Database\Eloquent\Builder;

trait FilterStakeholder
{
    public function applyFilters(Builder $query, $request)
    {
        $query->when($request->input('search'), function ($query, $search) {
            $query->search($search);
        });
        $query->when($request->input('type'), function ($query, $type) {
            $query->where('type', $type);
        });
        $query->when($request->input('group_id'), function ($query, $group_id) {
            $query->where('group_id', $group_id);
        });
        $query->when($request->input('name'), function ($query, $name) {
            $query->where('name', $name);
        });
        $query->when($request->input('phone'), function ($query, $phone) {
            $query->where('phone', $phone);
        });
        $query->when($request->input('email'), function ($query, $email) {
            $query->where('email', $email);
        });

        $query->when($request->input('accountType'), function ($query, $accountType) {
            $query->whereHas('peopleAccounts', function ($query) use ($accountType) {
                if ($accountType === 'receivable') {
                    $query->where('amount', '>', 0);
                } elseif ($accountType === 'payable') {
                    $query->where('amount', '<', 0);
                }
            });
        });
        


        
        return $query;
    }
   
}