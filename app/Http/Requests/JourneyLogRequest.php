<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class JourneyLogRequest extends FormRequest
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
            'date_time'     => ['required', 'date'],
            'station_id' => ['required','numeric'],
            'transit_id' => ['required','numeric'],
            'status'        => ['required', 'in:pending,arrived,departured,delayed,cancelled,completed'],
            'description'   => ['nullable', 'string'],
        ];
    }
}
