<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'  => [ 'required', 'string', 'max:255', 'min:2',
                        Rule::unique('items', 'name')->ignore($this->route('id')),
            ],
            'prescribe_quantity'    => 'required|integer|min:0',
            'category_id'           => 'required|exists:categories,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'               => 'The item name is required.',
            'name.min'                    => 'The item name must be at least 2 characters long.',
            'name.max'                    => 'The item name must not exceed 255 characters.',
            'name.unique'                 => 'This item name already exists.',
            'prescribe_quantity.required' => 'The prescribe quantity is required.',
            'prescribe_quantity.integer'  => 'The prescribe quantity must be a whole number.',
            'prescribe_quantity.min'      => 'The prescribe quantity must be at least 0.',
            'category_id.required'        => 'The category is required.',
            'category_id.exists'          => 'The selected category is invalid.',
        ];
    }
}
