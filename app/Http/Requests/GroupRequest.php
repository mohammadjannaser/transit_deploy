<?php

namespace App\Http\Requests;

use App\Models\Group;
use App\Models\District;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class GroupRequest extends FormRequest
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
            'name'              => [
                'required',
                'string',
                'max:190',
                Rule::unique((new Group())->getTable(), "name")->ignore($this->route('group'))
            ],

        ];
    }
}
