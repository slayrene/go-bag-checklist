<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;


class GobagRequest extends FormRequest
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
            'semester_id'       => 'required|exists:semesters,id',
            'status'            => 'nullable|in:draft,submitted,validated',

            // Array fields
            'item_id'           => 'required|array|min:1',
            'item_id.*'         => 'required|exists:items,id',

            // 'quantity'          => 'required|array|min:1',
            // 'quantity.*'        => 'required|integer|min:1',

            'initial'           => 'required|array|min:1',
            'initial.*'         => 'required|integer|min:0',

            'current'           => 'required|array|min:1',
            'current.*'         => 'required|integer|min:0',

            'remarks'           => 'required|array|min:1',
            'remarks.*'         => 'nullable|string',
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
            'required' => ':attribute is required.',
            'exists'   => 'Selected :attribute is invalid.',
            'array'    => ':attribute must be a valid list.',
            'min'      => ':attribute must have at least :min item(s).',
            'integer'  => ':attribute must be a whole number.',
            'in'       => 'Selected :attribute is invalid.',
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
            'semester_id' => 'Semester',
            'status'      => 'Status',
            'item_id'     => 'Items',
            'item_id.*'   => 'Item',
            'initial'     => 'Initial quantities',
            'initial.*'   => 'Initial quantity',
            'current'     => 'Current quantities',
            'current.*'   => 'Current quantity',
            'remarks'     => 'Remarks',
            'remarks.*'   => 'Remark',
        ];
    }
}
