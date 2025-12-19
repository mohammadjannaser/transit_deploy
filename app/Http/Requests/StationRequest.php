<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StationRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            
            'name'              => ['required'],
            'transport_mode'    => ['required', 'in:road,sea,air'],
            'estimated_days'     => ['required', 'numeric'],
            'location'          => ['required', 'in:start_point,on_the_way,end_point'],
            'order'             => ['required', 'numeric'],
        ];
    }
}
