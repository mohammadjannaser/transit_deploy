<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BillableExpense extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function moneyAccount()
    {
        return $this->belongsTo(MoneyAccount::class);
    }
    public function expenseCategory()
    {
        return $this->belongsTo(ExpenseCategory::class);
    }
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
    
    public function expenseSupplier()
    {
        return $this->belongsTo(People::class,'supplier_id');
    }
    public function details()
    {
        return $this->hasMany('App\Models\BillableExpenseDetail');
    }
    public function scopeSearch($query, $search)
    {
        if (!$search) {
            return $query;
        }
        $query->where('Ref', 'like', '%' . $search . '%')
            ->orWhere('date', 'like', '%' . $search . '%')
           
            ->orWhereHas('expenseSupplier', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->orWhereHas('expenseCategory', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->orWhereHas('warehouse', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            });
    }


    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->Ref = 'BE_' . (self::max('id') + 1111);
        });
    }

}
