<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BaseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        
    }

    public function isUpdate()
    {
        return $this->isMethod('patch') || $this->route()->getActionMethod() === 'update';
    }

    public function isRequired($value = true)
    {
        if($value){
            return ($this->isMethod('patch') || $this->route()->getActionMethod() === 'update') ? 'sometimes' : 'required';
        }
        else return 'sometimes';
        
    }
}
