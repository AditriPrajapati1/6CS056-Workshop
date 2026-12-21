<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;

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
    public function store(StoreCourseRequest $request)
    {
        $validated = $request->validated();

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
    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validated();

        $course->update($validated);

        return redirect()
            ->to(URL::signedRoute('courses.show', ['course' => $course]))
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
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);
        $search = trim($validated['search'] ?? '');
        $page = (int) ($validated['page'] ?? 1);
        $perPage = 10;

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
        $totalCourses = (clone $query)
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%');
            })
            ->count();

        $lastPage = max(1, (int) ceil($totalCourses / $perPage));
        $page = min($page, $lastPage);

        $courses = $query
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%');
            })
            ->orderBy('id')
            ->with('user:id,name')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get([
                'id',
                'name',
                'duration_weeks',
                'fee',
                'difficulty',
                'is_active',
                'user_id',
            ]);

        $courseData = $courses->map(function (Course $course) {
            return [
                'id' => $course->id,
                'name' => $course->name,
                'duration_weeks' => $course->duration_weeks,
                'fee' => $course->fee,
                'difficulty' => $course->difficulty,
                'is_active' => $course->is_active,
                'creator_name' => $course->user?->name ?? 'Unknown',
                'show_url' => URL::signedRoute('courses.show', ['course' => $course]),
                'edit_url' => URL::signedRoute('courses.edit', ['course' => $course]),
                'delete_url' => URL::signedRoute('courses.destroy', ['course' => $course]),
            ];
        });

        return response()->json([
            'courses' => $courseData,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }
}
