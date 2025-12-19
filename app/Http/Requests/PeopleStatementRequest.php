<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PeopleStatementRequest extends FormRequest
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
            'amount' => 'nullable',
            'date' => 'nullable',
            'people_id' => 'nullable',
            'people_account_id' => 'nullable',
            'account_id' => 'nullable',
            'type' => 'nullable',
            'currency_id' => 'nullable',
            'description' => 'nullable',
            'debit_or_credit' => 'nullable',
            'ref' => 'nullable',
            'is_merge' => 'nullable',
            'merge_currency_id' => 'nullable',
            'merge_account_id' => 'nullable',
            'moneyAccount' => 'nullable',
            'stakeholderAccount' => 'nullable',
            'record_id' => 'nullable',
            'image' => 'nullable|mimes:jpeg,jpg,png,gif,pdf|max:4048',
            'invoice_number' => 'nullable',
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