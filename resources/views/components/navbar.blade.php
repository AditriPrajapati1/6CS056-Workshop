<nav class="navbar">

    <div class="navbar-container">

        <a href="{{ route('students.index') }}" class="navbar-brand">
            Training Institute
        </a>

        <button
            type="button"
            class="navbar-toggle"
            aria-controls="primary-navigation"
            aria-expanded="false"
            aria-label="Open navigation menu"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="navbar-links" id="primary-navigation">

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

<script>
    const navigationToggle = document.querySelector('.navbar-toggle');
    const primaryNavigation = document.querySelector('#primary-navigation');

    navigationToggle.addEventListener('click', function () {
        const isExpanded = this.getAttribute('aria-expanded') === 'true';

        this.setAttribute('aria-expanded', String(!isExpanded));
        this.setAttribute('aria-label', isExpanded ? 'Open navigation menu' : 'Close navigation menu');
        primaryNavigation.classList.toggle('is-open', !isExpanded);
    });

    primaryNavigation.addEventListener('click', function (event) {
        if (event.target.closest('a, button')) {
            navigationToggle.setAttribute('aria-expanded', 'false');
            navigationToggle.setAttribute('aria-label', 'Open navigation menu');
            primaryNavigation.classList.remove('is-open');
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && primaryNavigation.classList.contains('is-open')) {
            navigationToggle.setAttribute('aria-expanded', 'false');
            navigationToggle.setAttribute('aria-label', 'Open navigation menu');
            primaryNavigation.classList.remove('is-open');
            navigationToggle.focus();
        }
    });
</script>
