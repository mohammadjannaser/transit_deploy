<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseShasi extends Model
{
    use HasFactory;
    protected $fillable = ['purchase_detail_id','shasi_id','engine_id','purchase_id','created_at'];

}
