<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'duration_weeks' => $this->duration_weeks,
            'fee' => $this->fee,
            'difficulty' => $this->difficulty,
            'is_active' => $this->is_active,
        ];
    }
}