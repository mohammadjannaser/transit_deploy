<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExpenseProductRequest extends FormRequest
{
       public function authorize()
    {
        return true;
    }

       public function rules()
    {
        $commonRules = [
            'name' => 'required',
            'unit' => 'required',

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

