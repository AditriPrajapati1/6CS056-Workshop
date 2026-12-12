<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        // Get the search term.
        $search = trim($request->query('search', ''));

        // Get the requested page.
        $page = max(1, (int) $request->query('page', 1));

        // Display 10 students per page.
        $perPage = 10;

        // Create the student query.
        $query = Student::query();

        // Search by student name, email or phone.
        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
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
            ->latest()
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get([
                'id',
                'name',
                'email',
                'phone'
            ]);

        // Return students and pagination information as JSON.
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    // Store new student
    public function store(Request $request)
    {
        $student = Student::create(
            $request->validate($this->rules())
        );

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
        return view('student.edit', ['student' => $student]);
    }

    // Update student
    public function update(Request $request, Student $student)
    {
        $student->update(
            $request->validate($this->rules($student))
        );

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    // Delete student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    // Validation rules
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],

            'phone' => 'required|string|max:20',

            'address' => 'nullable|string|max:500',

            'date_of_birth' => 'nullable|date',
        ];
    }
}
