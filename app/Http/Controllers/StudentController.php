<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;

class StudentController extends Controller
{
    // Display the student page
    // Student data will be loaded separately using Fetch API
    public function index()
    {
        return view('student.index');
    }

    public function data(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);
        $search = trim($validated['search'] ?? '');
        $page = (int) ($validated['page'] ?? 1);

        // Display 10 students per page.
        $perPage = 10;

        // Create the student query.
        // The student directory is shared by all authenticated users.
        $query = Student::query();

        // Search by student name, email or phone.
        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%');
            });
        }

        // Count matching students.
        $totalStudents = (clone $query)->count();

        // Calculate the last page.
        $lastPage = max(1, (int) ceil($totalStudents / $perPage));

        // Prevent requesting a page beyond the last page.
        $page = min($page, $lastPage);

        // Retrieve only the students for the requested page.
        $students = $query
            ->orderBy('id')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get([
                'id',
                'name',
                'email',
                'phone',
                'user_id',
            ])
            ->map(function (Student $student) use ($request) {
                $owner = $student->user()->first();
                if (! $owner) {
                    $owner = User::where('email', $student->email)->first();
                }
                $ownerIsAdmin = $owner && $owner->role === 'admin';
                $isOwner = $owner
                    ? (int) $request->user()->id === (int) $owner->id
                    : (int) $request->user()->id === (int) $student->user_id;

                $student->setAttribute(
                    'can_edit',
                    $ownerIsAdmin ? $isOwner : true
                );
                $student->setAttribute(
                    'can_delete',
                    $ownerIsAdmin ? false : true
                );
                $student->setAttribute(
                    'show_url',
                    URL::signedRoute('students.show', ['student' => $student])
                );
                $student->setAttribute(
                    'edit_url',
                    URL::signedRoute('students.edit', ['student' => $student])
                );
                $student->setAttribute(
                    'delete_url',
                    URL::signedRoute('students.destroy', ['student' => $student])
                );

                return $student;
            });

        // Return students and pagination information as JSON.
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    // Store new student
    public function store(StoreStudentRequest $request)
    {
        $student = $request->user()->students()->create($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    // Display one student
    public function show(Student $student)
    {
        return view('student.show', ['student' => $student]);
    }

    // Display student editing form
    public function edit(Student $student)
    {
        Gate::authorize('manage-student', $student);

        return view('student.edit', ['student' => $student]);
    }

    // Update student
    public function update(UpdateStudentRequest $request, Student $student)
    {
        Gate::authorize('manage-student', $student);
        $student->update($request->validated());

        return redirect()
            ->to(URL::signedRoute('students.show', ['student' => $student]))
            ->with('success', 'Student updated successfully!');
    }

    // Delete student
    public function destroy(Student $student)
    {
        Gate::authorize('delete-student', $student);
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
