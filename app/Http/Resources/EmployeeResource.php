<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'employee_code' => $this->employee_code,
            'first_name'    => $this->first_name,
            'last_name'     => $this->last_name,
            'full_name'     => $this->full_name,
            'initials'      => $this->initials,
            'email'         => $this->email,
            'phone'         => $this->phone,
            'department'    => $this->department,
            'position'      => $this->position,
            'hire_date'     => $this->hire_date?->format('Y-m-d'),
            'salary'        => $this->salary,
            'avatar'        => $this->avatar,
            'status'        => $this->status,
            'bio'           => $this->bio,
            'location'      => $this->location,
            'created_at'    => $this->created_at?->format('Y-m-d'),
        ];
    }
}