<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
        $userId = $this->route('id');

        return [
            'name'          => 'required|string|max:255',
            'email'         => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'password'      => $userId ? 'nullable|string|min:8' : 'required|string|min:8',
            'position_id'   => 'nullable|exists:positions,id',
            'division_id'   => 'nullable|exists:divisions,id',
            'roles'         => 'nullable|array',
            'roles.*'       => 'string|exists:roles,name',
        ];
    }
}
