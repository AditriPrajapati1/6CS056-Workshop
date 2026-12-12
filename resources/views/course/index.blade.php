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
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">
                <tr>
                    <td colspan="7">Loading courses...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <script>
        const courseSearchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseError = document.querySelector('#course-error');

        const courseSearchUrl = @json(route('courses.search'));
        const courseCsrfToken = @json(csrf_token());

        let courseSearchTimeout = null;
        let courseController = null;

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
            const duration = escapeCourseHtml(course.duration_weeks);
            const fee = Number(course.fee).toFixed(2);
            const difficulty = escapeCourseHtml(course.difficulty);
            const status = course.is_active
                ? '<span style="color: green; font-weight: bold;">Active</span>'
                : '<span style="color: red; font-weight: bold;">Inactive</span>';

            return `
                <tr>
                    <td>${id}</td>
                    <td>${name}</td>
                    <td>${duration} weeks</td>
                    <td>${fee}</td>
                    <td>${difficulty.charAt(0).toUpperCase() + difficulty.slice(1)}</td>
                    <td>${status}</td>
                    <td class="actions">
                        <a href="/courses/${id}" class="btn btn-primary">View</a>

                        <a href="/courses/${id}/edit" class="btn btn-warning">Edit</a>

                        <form
                            action="/courses/${id}"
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

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({
                search: search
            });

            const url = `${courseSearchUrl}?${params.toString()}`;

            courseError.style.display = 'none';
            courseResults.innerHTML = `
                <tr>
                    <td colspan="7">Loading courses...</td>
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

                const courses = await response.json();

                if (!Array.isArray(courses)) {
                    throw new Error('The server returned an unexpected response.');
                }

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">No courses found.</td>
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
                        <td colspan="7">Unable to display courses.</td>
                    </tr>
                `;

                courseError.textContent = error.message || 'A network error occurred. Please try again.';
                courseError.style.display = 'block';
            }
        }

        courseSearchInput.addEventListener('input', function () {
            clearTimeout(courseSearchTimeout);

            courseSearchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 400);
        });

        document.addEventListener('DOMContentLoaded', function () {
            searchCourses('');
        });
    </script>

</x-layouts.app>
