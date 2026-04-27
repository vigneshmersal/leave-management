<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee')?->id;

        return [
            'name'       => ['required', 'string', 'max:100'],
            'email'      => ['required', 'email', 'max:150', 'unique:employees,email,' . $employeeId],
            'phone'      => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'department' => ['required', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'       => 'Employee name is required.',
            'email.required'      => 'Email address is required.',
            'email.unique'        => 'This email is already registered.',
            'phone.required'      => 'Phone number is required.',
            'phone.regex'         => 'Enter a valid phone number.',
            'department.required' => 'Department is required.',
        ];
    }
}
