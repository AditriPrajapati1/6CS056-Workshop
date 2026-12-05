<nav class="navbar">

    <div class="navbar-container">

        <a href="{{ route('students.index') }}" class="navbar-brand">
            Training Institute
        </a>

        <div class="navbar-links">

            @auth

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

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="nav-link">
                        Log Out
                    </button>
                </form>

            @endauth

            @guest

                <a href="{{ route('register') }}" class="nav-add">
                    Register
                </a>

                <a href="{{ route('login') }}" class="nav-add">
                    Login
                </a>

            @endguest

        </div>

    </div>

</nav>
