
<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
</head>
<body>

    <h1>Register New Course</h1>

    <form action="/courses" method="POST">
        @csrf

        <label>Course Name:</label>
        <input type="text" name="name" required>
        <br><br>

        <label>Description:</label>
        <textarea name="description"></textarea>
        <br><br>

        <label>Duration (Weeks):</label>
        <input type="number" name="duration_weeks" min="1" required>
        <br><br>

        <label>Course Fee:</label>
        <input type="number" name="fee" step="0.01" min="0" required>
        <br><br>

        <label>Difficulty:</label>
        <select name="difficulty" required>
            <option value="">Select Difficulty</option>
            <option value="easy">Easy</option>
            <option value="medium">Medium</option>
            <option value="hard">Hard</option>
        </select>
        <br><br>

        <label>Course Status:</label>
        <select name="is_active" required>
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
        <br><br>

        <button type="submit">Register Course</button>

    </form>

    <br>

    <a href="/courses">Back to Course List</a>

</body>
</html>
