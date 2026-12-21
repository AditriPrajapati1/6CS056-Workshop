<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('manage-course', function (User $user, Course $course) {
            return $user->role === 'admin'
                || $user->id === $course->user_id;
        });

        Gate::define('view-users', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('manage-student', function (User $user, Student $student) {
            $owner = $student->user()->first();
            if (! $owner) {
                $owner = User::where('email', $student->email)->first();
            }

            if ($owner && $owner->role === 'admin') {
                return (int) $user->id === (int) $owner->id;
            }

            return true;
        });

        Gate::define('delete-student', function (User $user, Student $student) {
            $owner = $student->user()->first();
            if (! $owner) {
                $owner = User::where('email', $student->email)->first();
            }

            if ($owner && $owner->role === 'admin') {
                return false;
            }

            return true;
        });
    }
}
