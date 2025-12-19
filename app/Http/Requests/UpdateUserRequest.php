<?php

namespace App\Http\Requests;

use App\Models\Group;
use App\Models\District;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize() : bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules() : array
    {
        return [
            'default_currency' => 'nullable',
            'default_language' => 'nullable',
            'default_customer' => 'nullable',
            'default_warehouse' => 'nullable',
            'timezone' => 'nullable',
            'date_type' => [
                'nullable',
                Rule::in(['hijri_shamsi', 'gregorian'])
            ],
            // For Whatsapp Integration
            'whatsapp_session_name' => 'nullable|string|max:255',
            'whatsapp_api_key' => 'nullable|string|max:255',
        ];
    }
}
