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
        $employeeId = $this->route('employee');

        return [
            'first_name'    => ['required', 'string', 'max:255'],
            'last_name'     => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'unique:employees,email,' . $employeeId],
            'phone'         => ['nullable', 'string', 'max:20'],
            'department'    => ['required', 'string', 'max:100'],
            'position'      => ['required', 'string', 'max:100'],
            'hire_date'     => ['required', 'date'],
            'salary'        => ['nullable', 'numeric', 'min:0'],
            'status'        => ['sometimes', 'in:active,inactive,on_leave'],
            'bio'           => ['nullable', 'string'],
            'location'      => ['nullable', 'string', 'max:255'],
        ];
    }
}