<x-layouts.app title="Courses">
    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn page-action">
        Create Course
    </a>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>Rs. {{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>

                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)} weeks</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="${courseUrl}">View</a>
                        <a href="${courseUrl}/edit">Edit</a>
                        <form action="${courseUrl}" method="POST" class="inline-form"
                              onsubmit="return confirm('Are you sure you want to delete this item?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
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
                    ? '<tr><td colspan="7">No courses found.</td></tr>'
                    : courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">Unable to load courses. Please try again.</td>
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
