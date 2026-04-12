<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;


class ValidateChecklistRequest extends FormRequest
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
            'is_checked'        => 'required|array',
            'is_checked.*'      => 'required|boolean',
            'div_rep_remarks'   => 'array',
            'div_rep_remarks.*' => 'nullable|string|min:2|max:100',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'min'      => ':attribute must have at least :min character.',
            'max'      => ':attribute must not exceed :max characters.',
            'array'    => ':attribute must be a valid list.',
            'required' => ':attribute is required.',
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'is_checked'      => 'Checked or X marked',
            'div_rep_remarks' => 'Divison Rep. Remarks',
        ];
    }
}
