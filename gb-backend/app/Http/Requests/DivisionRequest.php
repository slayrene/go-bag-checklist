<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DivisionRequest extends FormRequest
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
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('divisions', 'code')->ignore($this->route('id')),
            ],
            'name'      => 'required|string|max:255',
            'user_id'   => 'nullable|integer|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required'  => 'The division code is required.',
            'code.max'       => 'The division code must not exceed 255 characters.',
            'code.unique'    => 'This division code already exists.',
            'name.required'  => 'The division name is required.',
            'name.max'       => 'The division name must not exceed 255 characters.',
            'user_id.exists' => 'The selected division representative is invalid.',
        ];
    }
}
