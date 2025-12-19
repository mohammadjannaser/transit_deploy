<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseReturnIme extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_return_details_id',
        'imei_id',
        'purchase_return_id',
        'created_at'
    ];
}
