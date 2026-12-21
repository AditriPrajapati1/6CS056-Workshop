<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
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
            'name' => $this->name,
            'description' => $this->description,
            'duration_weeks' => $this->duration_weeks,
            'fee' => $this->fee,
            'difficulty' => $this->difficulty,
            'is_active' => $this->is_active,
            'creator_name' => $this->user?->name ?? 'Unknown',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
