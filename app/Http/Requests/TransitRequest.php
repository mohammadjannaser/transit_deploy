<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class TransitRequest extends FormRequest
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
            'start_date'     => ['required', 'date'],
            'arrival_date' => ['nullable', 'date'],
            'estimated_arrival_date' => ['nullable', 'date'],
            'importer' => ['nullable'],
            'exporter' => ['nullable'],
            'serial_number' => ['required'],
            'track_number' => ['required'],
            'invoice_number' => ['nullable'],
            'quantity'      => ['nullable'],
            'status'        => ['required', 'in:pending,received'],
            'description'   => ['nullable', 'string'],
        ];
    }
}
