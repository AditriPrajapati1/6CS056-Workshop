<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\pL\pN][\pL\pN\s&().,\'’:+\/-]*$/u',
            ],
            'description' => 'required|string|max:1000',
            'duration_weeks' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0|decimal:0,2',
            'difficulty' => 'required|in:easy,medium,hard',
            'is_active' => 'required|boolean',
        ];
    }
}
