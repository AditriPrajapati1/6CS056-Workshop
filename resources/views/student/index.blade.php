<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn btn-primary">
        Add New Student
    </a>

    <div class="form-group" style="margin-top: 20px; margin-bottom: 20px;">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
            autocomplete="off"
        >
    </div>

    <div id="student-error" role="alert" style="color: red; display: none; margin-bottom: 15px;"></div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body">
                <tr>
                    <td colspan="5">Loading students...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div id="student-pagination" style="margin-top: 20px;">
        <button
            type="button"
            id="student-previous"
            class="btn btn-primary"
            disabled
        >
            Previous
        </button>

        <span id="student-page" style="margin: 0 15px;">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            class="btn btn-primary"
            disabled
        >
            Next
        </button>
    </div>

    <script>
        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentError = document.querySelector('#student-error');

        const studentDataUrl = @json(route('students.data'));
        const studentCsrfToken = @json(csrf_token());

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        function escapeStudentHtml(value) {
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


        function renderStudents(data) {
            if (!data.students || data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            let rows = '';

            data.students.forEach(function (student) {
                const id = Number(student.id);

                rows += `
                    <tr>
                        <td>${id}</td>
                        <td>${escapeStudentHtml(student.name)}</td>
                        <td>${escapeStudentHtml(student.email)}</td>
                        <td>${escapeStudentHtml(student.phone)}</td>
                        <td class="actions">
                            <a href="/students/${id}" class="btn btn-primary">
                                View
                            </a>

                            <a href="/students/${id}/edit" class="btn btn-warning">
                                Edit
                            </a>

                            <form
                                action="/students/${id}"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Are you sure you want to delete this student?')"
                            >
                                <input type="hidden" name="_token" value="${studentCsrfToken}">
                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit" class="btn btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                `;
            });

            return rows;
        }


        function updateStudentPagination(currentPage, lastPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;

            pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
        }

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const search = studentSearchInput.value.trim();

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `${studentDataUrl}?${params.toString()}`;

            studentError.style.display = 'none';

            studentTableBody.innerHTML = `
                <tr>
                    <td colspan="5">Loading students...</td>
                </tr>
            `;

            try {
                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error('Unable to load students. Server returned an error.');
                }

                const data = await response.json();

                if (!Array.isArray(data.students)) {
                    throw new Error('The server returned an unexpected response.');
                }

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = Number(data.current_page) || 1;
                lastStudentPage = Number(data.last_page) || 1;

                updateStudentPagination(currentStudentPage, lastStudentPage);

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5">Unable to display students.</td>
                    </tr>
                `;

                studentError.textContent = error.message || 'A network error occurred. Please try again.';
                studentError.style.display = 'block';
            }
        }

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 400);
        });

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });
    </script>

</x-layouts.app>
