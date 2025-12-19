<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{

    protected $table = 'settings';


    protected $fillable = [
        'currency_id',
        'people_id',
        'email',
        'CompanyName',
        'CompanyPhone',
        'CompanyAdress',
        'logo',
        'footer',
        'developed_by',
        'client_id',
        'warehouse_id',
        'currency_id',
        'default_language',
        'is_invoice_footer',
        'invoice_footer',
        'is_expiryDate_set',
        'expiration_date',
        'is_negative_warehouse',
        'date_format',
        'api_key',
        'session_name',
    ];

    protected $casts = [
        'currency_id' => 'integer',
        'client_id' => 'integer',
        'people_id' => 'integer',
        'is_invoice_footer' => 'integer',
        'warehouse_id' => 'integer',
        'is_negative_warehouse' => 'integer',
    ];

    public function Currency()
    {
        return $this->belongsTo('App\Models\Currency');
    }

}
