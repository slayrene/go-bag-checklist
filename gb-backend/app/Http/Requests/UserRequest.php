<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\User;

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

    public function messages(): array
    {
        return [
            'name.required'      => 'The user name is required.',
            'name.max'           => 'The user name must not exceed 255 characters.',
            'email.required'     => 'The email is required.',
            'email.email'        => 'The email must be a valid email address.',
            'email.unique'       => 'This email is already in use.',
            'password.required'  => 'The password is required.',
            'password.min'       => 'The password must be at least 8 characters.',
            'position_id.exists' => 'The selected position is invalid.',
            'division_id.required' => 'The division is required.',
            'division_id.exists' => 'The selected division is invalid.',
            'roles.array'        => 'Roles must be a valid list.',
            'roles.required'     => 'At least one role is required.',
            'roles.min'          => 'At least one role is required.',
            'roles.*.exists'     => 'One or more selected roles are invalid.',
        ];
    }
}
