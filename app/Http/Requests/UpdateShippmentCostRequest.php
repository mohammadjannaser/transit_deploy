<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShippmentCostRequest extends FormRequest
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
            'purchase_id'=>'sometimes',
            'money_account_id'=>'sometimes',
            'warehouse_id'=>'sometimes',
            'amount'=>'sometimes',
            'date'=>'sometimes',
            'description'=>'nullable'
        ];
    }
}
