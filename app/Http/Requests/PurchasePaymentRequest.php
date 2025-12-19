<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchasePaymentRequest extends FormRequest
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
        return [
            'purchase_id' => 'sometimes',
            'sale_id' => 'sometimes',
            'people_id' => 'required',
            'amount' => 'required',
            'stakeholderAccount' => 'required',
            'moneyAccount' => 'required',
            'currency_id' => 'required',
            'Ref' => 'required',
            'debit_or_credit' => 'required',
            'date' => 'required',
            'note' => 'nullable',
            'record_id' => 'nullable',
        ];

    }


}
