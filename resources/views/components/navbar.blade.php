<nav class="navbar">

    <div class="navbar-container">

        <a href="{{ route('students.index') }}" class="navbar-brand">
            Training Institute
        </a>

        <div class="navbar-links">

            <a
                href="{{ route('students.index') }}"
                class="{{ request()->routeIs('students.*') ? 'active' : '' }}"
            >
                Students
            </a>

            <a
                href="{{ route('courses.index') }}"
                class="{{ request()->routeIs('courses.*') ? 'active' : '' }}"
            >
                Courses
            </a>

            <a href="{{ route('students.create') }}" class="nav-add">
                Add Student
            </a>

            <a href="{{ route('courses.create') }}" class="nav-add">
                Add Course
            </a>

        </div>

    </div>

</nav>