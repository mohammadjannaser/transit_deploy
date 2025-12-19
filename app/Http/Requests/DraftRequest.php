<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DraftRequest extends FormRequest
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
        $data = $this->input('data');
        $this->merge([
            'data' => is_array($data) ? json_encode($data) : $data,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'data' => 'required',
            'currency_id' => 'required',
            'customer_id' => 'required',
            'date' => 'required',
            'grand_total' => 'required',
        ];
    }
}
