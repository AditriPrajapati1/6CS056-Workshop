document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('drawer-backdrop');

    if (!toggle || !sidebar) return;

    const isMobile = () => window.innerWidth <= 900;

    const closeMobileDrawer = () => {
        sidebar.classList.remove('is-open');

        if (backdrop) {
            backdrop.classList.remove('is-open');
        }

        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Open navigation menu');
    };

    toggle.addEventListener('click', () => {
        if (isMobile()) {
            const opening = !sidebar.classList.contains('is-open');

            sidebar.classList.toggle('is-open', opening);

            if (backdrop) {
                backdrop.classList.toggle('is-open', opening);
            }

            toggle.setAttribute('aria-expanded', String(opening));
            toggle.setAttribute(
                'aria-label',
                opening ? 'Close navigation menu' : 'Open navigation menu'
            );
        } else {
            // Desktop: collapse or expand the sidebar.
            document.body.classList.toggle('sidebar-collapsed');

            const collapsed = document.body.classList.contains('sidebar-collapsed');

            toggle.setAttribute('aria-expanded', String(!collapsed));
            toggle.setAttribute(
                'aria-label',
                collapsed ? 'Expand sidebar' : 'Collapse sidebar'
            );
        }
    });

    if (backdrop) {
        backdrop.addEventListener('click', closeMobileDrawer);
    }

    sidebar.querySelectorAll('a, button').forEach((item) => {
        item.addEventListener('click', () => {
            if (isMobile()) {
                closeMobileDrawer();
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isMobile()) {
            closeMobileDrawer();
        }
    });

    window.addEventListener('resize', () => {
        if (!isMobile()) {
            closeMobileDrawer();
        } else {
            document.body.classList.remove('sidebar-collapsed');
        }
    });
});