<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillData extends Model
{
    // use HasFactory;
    protected $fillable=['sale_id','date','hijri_date','people_id','product_model','product_color','customer_father_name','customer_national_id'];

    public function sale(){
        return $this->belongsTo(Sale::class);
    }
    public function people(){
        return $this->belongsTo(People::class);
    }
}
