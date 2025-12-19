<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseReturnShasi extends Model
{
    use HasFactory;
    protected $fillable = [
        'purchase_return_details_id',
        'shasi_id',
        'purchase_return_id',
        'created_at'
    ];
}
