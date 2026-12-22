<x-layouts.app title="Students">

    <div class="w-full min-w-0 space-y-5">

        <h1 class="text-2xl font-bold text-gray-900">Students</h1>

        <a href="{{ route('students.create') }}" class="btn btn-primary">
            Add Student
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

        <div id="student-error" role="alert"
             style="color: red; display: none; margin-bottom: 15px;"></div>

        <!-- Responsive table wrapper -->
        <div class="w-full min-w-0 max-w-full overflow-x-auto rounded-lg border border-gray-200">
            <table class="w-full min-w-[700px] border-collapse">
                <thead>
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 text-left">ID</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left">Name</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left">Email</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left">Phone</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body">
                    <tr>
                        <td colspan="5" class="px-4 py-5 text-center">
                            Loading students...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div id="student-pagination"
             class="flex flex-wrap items-center gap-3"
             style="margin-top: 20px;">

            <button
                type="button"
                id="student-previous"
                class="btn btn-primary"
                disabled
            >
                Previous
            </button>

            <span id="student-page" style="margin: 0 5px;">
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

    </div>

    <!-- Delete confirmation -->
    <dialog id="student-delete-dialog"
            class="delete-dialog"
            aria-labelledby="student-delete-title">

        <div class="delete-modal-content">

            <button type="button"
                    class="delete-modal-close"
                    aria-label="Close"
                    id="student-delete-close">
                &times;
            </button>

            <h2 id="student-delete-title">Confirm Deletion</h2>

            <p>Are you sure you want to delete this student? This action cannot be undone.</p>

            <div class="delete-modal-actions">
                <button type="button" class="btn btn-secondary"
                        id="student-delete-cancel">
                    Cancel
                </button>

                <button type="button" class="btn btn-danger"
                        id="student-delete-confirm">
                    Delete
                </button>
            </div>
        </div>
    </dialog>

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
        let studentDeleteForm = null;

        const studentDeleteDialog = document.querySelector('#student-delete-dialog');
        const studentDeleteConfirm = document.querySelector('#student-delete-confirm');
        const studentDeleteCancel = document.querySelector('#student-delete-cancel');
        const studentDeleteClose = document.querySelector('#student-delete-close');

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
                        <td colspan="5" class="px-4 py-5 text-center">
                            No students found.
                        </td>
                    </tr>
                `;
            }

            let rows = '';

            data.students.forEach(function (student) {
                const id = Number(student.id);
                const showUrl = escapeStudentHtml(student.show_url);
                const editUrl = escapeStudentHtml(student.edit_url);
                const deleteUrl = escapeStudentHtml(student.delete_url);

                let actions = `
                    <a href="${showUrl}" class="btn btn-primary">View</a>
                `;

                if (Boolean(student.can_edit)) {
                    actions += `<a href="${editUrl}" class="btn btn-warning">Edit</a>`;
                }

                if (Boolean(student.can_delete)) {
                    actions += `
                        <form action="${deleteUrl}" method="POST" style="display: inline;">
                            <input type="hidden" name="_token" value="${studentCsrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="button" class="btn btn-danger student-delete-trigger">Delete</button>
                        </form>
                    `;
                }

                rows += `
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3">${id}</td>
                        <td class="whitespace-nowrap px-4 py-3">${escapeStudentHtml(student.name)}</td>
                        <td class="whitespace-nowrap px-4 py-3">${escapeStudentHtml(student.email)}</td>
                        <td class="whitespace-nowrap px-4 py-3">${escapeStudentHtml(student.phone)}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="flex items-center gap-2">
                                ${actions}
                            </div>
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
                    <td colspan="5" class="px-4 py-5 text-center">
                        Loading students...
                    </td>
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
                        <td colspan="5" class="px-4 py-5 text-center">
                            Unable to display students.
                        </td>
                    </tr>
                `;

                studentError.textContent = error.message || 'A network error occurred. Please try again.';
                studentError.style.display = 'block';
            }
        }

        studentTableBody.addEventListener('click', function (event) {
            const deleteTrigger = event.target.closest('.student-delete-trigger');

            if (!deleteTrigger) {
                return;
            }

            studentDeleteForm = deleteTrigger.closest('form');
            studentDeleteDialog.showModal();
        });

        studentDeleteConfirm.addEventListener('click', function () {
            if (studentDeleteForm) {
                studentDeleteForm.submit();
            }
        });

        studentDeleteCancel.addEventListener('click', function () {
            studentDeleteDialog.close();
        });

        studentDeleteClose.addEventListener('click', function () {
            studentDeleteDialog.close();
        });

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
