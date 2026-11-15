
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>

    <h1>Edit Course</h1>

    <form action="/courses/{{ $course->id }}" method="POST">
        @csrf
        @method('PUT')

        <label>Course Name:</label>
        <input type="text" name="name"
               value="{{ $course->name }}" required>
        <br><br>

        <label>Description:</label>
        <textarea name="description">{{ $course->description }}</textarea>
        <br><br>

        <label>Duration (Weeks):</label>
        <input type="number" name="duration_weeks"
               value="{{ $course->duration_weeks }}"
               min="1" required>
        <br><br>

        <label>Course Fee:</label>
        <input type="number" name="fee"
               value="{{ $course->fee }}"
               step="0.01" min="0" required>
        <br><br>

        <label>Difficulty:</label>
        <select name="difficulty" required>
            <option value="easy"
                {{ $course->difficulty == 'easy' ? 'selected' : '' }}>
                Easy
            </option>

            <option value="medium"
                {{ $course->difficulty == 'medium' ? 'selected' : '' }}>
                Medium
            </option>

            <option value="hard"
                {{ $course->difficulty == 'hard' ? 'selected' : '' }}>
                Hard
            </option>
        </select>
        <br><br>

        <label>Course Status:</label>
        <select name="is_active" required>
            <option value="1"
                {{ $course->is_active ? 'selected' : '' }}>
                Active
            </option>

            <option value="0"
                {{ !$course->is_active ? 'selected' : '' }}>
                Inactive
            </option>
        </select>
        <br><br>

        <button type="submit">Update Course</button>

    </form>

    <br>

    <a href="/courses">Back to Course List</a>

</body>
</html>
