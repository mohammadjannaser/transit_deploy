<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BillableExpenseRequest extends FormRequest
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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $commonRules = [
            'people_id' => 'nullable',
            'supplier_id' => 'required',
            'expense_category_id' => 'required',
            'warehouse_id' => 'required',
            'currency_id' => 'required',
            'grand_total' => 'required',
            'date' => 'required',
            'status' => 'required',
            'payment_status' => 'nullable',
            'paid_amount' => 'nullable',
            'details' => 'array|required',
            'description' => 'nullable',
            'people_account' => 'nullable',
            'supplier_account' => 'nullable',
            'account' => 'nullable',
            'supplier_amount' => 'nullable',
            'people_amount' => 'nullable',
            'payment' => 'nullable',
            'exchangeAmount' => 'nullable',
            'exchangeMoneyAccount_id' => 'nullable',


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
