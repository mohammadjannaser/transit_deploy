<?php

namespace App\Traits\Filters;
use Illuminate\Database\Eloquent\Builder;

trait FilterBillableExpense
{
    public function applyFilters(Builder $query, $request)
    {
        $query->when($request->input('search'), function ($query, $search) {
            $query->search($search);
        });
        $query->when($request->input('status'), function ($query, $status) {
            $query->where('status', $status);
        });
        $query->when($request->input('Ref'), function ($query, $Ref) {
            $query->where('Ref', $Ref);
        });
        $query->when($request->input('supplier_id'), function ($query, $supplier) {
            $query->where('supplier_id', $supplier);
        });
       
        $query->when($request->input('expense_category_id'), function ($query, $expenseCategory) {
            $query->where('expense_category_id', $expenseCategory);
        });
        $query->when($request->input('date'), function ($query, $date) {
            $query->whereDate('date', $date);
        });
        return $query;
    }
   
}