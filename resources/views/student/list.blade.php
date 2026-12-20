<x-layouts.app title="Students">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-stone-900">Students</h1>
                <p class="mt-1 text-sm text-stone-600">Manage student records and enrollment details.</p>
            </div>

            <a href="{{ route('students.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-800 px-4 py-2 text-sm font-medium text-white hover:bg-blue-900">
                Add Student
            </a>
        </div>

        <div class="rounded-md border border-stone-200 bg-white p-4 sm:p-6">
            <div class="max-w-md space-y-1">
                <label for="student-search" class="block text-sm font-medium text-stone-700">Search Students</label>
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search students..."
                    class="block w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 focus:border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >
            </div>
        </div>

        <div class="overflow-hidden rounded-md border border-stone-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-sm">
                    <thead class="bg-stone-50 text-stone-700">
                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Name</th>
                            <th class="px-4 py-3 font-semibold">Email</th>
                            <th class="px-4 py-3 font-semibold">Phone</th>
                            <th class="px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="student-table-body" class="divide-y divide-stone-200">
                        {{-- Students will be loaded using Fetch API --}}
                    </tbody>
                </table>
            </div>
        </div>

        <div id="student-pagination" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <span id="student-page" class="text-sm text-stone-700">Page 1</span>
            <div class="flex gap-3">
                <button type="button" id="student-previous" class="inline-flex cursor-pointer items-center justify-center rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50 disabled:cursor-not-allowed disabled:opacity-50" disabled>
                    Previous
                </button>
                <button type="button" id="student-next" class="inline-flex cursor-pointer items-center justify-center rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50 disabled:cursor-not-allowed disabled:opacity-50">
                    Next
                </button>
            </div>
        </div>
    </div>

    <script>
        const studentDataUrl = @json(route('students.data'));
        const studentBaseUrl = @json(url('students'));
        const studentTableBody = document.querySelector('#student-table-body');

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-stone-500">No students found.</td>
                    </tr>
                `;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

            return data.students.map(function (student) {
                const studentUrl = `${studentBaseUrl}/${student.id}`;

                return `
                    <tr class="hover:bg-stone-50">
                        <td class="px-4 py-3 text-stone-700">${escapeHtml(student.id)}</td>
                        <td class="px-4 py-3 font-medium text-stone-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 text-stone-700">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 text-stone-700 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="${studentUrl}" class="inline-flex items-center rounded-md border border-stone-300 bg-white px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">View</a>
                                <a href="${studentUrl}/edit" class="inline-flex items-center rounded bg-blue-800 px-3 py-2 text-sm font-medium text-white hover:bg-blue-900">Edit</a>
                                <form action="${studentUrl}" method="POST" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this item?')">
                                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="inline-flex cursor-pointer items-center rounded-md bg-red-700 px-3 py-2 text-sm font-medium text-white hover:bg-red-800">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;

            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value.trim();

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const params = new URLSearchParams();
            params.set('page', page);

            if (search !== '') {
                params.set('search', search);
            }

            try {
                const response = await fetch(`${studentDataUrl}?${params.toString()}`, {
                    signal: studentController.signal,
                    headers: {
                        Accept: 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}.`);
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-stone-500">Unable to load students. Please try again.</td>
                    </tr>
                `;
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

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });
    </script>
</x-layouts.app>
