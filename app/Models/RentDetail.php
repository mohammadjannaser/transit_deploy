<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RentDetail extends Model
{
    use HasFactory;
    protected $fillable=['rent_id','product_id','imei_number','batch_no','status','product_variant_id','cost','rent_amount','sub_total','quantity','rent_unit_id','currency_id'];
    public function rent()
    {
        return $this->belongsTo('App\Models\Rent');
    }
    public function product()
    {
        return $this->belongsTo('App\Models\Product');
    }}
