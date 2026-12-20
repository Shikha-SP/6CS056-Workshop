<x-layouts.app title="Courses">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-stone-900">Courses</h1>
                <p class="mt-1 text-sm text-stone-600">Manage the courses offered by the training institute.</p>
            </div>

            <a href="{{ route('courses.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-800 px-4 py-2 text-sm font-medium text-white hover:bg-blue-900">
                Add Course
            </a>
        </div>

        <div class="rounded-md border border-stone-200 bg-white p-4 sm:p-6">
            <div class="max-w-md space-y-1">
                <label for="course-search" class="block text-sm font-medium text-stone-700">Search Courses</label>
                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    class="block w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 focus:border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >
            </div>
        </div>

        <div class="overflow-hidden rounded-md border border-stone-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-stone-50 text-stone-700">
                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Name</th>
                            <th class="px-4 py-3 font-semibold">Duration</th>
                            <th class="px-4 py-3 font-semibold">Fee</th>
                            <th class="px-4 py-3 font-semibold">Difficulty</th>
                            <th class="px-4 py-3 font-semibold">Active</th>
                            <th class="px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="course-results" class="divide-y divide-stone-200">
                        @forelse($courses as $course)
                            <tr class="hover:bg-stone-50">
                                <td class="px-4 py-3 text-stone-700">{{ $course->id }}</td>
                                <td class="px-4 py-3 font-medium text-stone-900">{{ $course->name }}</td>
                                <td class="px-4 py-3 text-stone-700 whitespace-nowrap">{{ $course->duration }} weeks</td>
                                <td class="px-4 py-3 text-stone-700 whitespace-nowrap">Rs. {{ number_format($course->fee, 2) }}</td>
                                <td class="px-4 py-3 text-stone-700">{{ $course->difficulty }}</td>
                                <td class="px-4 py-3 text-stone-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>

                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center rounded-md border border-stone-300 bg-white px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">View</a>
                                        <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center rounded bg-blue-800 px-3 py-2 text-sm font-medium text-white hover:bg-blue-900">Edit</a>
                                        <x-delete-form :action="route('courses.destroy', $course)" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-sm text-stone-500">No courses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const courseSearchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchUrl = @json(route('courses.search'));
        const courseBaseUrl = @json(url('courses'));

        let courseSearchTimeout;
        let courseSearchController = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const courseUrl = `${courseBaseUrl}/${course.id}`;

            return `
                <tr class="hover:bg-stone-50">
                    <td class="px-4 py-3 text-stone-700">${escapeHtml(course.id)}</td>
                    <td class="px-4 py-3 font-medium text-stone-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 text-stone-700 whitespace-nowrap">${escapeHtml(course.duration)} weeks</td>
                    <td class="px-4 py-3 text-stone-700 whitespace-nowrap">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 text-stone-700">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3 text-stone-700">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="${courseUrl}" class="inline-flex items-center rounded-md border border-stone-300 bg-white px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">View</a>
                            <a href="${courseUrl}/edit" class="inline-flex items-center rounded bg-blue-800 px-3 py-2 text-sm font-medium text-white hover:bg-blue-900">Edit</a>
                            <form action="${courseUrl}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this item?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="inline-flex cursor-pointer items-center rounded-md bg-red-700 px-3 py-2 text-sm font-medium text-white hover:bg-red-800">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseSearchController) {
                courseSearchController.abort();
            }

            courseSearchController = new AbortController();

            const params = new URLSearchParams();
            const trimmedSearch = search.trim();

            if (trimmedSearch !== '') {
                params.set('search', trimmedSearch);
            }

            try {
                const response = await fetch(`${courseSearchUrl}?${params.toString()}`, {
                    signal: courseSearchController.signal,
                    headers: {
                        Accept: 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Course search failed with status ${response.status}.`);
                }

                const courses = await response.json();

                if (!Array.isArray(courses)) {
                    throw new Error('Unexpected response from the course search endpoint.');
                }

                courseResults.innerHTML = courses.length === 0
                    ? '<tr><td colspan="7" class="px-4 py-6 text-center text-sm text-stone-500">No courses found.</td></tr>'
                    : courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-sm text-stone-500">Unable to load courses. Please try again.</td>
                    </tr>
                `;
            }
        }

        courseSearchInput.addEventListener('input', function () {
            clearTimeout(courseSearchTimeout);

            const search = this.value;

            courseSearchTimeout = setTimeout(function () {
                searchCourses(search);
            }, 300);
        });
    </script>
</x-layouts.app>
