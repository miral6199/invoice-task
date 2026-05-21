<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $itemId = $this->route('item')?->id;

        return [
            'name'        => [
                'required',
                'string',
                'max:255',
                Rule::unique('items', 'name')->ignore($itemId),
            ],
            'rate'        => ['nullable', 'numeric', 'min:0'],
            'gst_rate_id' => ['nullable', 'exists:gst_rates,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Item name is required.',
            'name.unique'   => 'This item name already exists.',
            'rate.numeric'  => 'Rate must be a number.',
            'gst_rate_id.exists' => 'Selected GST rate is invalid.',
        ];
    }
}
