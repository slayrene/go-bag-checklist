<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'            => ['required', 'string', 'min:2', Rule::unique('roles', 'name')->ignore($this->route('id'))],
            'permission_id'   => ['required', 'array'],
            'permission_id.*' => ['integer', 'exists:permissions,id']
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'         => 'The role name is required.',
            'name.min'              => 'The role name must be at least 2 characters.',
            'name.unique'           => 'This role name already exists.',
            'permission_id.required' => 'At least one permission is required.',
            'permission_id.array'    => 'Permissions must be a valid list.',
            'permission_id.*.exists' => 'One or more selected permissions are invalid.',
        ];
    }
}
