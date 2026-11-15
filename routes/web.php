
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;

Route::get('/', function () {
    return view('welcome');
});

// Display all students
Route::get('/students', function () {
    $allStudents = Student::all();

    return view('student.index', [
        'students' => $allStudents
    ]);
});

// Display the registration form
Route::get('/students/create', function () {
    return view('student.create');
});

// Display a student's details
Route::get('/students/{id}', function ($id) {

    $student = Student::findOrFail($id);

    return view('student.show', [
        'student' => $student
    ]);
});

// Display the student edit form
Route::get('/students/{id}/edit', function ($id) {

    $student = Student::findOrFail($id);

    return view('student.edit', [
        'student' => $student
    ]);
});


// Update an existing student's information
Route::put('/students/{id}', function (Request $request, $id) {

    $student = Student::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email,' . $student->id,
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string',
        'date_of_birth' => 'nullable|date',
    ]);

    $student->update($validated);

    return redirect('/students')
        ->with('success', 'Student updated successfully!');
});


// Delete a student
Route::delete('/students/{id}', function ($id) {

    $student = Student::findOrFail($id);

    $student->delete();

    return redirect('/students')
        ->with('success', 'Student deleted successfully!');
});

// Save a new student
Route::post('/students', function (Request $request) {

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string',
        'date_of_birth' => 'nullable|date',
    ]);

    Student::create($validated);

    return redirect('/students')
        ->with('success', 'Student registered successfully!');
});



// Display all courses
Route::get('/courses', function () {
    $allCourses = Course::all();

    return view('course.index', [
        'courses' => $allCourses
    ]);
});

// Display the course registration form
Route::get('/courses/create', function () {
    return view('course.create');
});

// Save a new course
Route::post('/courses', function (Request $request) {

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'duration_weeks' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => 'required|in:easy,medium,hard',
        'is_active' => 'required|boolean',
    ]);

    Course::create($validated);

    return redirect('/courses')
        ->with('success', 'Course registered successfully!');
});

// Display individual course details
Route::get('/courses/{id}', function ($id) {

    $course = Course::findOrFail($id);

    return view('course.show', [
        'course' => $course
    ]);
});

// Display the course edit form
Route::get('/courses/{id}/edit', function ($id) {

    $course = Course::findOrFail($id);

    return view('course.edit', [
        'course' => $course
    ]);
});

// Update an existing course
Route::put('/courses/{id}', function (Request $request, $id) {

    $course = Course::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'duration_weeks' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => 'required|in:easy,medium,hard',
        'is_active' => 'required|boolean',
    ]);

    $course->update($validated);

    return redirect('/courses')
        ->with('success', 'Course updated successfully!');
});

// Delete a course
Route::delete('/courses/{id}', function ($id) {

    $course = Course::findOrFail($id);

    $course->delete();

    return redirect('/courses')
        ->with('success', 'Course deleted successfully!');
});
