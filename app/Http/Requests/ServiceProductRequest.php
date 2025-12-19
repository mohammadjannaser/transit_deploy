<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceProductRequest extends FormRequest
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
        $commonRules= [
            "currency_id" => 'required',
            "name" => 'required',
            "price" => 'required',
            
        ];
        if($this->isUpdateRequest()){
            $commonRules = array_map(function ($rule) {
                return str_replace('required', 'sometimes', $rule);
            }, $commonRules);
        }

        return $commonRules;
    }


    private function isUpdateRequest(){

        return $this->getMethod() === 'PUT';
    }
}
    