<x-layouts.app title="Course Details">

    <h1>Course Details</h1>

    <div class="detail-card">

        <p>
            <strong>Course ID:</strong>
            {{ $course->id }}
        </p>

        <p>
            <strong>Course Name:</strong>
            {{ $course->name }}
        </p>

        <p>
            <strong>Description:</strong>
            {{ $course->description ?? 'No description provided' }}
        </p>

        <p>
            <strong>Duration:</strong>
            {{ $course->duration_weeks }} weeks
        </p>

        <p>
            <strong>Fee:</strong>
            {{ number_format((float) $course->fee, 2) }}
        </p>

        <p>
            <strong>Difficulty:</strong>
            {{ ucfirst($course->difficulty) }}
        </p>

        <p>
            <strong>Status:</strong>

            @if($course->is_active)
                Active
            @else
                Inactive
            @endif

        </p>

        <div class="detail-actions">

            <a
                href="{{ route('courses.index') }}"
                class="btn btn-secondary"
            >
                ← Back to Courses
            </a>

            <a
                href="{{ Illuminate\Support\Facades\URL::signedRoute('courses.edit', ['course' => $course]) }}"
                class="btn btn-warning"
            >
                Edit Course
            </a>

        </div>

    </div>

</x-layouts.app>