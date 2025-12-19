<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PeopleRequest extends FormRequest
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
            'name' => 'required',
            'type' => 'required',
            'group_id' => 'nullable',
            'email' => 'nullable',
            'phone' => 'nullable',
            'address' => 'nullable',
            'image' => 'nullable',
            'company_name' => 'nullable',
            'city' => 'nullable',
            'country' => 'nullable',
            'kata_number' => 'nullable',
            'tazkiraNo' => 'nullable',
            'previous_address' => 'nullable',
            'currency_id'=>'nullable',
            'salary'=>'nullable',
            'personal_document'=>'nullable',
            'tazkira_document'=>'nullable',
            'other_document'=>'nullable',
            'account_name'=>'nullable',
            'amount'=>'nullable',
            'debit_or_credit'=>'nullable',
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
