<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VacancyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'company_name' => $this->company_name,
            'location' => $this->location,
            'employment_type' => $this->employment_type,
            'salary_range' => $this->salary_range,
            'description' => $this->description,
            'position' => $this->position,
            'candidates_needed' => $this->candidates_needed,
            'active_until' => $this->active_until,
            'min_experience' => $this->min_experience,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
