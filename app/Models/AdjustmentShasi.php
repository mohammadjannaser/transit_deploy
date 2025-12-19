<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdjustmentShasi extends Model
{
    use HasFactory;
    protected $fillable = [

        'shasi_id',
        'adjustment_detail_id',
        'adjustment_id',
        'type',
        'created_at',
    ];
}
