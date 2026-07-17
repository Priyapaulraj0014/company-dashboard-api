<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status'      => ['sometimes', 'in:planning,active,on_hold,completed,cancelled'],
            'priority'    => ['sometimes', 'in:low,medium,high,critical'],
            'start_date'  => ['nullable', 'date'],
            'due_date'    => ['nullable', 'date'],
            'progress'    => ['sometimes', 'integer', 'min:0', 'max:100'],
            'color'       => ['sometimes', 'string', 'max:7'],
        ];
    }
}