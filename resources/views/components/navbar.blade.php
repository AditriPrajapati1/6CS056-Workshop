<nav class="navbar">
    <div class="navbar-container">

        {{-- Institute branding --}}
        <a href="{{ auth()->check() ? route('students.index') : route('login') }}"
           class="navbar-brand">

            <span class="navbar-brand-mark">TI</span>

            <span class="navbar-brand-text">
                <span class="navbar-brand-name">Training Institute</span>
                <span class="navbar-brand-subtitle">Management Portal</span>
            </span>

        </a>

        {{-- Mobile navigation button --}}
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

                {{-- User profile --}}
                @php
                    $user = auth()->user();

                    $isAdmin = $user->role === 'admin';

                    $displayName = $isAdmin
                        ? $user->username
                        : $user->name;

                    $initials = strtoupper(substr($displayName, 0, 1));
                @endphp

                <div class="navbar-profile">
                    <div class="navbar-profile-avatar" aria-hidden="true">
                        {{ $initials }}
                    </div>

                    <div class="navbar-profile-details">
                        <span class="navbar-profile-name">
                            {{ $displayName }}
                        </span>

                        <span class="navbar-profile-role">
                            {{ $isAdmin ? 'Admin' : 'Student' }}
                        </span>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="nav-link">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a
                    href="{{ route('login') }}"
                    class="{{ request()->routeIs('login') ? 'active' : '' }}"
                >
                    Login
                </a>

                <a
                    href="{{ route('register') }}"
                    class="nav-register {{ request()->routeIs('register') ? 'active' : '' }}"
                >
                    Register
                </a>
            @endguest

        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const navigationToggle = document.querySelector('.navbar-toggle');
        const primaryNavigation = document.querySelector('#primary-navigation');

        if (!navigationToggle || !primaryNavigation) {
            return;
        }

        // Open and close mobile navigation
        navigationToggle.addEventListener('click', function () {

            const isExpanded = this.getAttribute('aria-expanded') === 'true';

            this.setAttribute('aria-expanded', String(!isExpanded));

            this.setAttribute(
                'aria-label',
                isExpanded ? 'Open navigation menu' : 'Close navigation menu'
            );

            primaryNavigation.classList.toggle('is-open', !isExpanded);
        });

        // Close menu after selecting a link or button
        primaryNavigation.addEventListener('click', function (event) {

            if (event.target.closest('a, button')) {

                navigationToggle.setAttribute('aria-expanded', 'false');

                navigationToggle.setAttribute(
                    'aria-label',
                    'Open navigation menu'
                );

                primaryNavigation.classList.remove('is-open');
            }
        });

        // Close menu using Escape key
        document.addEventListener('keydown', function (event) {

            if (
                event.key === 'Escape' &&
                primaryNavigation.classList.contains('is-open')
            ) {

                navigationToggle.setAttribute('aria-expanded', 'false');

                navigationToggle.setAttribute(
                    'aria-label',
                    'Open navigation menu'
                );

                primaryNavigation.classList.remove('is-open');

                navigationToggle.focus();
            }
        });

    });
</script>