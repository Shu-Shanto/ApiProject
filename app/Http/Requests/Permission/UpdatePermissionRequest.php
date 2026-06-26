<?php

namespace App\Http\Requests\Permission;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePermissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules.
     */
    public function rules(): array
    {
        return [
            'name' => [
                'sometimes',
                'string',
                'min:3',
                'max:100',
                Rule::unique('permissions', 'name')
                    ->ignore($this->route('permission')->id),
            ],

            'guard_name' => [
                'nullable',
                'string',
                Rule::in(['sanctum']),
            ],
        ];
    }

    /**
     * Prepare data before validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('name')) {
            $this->merge([
                'name' => strtolower(trim($this->name)),
            ]);
        }

        if (!$this->filled('guard_name')) {
            $this->merge([
                'guard_name' => 'sanctum',
            ]);
        }
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.unique'   => 'This permission already exists.',
            'name.max'      => 'Permission name may not be greater than 100 characters.',
            'guard_name.in' => 'Invalid guard selected.',
        ];
    }
}