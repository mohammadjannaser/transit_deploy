<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaleReturnRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
    public function prepareForValidation()
    {
        $this->merge([
            'currency_id' => $this->SalesCurrency['id'],
            'custom_bill_number' => $this->customeBillNumber,
        ]);
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $commonRules = [
            'date' => 'required',
            'people_id' => 'required',
            'sale_id' => 'required',
            'user_id' => 'nullable',
            'GrandTotal' => 'required',
            'warehouse_id' => 'required',
            'currency_id' => 'required',
            'tax_rate' => 'nullable',
            'TaxNet' => 'nullable',
            'custom_bill_number' => 'nullable',
            'discount' => 'nullable',
            'discount_symbol' => 'nullable',
            'shipping' => 'nullable',
            'statut' => 'nullable',
            'notes' => 'nullable',
            'exchangeMoneyAccount_id' => 'nullable',
            'exchangeAmount' => 'nullable',
            'payment' => 'nullable',
            'account' => 'nullable',
        ];

        if ($this->isUpdateRequest()) {
            $commonRules = array_map(function ($rule) {
                return str_replace('required', 'sometimes', $rule);
            }, $commonRules);
        }

        return $commonRules;
    }


    private function isUpdateRequest()
    {

        return $this->getMethod() === 'PUT';
    }

}
