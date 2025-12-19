<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreShippmentCostRequest extends FormRequest
{
    public function prepareForValidation(){
        $this->merge([
            'purchase_id'=>$this->input('purchase'),
            'money_account_id'=>$this->input('moneyAccount'),
            'warehouse_id'=>$this->input('warehouse'),
            
        ]);
    }
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'purchase_id'=>'required',
            'warehouse_id'=>'required',
            'money_account_id'=>'required',
            'amount'=>'required',
            'date'=>'required',
            'description'=>'nullable'
        ];
    }
}
