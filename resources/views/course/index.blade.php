<x-layouts.app title="Courses">

    <div class="w-full min-w-0 space-y-5">

        <h1 class="text-2xl font-bold text-gray-900">Courses</h1>

        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            Add Course
        </a>

        <div class="form-group" style="margin-top: 20px; margin-bottom: 20px;">
            <label for="course-search">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                autocomplete="off"
            >
        </div>

        <div id="course-error" role="alert"
             style="color: red; display: none; margin-bottom: 15px;"></div>

        <!-- Responsive course table -->
        <div class="w-full min-w-0 max-w-full overflow-x-auto rounded-lg border border-gray-200">
            <table class="w-full min-w-[1050px] border-collapse">
                <thead>
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 text-left">ID</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left">Course Name</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left">Creator</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left">Duration</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left">Fee</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left">Difficulty</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left">Status</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results">
                    <tr>
                        <td colspan="8" class="px-4 py-5 text-center">
                            Loading courses...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div id="course-pagination"
             class="flex flex-wrap items-center gap-3"
             style="margin-top: 20px;">

            <button type="button"
                    id="course-previous"
                    class="btn btn-primary"
                    disabled>
                Previous
            </button>

            <span id="course-page" style="margin: 0 5px;">
                Page 1
            </span>

            <button type="button"
                    id="course-next"
                    class="btn btn-primary"
                    disabled>
                Next
            </button>
        </div>

    </div>

    <!-- Delete confirmation -->
    <dialog
        id="course-delete-dialog"
        class="delete-dialog"
        aria-labelledby="course-delete-title"
    >
        <div class="delete-modal-content">

            <button
                type="button"
                class="delete-modal-close"
                id="course-delete-close"
                aria-label="Close"
            >
                &times;
            </button>

            <h2 id="course-delete-title">Confirm deletion</h2>

            <p>
                Are you sure you want to delete this course?
                This action cannot be undone.
            </p>

            <div class="delete-modal-actions">
                <button
                    type="button"
                    class="btn btn-secondary"
                    id="course-delete-cancel"
                >
                    Cancel
                </button>

                <button
                    type="button"
                    class="btn btn-danger"
                    id="course-delete-confirm"
                >
                    Yes, delete
                </button>
            </div>
        </div>
    </dialog>

    <script>
        const courseSearchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseError = document.querySelector('#course-error');

        const courseSearchUrl = @json(route('courses.search'));
        const courseCsrfToken = @json(csrf_token());

        let courseSearchTimeout = null;
        let courseController = null;
        let currentCoursePage = 1;
        let lastCoursePage = 1;
        let courseDeleteForm = null;

        const courseDeleteDialog = document.querySelector('#course-delete-dialog');
        const courseDeleteConfirm = document.querySelector('#course-delete-confirm');
        const courseDeleteCancel = document.querySelector('#course-delete-cancel');
        const courseDeleteClose = document.querySelector('#course-delete-close');

        function escapeCourseHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (character) {
                const entities = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };

                return entities[character];
            });
        }

        function buildCourseRow(course) {
            const id = Number(course.id);
            const name = escapeCourseHtml(course.name);
            const creator = escapeCourseHtml(course.creator_name);
            const duration = escapeCourseHtml(course.duration_weeks);
            const fee = Number(course.fee).toFixed(2);
            const difficulty = escapeCourseHtml(course.difficulty);
            const showUrl = escapeCourseHtml(course.show_url);
            const editUrl = escapeCourseHtml(course.edit_url);
            const deleteUrl = escapeCourseHtml(course.delete_url);

            const status = course.is_active
                ? '<span style="color: green; font-weight: bold;">Active</span>'
                : '<span style="color: red; font-weight: bold;">Inactive</span>';

            return `
                <tr>
                    <td class="whitespace-nowrap px-4 py-3">${id}</td>

                    <td class="whitespace-nowrap px-4 py-3">
                        ${name}
                    </td>

                    <td class="whitespace-nowrap px-4 py-3">
                        ${creator}
                    </td>

                    <td class="whitespace-nowrap px-4 py-3">
                        ${duration} weeks
                    </td>

                    <td class="whitespace-nowrap px-4 py-3">
                        ${fee}
                    </td>

                    <td class="whitespace-nowrap px-4 py-3">
                        ${difficulty.charAt(0).toUpperCase() + difficulty.slice(1)}
                    </td>

                    <td class="whitespace-nowrap px-4 py-3">
                        ${status}
                    </td>

                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="${showUrl}" class="btn btn-primary">View</a>

                            <a href="${editUrl}" class="btn btn-warning">Edit</a>

                            <form
                                action="${deleteUrl}"
                                method="POST"
                                class="course-delete-form"
                                style="display: inline;"
                            >
                                <input type="hidden" name="_token" value="${courseCsrfToken}">
                                <input type="hidden" name="_method" value="DELETE">

                                <button
                                    type="button"
                                    class="btn btn-danger course-delete-trigger"
                                >
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        function updateCoursePagination(currentPage, lastPage) {
            document.querySelector('#course-previous').disabled = currentPage <= 1;
            document.querySelector('#course-next').disabled = currentPage >= lastPage;

            document.querySelector('#course-page').textContent =
                `Page ${currentPage} of ${lastPage}`;
        }

        async function searchCourses(search, page = 1) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `${courseSearchUrl}?${params.toString()}`;

            courseError.style.display = 'none';

            courseResults.innerHTML = `
                <tr>
                    <td colspan="8" class="px-4 py-5 text-center">
                        Loading courses...
                    </td>
                </tr>
            `;

            try {
                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error('Unable to load courses. Server returned an error.');
                }

                const data = await response.json();
                const courses = data.courses;

                if (!Array.isArray(courses)) {
                    throw new Error('The server returned an unexpected response.');
                }

                currentCoursePage = Number(data.current_page) || 1;
                lastCoursePage = Number(data.last_page) || 1;

                updateCoursePagination(currentCoursePage, lastCoursePage);

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="8" class="px-4 py-5 text-center">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses
                    .map(course => buildCourseRow(course))
                    .join('');

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-4 py-5 text-center">
                            Unable to display courses.
                        </td>
                    </tr>
                `;

                courseError.textContent = error.message ||
                    'A network error occurred. Please try again.';

                courseError.style.display = 'block';
            }
        }

        // Open delete confirmation dialog.
        courseResults.addEventListener('click', function (event) {
            const deleteButton = event.target.closest('.course-delete-trigger');

            if (!deleteButton) {
                return;
            }

            courseDeleteForm = deleteButton.closest('form');

            if (courseDeleteForm) {
                courseDeleteDialog.showModal();
            }
        });

        // Confirm deletion.
        courseDeleteConfirm.addEventListener('click', function () {
            if (courseDeleteForm) {
                courseDeleteForm.requestSubmit();
            }
        });

        // Cancel deletion.
        courseDeleteCancel.addEventListener('click', function () {
            courseDeleteDialog.close();
        });

        // Close dialog using X.
        courseDeleteClose.addEventListener('click', function () {
            courseDeleteDialog.close();
        });

        // Course search.
        courseSearchInput.addEventListener('input', function () {
            clearTimeout(courseSearchTimeout);

            courseSearchTimeout = setTimeout(() => {
                searchCourses(this.value, 1);
            }, 400);
        });

        // Previous page.
        document.querySelector('#course-previous').addEventListener('click', function () {
            if (currentCoursePage > 1) {
                searchCourses(courseSearchInput.value, currentCoursePage - 1);
            }
        });

        // Next page.
        document.querySelector('#course-next').addEventListener('click', function () {
            if (currentCoursePage < lastCoursePage) {
                searchCourses(courseSearchInput.value, currentCoursePage + 1);
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            searchCourses('');
        });
    </script>

</x-layouts.app>
