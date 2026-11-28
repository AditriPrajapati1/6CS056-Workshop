<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $student = $this->route('student');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\pL\s\'-]+$/u',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student->id),
            ],

            'phone' => [
                'required',
                'string',
                'regex:/^[0-9]{7,15}$/',
            ],

            'address' => [
                'required',
                'string',
                'max:500',
            ],

            'date_of_birth' => [
                'required',
                'date',
                'before:today',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Student name is required.',
            'name.regex' => 'Name can only contain letters, spaces, apostrophes and hyphens.',

            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',

            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Phone number must contain only 7 to 15 digits.',

            'address.required' => 'Address is required.',

            'date_of_birth.required' => 'Date of birth is required.',
            'date_of_birth.before' => 'Date of birth must be before today.',
        ];
    }
}
