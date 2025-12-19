<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomNotificationRequest extends FormRequest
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
            'record_id' => 'required',
            'title' => 'required',
            'due_date' => 'required',
            'ref' => 'nullable',
            'description' => 'nullable',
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
