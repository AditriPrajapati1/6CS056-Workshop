<aside class="app-sidebar" id="app-sidebar">

    @auth

        <p class="sidebar-label">Workspace</p>

        <nav class="sidebar-links">

            <a href="{{ route('students.index') }}"
               class="sidebar-link {{ request()->routeIs('students.*') ? 'active' : '' }}">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                </svg>

                Students

            </a>

            <a href="{{ route('courses.index') }}"
               class="sidebar-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                </svg>

                Courses

            </a>

            <a href="{{ route('students.create') }}" class="sidebar-link">
                Add Student
            </a>

            <a href="{{ route('courses.create') }}" class="sidebar-link">
                Add Course
            </a>

        </nav>

        <div class="sidebar-divider"></div>

        <p class="sidebar-label">Account</p>

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit" class="sidebar-link sidebar-logout">

                Log out

            </button>

        </form>

        <div class="sidebar-bottom">
            Training Institute Management System
            <br>
            &copy; {{ date('Y') }}
        </div>

    @endauth

</aside>
