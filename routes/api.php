<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\CourseApiController;
use App\Http\Controllers\Api\StudentApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthApiController::class, 'login'])
    ->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::apiResource('courses', CourseApiController::class)
        ->names([
            'index' => 'api.courses.index',
            'store' => 'api.courses.store',
            'show' => 'api.courses.show',
            'update' => 'api.courses.update',
            'destroy' => 'api.courses.destroy',
        ]);
    Route::apiResource('students', StudentApiController::class)
        ->names([
            'index' => 'api.students.index',
            'store' => 'api.students.store',
            'show' => 'api.students.show',
            'update' => 'api.students.update',
            'destroy' => 'api.students.destroy',
        ]);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
