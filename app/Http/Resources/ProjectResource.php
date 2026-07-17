<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'name'                 => $this->name,
            'description'          => $this->description,
            'status'               => $this->status,
            'priority'             => $this->priority,
            'start_date'           => $this->start_date?->format('Y-m-d'),
            'due_date'             => $this->due_date?->format('Y-m-d'),
            'progress'             => $this->progress,
            'color'                => $this->color,
            'tasks_count'          => $this->tasks_count,
            'completed_tasks_count'=> $this->completed_tasks_count,
            'created_by'           => $this->created_by,
            'created_at'           => $this->created_at?->format('Y-m-d'),
        ];
    }
}