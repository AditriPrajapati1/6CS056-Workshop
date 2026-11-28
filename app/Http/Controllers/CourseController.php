<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        return view('course.index', [
            'courses' => Course::all(),
        ]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Course::create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    public function show(Course $course)
    {
        return view('course.show', [
            'course' => $course,
        ]);
    }

    public function edit(Course $course)
    {
        return view('course.edit', [
            'course' => $course,
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate($this->rules());

        $course->update($validated);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\pL\pN][\pL\pN\s&().,\'’:+\/-]*$/u',
            ],

            'description' => [
                'required',
                'string',
                'max:1000',
            ],

            'duration_weeks' => [
                'required',
                'integer',
                'min:1',
            ],

            'fee' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],

            'difficulty' => [
                'required',
                'in:easy,medium,hard',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ];
    }
}
