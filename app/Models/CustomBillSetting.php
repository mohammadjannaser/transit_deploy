<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomBillSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'show_qty',
        'show_unit',
        'show_price',
        'show_sub_total',
        'show_net_total',
        'show_shiping',
        'show_discount',
        'show_bill_total',
        'show_bill_paid',
        'show_current_remains',
        'show_previous_remains',
        'show_total_remains',
        'show_phone',
        'show_address',
        'show_email',
        'note_customer',
        'show_customer',
        'show_expiry_date',
        'show_manufacture_date',
        'show_generic_name',
        'show_batch_no',
        'show_barcode',
        'show_category',
        'show_brand',
        'show_note',
        'show_created_by',
        'warehouse_id',
        'show_detail_discount',
        'show_customer_phone',
        'show_miladi_date',
        'show_hijri_date',
    ];

    protected $casts = [
        'warehouse_id'=> 'integer',
        'show_qty'=> 'integer',
        'show_unit'=> 'integer',
        'show_price'=> 'integer',
        'show_sub_total'=> 'integer',
        'show_net_total'=> 'integer',
        'show_shiping'=> 'integer',
        'show_discount'=> 'integer',
        'show_bill_total'=> 'integer',
        'show_bill_paid'=> 'integer',
        'show_current_remains'=> 'integer',
        'show_customer_phone'=> 'integer',
        'show_manufacture_date'=> 'integer',
        'show_previous_remains'=> 'integer',
        'show_total_remains'=> 'integer',
        'show_detail_discount'=> 'integer',
        'show_phone'=> 'integer',
        'show_address'=> 'integer',
        'show_email'=> 'integer',
        'note_customer'=> 'string',
        'show_customer'=> 'integer',
        'show_expiry_date'=> 'integer',
        'show_batch_no'=> 'integer',
        'show_barcode'=> 'integer',
        'show_category'=> 'integer',
        'show_brand'=> 'integer',
        'show_note' => 'integer',
        'show_generic_name' => 'integer',
        'show_created_by' => 'integer',
        'show_miladi_date' => 'integer',
        'show_hijri_date' => 'integer',
    ];
}
