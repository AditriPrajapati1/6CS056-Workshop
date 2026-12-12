<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Display courses
    public function index()
    {
        return view('course.index');
    }

    // Display course creation form
    public function create()
    {
        return view('course.create');
    }

    // Store a new course
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    // Display a single course
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.show', [
            'course' => $course,
        ]);
    }

    // Display course editing form
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', [
            'course' => $course,
        ]);
    }

    // Update an existing course
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate($this->rules());

        $course->update($validated);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    // Delete a course
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }


    public function search(Request $request)
    {
        // Get the search term from the URL.
        $search = trim($request->query('search', ''));

        // Get the currently logged-in user.
        $user = $request->user();

        // Admin users can search all courses.
        // Normal users can search only their own courses.
        if ($user->role === 'admin') {
            $query = Course::query();
        } else {
            $query = $user->courses();
        }

        // Search courses by name.
        $courses = $query
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->latest()
            ->get([
                'id',
                'name',
                'duration_weeks',
                'fee',
                'difficulty',
                'is_active'
            ]);

        // Return the matching courses as JSON.
        return response()->json($courses);
    }


    // Validation rules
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
