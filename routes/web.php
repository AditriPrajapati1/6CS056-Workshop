<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Public homepage
Route::get('/', function () {
    return redirect()->route('students.index');
});

// Routes for visitors who are not logged in
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.authenticate');

    // Registration
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

});

// Routes for authenticated users
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Course search route
    // Must be before the course resource route
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Student data route
    // Must be before the student resource route
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Student CRUD routes
    Route::resource('students', StudentController::class);

    // Course CRUD routes
    Route::resource('courses', CourseController::class);

});
