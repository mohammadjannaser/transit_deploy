<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExpenseRequest extends FormRequest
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
            'expense_category_id' => data_get($this, 'expense.category_id'), 
            'warehouse_id' => data_get($this, 'expense.warehouse_id'),      
            'amount' => data_get($this, 'expense.amount'),
            'date' => data_get($this, 'expense.date'),
            'details' => data_get($this, 'expense.details'),
            'money_account_id' => data_get($this, 'expense.money_account_id'),   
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
            'currency_id' => 'nullable',
            'expense_category_id' => 'required',
            'warehouse_id' => 'required',
            'amount' => 'required',
            'date' => 'required',
            'details' => 'nullable',
            'user_id' => 'nullable',
            'money_account_id' => 'required',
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
