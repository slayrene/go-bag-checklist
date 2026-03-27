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
            'name'  => [ 'required', 'string', 'max:255',
                        Rule::unique('items', 'name')->ignore($this->route('id')),
            ],
            'prescribe_quantity'    => 'required|integer|min:0',
            'category_id'           => 'required|exists:categories,id',
        ];
    }
}
