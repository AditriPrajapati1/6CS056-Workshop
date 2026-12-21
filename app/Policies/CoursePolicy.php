<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function view(User $user, Course $course): bool
    {
        return $this->manage($user, $course);
    }

    public function update(User $user, Course $course): bool
    {
        return $this->manage($user, $course);
    }

    public function delete(User $user, Course $course): bool
    {
        return $this->manage($user, $course);
    }

    private function manage(User $user, Course $course): bool
    {
        return $user->role === 'admin' || (int) $user->id === (int) $course->user_id;
    }
}
