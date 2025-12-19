<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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

        
            // 'code' => $this->isUpdateRequest() ? 'required' : 'required|unique:products,code,NULL,id,deleted_at,NULL',
            // 'name' => $this->isUpdateRequest() ? 'required' : 'required|unique:products,name,NULL,id,deleted_at,NULL',
            
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $commonRules = [
            'name' => 'required|unique:products,name,' . $this->product . ',id,deleted_at,NULL',
            'code' => 'required|unique:products,code,' . $this->product . ',id,deleted_at,NULL',
            'Type_barcode' => 'required',
            'type_product' => 'required',
            'generic_name' => 'nullable|string',
            'location' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'note' => 'nullable|string',
            'cost' => 'nullable|numeric|min:0',
            'currency_id' => 'required|exists:currencies,id',
            'price_currency_id' => 'required|exists:currencies,id',
            'expiry_date' => 'nullable|date',
            'manufacture_date' => 'nullable|date',
            'batch_no' => 'nullable|string',
            'unit_id' => 'required|exists:units,id',
            'unit_sale_id' => 'required|exists:units,id',
            'unit_purchase_id' => 'required|exists:units,id',
            'stock_alert' => 'nullable|numeric|min:0',
            'expire_alert' => 'nullable|numeric|min:0',
            'is_variant' => 'nullable',
            'is_unique_product_identifier_set' => 'nullable',
            'is_expire_date' => 'nullable',
            'is_manufacture_date' => 'nullable',
            'is_batch_no_set' => 'nullable',
            'not_selling' => 'nullable',
            'images' => 'nullable',
            'images.*.path' => 'nullable|string',
            'variants' => 'nullable',
            'variants.*.code' => 'required_with:variants|string',
            'variants.*.text' => 'required_with:variants|string',
            'variants.*.price' => 'required_with:variants|numeric|min:0',
            'variants.*.cost' => 'required_with:variants|numeric|min:0',
            'variants.*.currency_id' => 'required_with:variants|exists:currencies,id',
            'variants.*.price_currency_id' => 'required_with:variants|exists:currencies,id',
            'comboProducts' => 'nullable',
            'comboProducts.*.product_id' => 'required_with:comboProducts|exists:products,id',
            'comboProducts.*.combo_product_id' => 'required_with:comboProducts|exists:products,id',
            'comboProducts.*.quantity' => 'required_with:comboProducts|numeric|min:0',
            'comboProducts.*.cost_percentage' => 'required_with:comboProducts|numeric|min:0',
            'comboProducts.*.price_percentage' => 'required_with:comboProducts|numeric|min:0',

        ];

        if ($this->isUpdateRequest()) {
            $commonRules = array_map(function ($rule) {
                return str_replace('required', 'sometimes', $rule);
            }, $commonRules);
        }

        return $commonRules;
    }

    /**
     * Custom error messages for validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'code.required' => 'The code field is required.',
            'code.unique' => 'The code has already been taken.',
            'name.required' => 'The name field is required.',
            'name.unique' => 'The name has already been taken.',
            'Type_barcode.required' => 'The barcode type field is required.',
            'type_product.required' => 'The product type field is required.',
            'category_id.required' => 'The category field is required.',
            'category_id.exists' => 'The selected category is invalid.',
            'currency_id.required' => 'The currency field is required.',
            'currency_id.exists' => 'The selected currency is invalid.',
            'unit_id.required' => 'The unit field is required.',
            'unit_id.exists' => 'The selected unit is invalid.',
            'price.numeric' => 'The price must be a number.',
            'cost.numeric' => 'The cost must be a number.',
            'expiry_date.date' => 'The expiry date must be a valid date.',
            'manufacture_date.date' => 'The manufacture date must be a valid date.',
            'variants.*.code.required_with' => 'The variant code is required when variants are provided.',
            'variants.*.text.required_with' => 'The variant name is required when variants are provided.',
            'variants.*.price.required_with' => 'The variant price is required when variants are provided.',
            'variants.*.cost.required_with' => 'The variant cost is required when variants are provided.',
            'variants.*.currency_id.required_with' => 'The variant currency is required when variants are provided.',
            'variants.*.price_currency_id.required_with' => 'The variant price currency is required when variants are provided.',
        ];
    }

    /**
     * Check if the request is an update request.
     *
     * @return bool
     */
    private function isUpdateRequest()
    {
        return $this->getMethod() === 'PUT';
    }
}