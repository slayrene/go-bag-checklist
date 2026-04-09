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
            'user_id'           => 'required|exists:users,id',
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
}



