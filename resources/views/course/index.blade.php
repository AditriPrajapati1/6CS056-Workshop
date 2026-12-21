<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn btn-primary">
        Add New Course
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

    <div id="course-error" role="alert" style="color: red; display: none; margin-bottom: 15px;"></div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course Name</th>
                    <th>Creator</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">
                <tr>
                    <td colspan="8">Loading courses...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div id="course-pagination" style="margin-top: 20px;">
        <button type="button" id="course-previous" class="btn btn-primary" disabled>
            Previous
        </button>
        <span id="course-page" style="margin: 0 15px;">Page 1</span>
        <button type="button" id="course-next" class="btn btn-primary" disabled>
            Next
        </button>
    </div>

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
                    <td>${id}</td>
                    <td>${name}</td>
                    <td>${creator}</td>
                    <td>${duration} weeks</td>
                    <td>${fee}</td>
                    <td>${difficulty.charAt(0).toUpperCase() + difficulty.slice(1)}</td>
                    <td>${status}</td>
                    <td class="actions">
                        <a href="${showUrl}" class="btn btn-primary">View</a>

                        <a href="${editUrl}" class="btn btn-warning">Edit</a>

                        <form
                            action="${deleteUrl}"
                            method="POST"
                            style="display: inline;"
                            onsubmit="return confirm('Are you sure you want to delete this course?')"
                        >
                            <input type="hidden" name="_token" value="${courseCsrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        function updateCoursePagination(currentPage, lastPage) {
            document.querySelector('#course-previous').disabled = currentPage <= 1;
            document.querySelector('#course-next').disabled = currentPage >= lastPage;
            document.querySelector('#course-page').textContent = `Page ${currentPage} of ${lastPage}`;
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
                    <td colspan="8">Loading courses...</td>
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
                            <td colspan="8">No courses found.</td>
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
                        <td colspan="8">Unable to display courses.</td>
                    </tr>
                `;

                courseError.textContent = error.message || 'A network error occurred. Please try again.';
                courseError.style.display = 'block';
            }
        }

        courseSearchInput.addEventListener('input', function () {
            clearTimeout(courseSearchTimeout);

            courseSearchTimeout = setTimeout(() => {
                searchCourses(this.value, 1);
            }, 400);
        });

        document.querySelector('#course-previous').addEventListener('click', function () {
            if (currentCoursePage > 1) {
                searchCourses(courseSearchInput.value, currentCoursePage - 1);
            }
        });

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
