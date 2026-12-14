<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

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
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>
            Previous
        </button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next">
            Next
        </button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            const search = document.querySelector("#student-search").value;
            const params = new URLSearchParams({
                search,
                page: String(page),
            });

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            try {
                const response = await fetch(`/students/data?${params.toString()}`, {
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}`);
                }

                const data = await response.json();
                document.querySelector("#student-table-body").innerHTML =
                    renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === "AbortError") {
                    return;
                }

                document.querySelector("#student-table-body").innerHTML =
                    '<tr><td colspan="5">Unable to load students.</td></tr>';
                console.error(error);
            }
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${escapeHtml(student.id)}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentPage, lastPage) {
            const previousButton = document.querySelector("#student-previous");
            const nextButton = document.querySelector("#student-next");
            const pageLabel = document.querySelector("#student-page");

            previousButton.disabled = currentPage === 1;
            nextButton.disabled = currentPage === lastPage;
            pageLabel.textContent = `Page ${currentPage}`;
        }

        document.addEventListener("DOMContentLoaded", function () {
            loadStudents(1);
        });

        document
            .querySelector("#student-next")
            .addEventListener("click", function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

        document
            .querySelector("#student-previous")
            .addEventListener("click", function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

        document
            .querySelector("#student-search")
            .addEventListener("input", function () {
                clearTimeout(studentSearchTimeout);
                studentSearchTimeout = setTimeout(() => {
                    loadStudents(1);
                }, 300);
            });
    </script>
</x-layouts.app>
</x-layouts.app>
