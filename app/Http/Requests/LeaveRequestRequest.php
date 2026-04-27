<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LeaveRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'from_date'   => ['required', 'date', 'after_or_equal:today'],
            'to_date'     => ['required', 'date', 'after_or_equal:from_date'],
            'reason'      => ['required', 'string', 'min:10', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'employee_id.required'  => 'Please select an employee.',
            'employee_id.exists'    => 'Selected employee does not exist.',
            'from_date.required'    => 'Start date is required.',
            'from_date.after_or_equal' => 'Start date cannot be in the past.',
            'to_date.required'      => 'End date is required.',
            'to_date.after_or_equal' => 'End date must be on or after start date.',
            'reason.required'       => 'Reason for leave is required.',
            'reason.min'            => 'Reason must be at least 10 characters.',
        ];
    }
}
