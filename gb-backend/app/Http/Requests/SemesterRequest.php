<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SemesterRequest extends FormRequest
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
            'name'          => 'required|string|min:2|max:255',
            'year'          => 'required|integer|between:2010,2100',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after_or_equal:start_date',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'             => 'The semester name is required.',
            'name.min'                  => 'The semester name must be at least 2 characters long.',
            'name.max'                  => 'The semester name must not exceed 255 characters.',
            'year.required'             => 'The year is required.',
            'year.integer'              => 'The year must be a whole number.',
            'year.between'              => 'The year must be between 2010 and 2100.',
            'start_date.required'       => 'The start date is required.',
            'start_date.date'           => 'The start date must be a valid date.',
            'end_date.required'         => 'The end date is required.',
            'end_date.date'             => 'The end date must be a valid date.',
            'end_date.after_or_equal'   => 'The end date must be on or after the start date.',
        ];
    }
}
