
<!DOCTYPE html>
<html>
<head>
    <title>Course Details</title>
</head>
<body>

    <h1>Course Details</h1>

    <p>
        <strong>ID:</strong>
        {{ $course->id }}
    </p>

    <p>
        <strong>Course Name:</strong>
        {{ $course->name }}
    </p>

    <p>
        <strong>Description:</strong>
        {{ $course->description ?? 'Not provided' }}
    </p>

    <p>
        <strong>Duration:</strong>
        {{ $course->duration_weeks }} weeks
    </p>

    <p>
        <strong>Fee:</strong>
        {{ $course->fee }}
    </p>

    <p>
        <strong>Difficulty:</strong>
        {{ ucfirst($course->difficulty) }}
    </p>

    <p>
        <strong>Status:</strong>
        {{ $course->is_active ? 'Active' : 'Inactive' }}
    </p>

    <br>

    <a href="/courses">Back to Course List</a>

</body>
</html>
