<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseIme extends Model
{
    use HasFactory;

    protected $fillable = ['purchase_detail_id','imei_id','purchase_id','created_at'];
}
// ,'product_id'