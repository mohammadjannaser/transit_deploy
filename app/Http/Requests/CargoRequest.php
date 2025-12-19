<?php

namespace App\Http\Requests;

use App\Models\Cargo;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CargoRequest extends FormRequest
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
            'send_date'     => ['required', 'date'],
            'supplier_id'   => ['required', 'exists:people,id'],
            'cargo_id'      => ['nullable', 'exists:people,id'], // rename to consignee_id if changed
            'builti_number' => ['nullable'],
            'quantity'      => ['required', 'numeric', 'min:0'],
            'unit_id'       => ['required', 'exists:units,id'],
            'status'        => ['required', 'in:pending,received'],
            'received_date' => ['nullable', 'date'],
            'description'   => ['nullable', 'string'],
        ];
    }
}
