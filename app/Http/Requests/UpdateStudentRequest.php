<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'regex:/\A[\p{L}\p{M}]+(?:[ \'’-][\p{L}\p{M}]+)*\z/u'],
            'email' => ['required', 'email', 'max:255', Rule::unique('students', 'email')->ignore($this->route('student'))],
            'phone' => ['required', 'string', 'regex:/\A(?=.{7,20}\z)[0-9 +-]+\z/'],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
        ];
    }
}
