<x-layouts.app title="Course Details">
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-stone-900">Course Details</h1>
            <p class="mt-1 text-sm text-stone-600">View the information for this course.</p>
        </div>

        <div class="rounded-md border border-stone-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <p class="text-sm font-medium text-stone-500">ID</p>
                    <p class="mt-1 text-base text-stone-900">{{ $course->id }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-stone-500">Name</p>
                    <p class="mt-1 text-base font-semibold text-stone-900">{{ $course->name }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-sm font-medium text-stone-500">Description</p>
                    <p class="mt-1 text-base text-stone-900">{{ $course->description ?? 'Not available' }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-stone-500">Duration</p>
                    <p class="mt-1 text-base text-stone-900">{{ $course->duration }} weeks</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-stone-500">Fee</p>
                    <p class="mt-1 text-base text-stone-900">Rs. {{ number_format($course->fee, 2) }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-stone-500">Difficulty</p>
                    <p class="mt-1 text-base text-stone-900">{{ $course->difficulty }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-stone-500">Active</p>
                    <p class="mt-1 text-base text-stone-900">{{ $course->is_active ? 'Yes' : 'No' }}</p>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-md bg-blue-800 px-4 py-2 text-sm font-medium text-white hover:bg-blue-900">Edit Course</a>
            <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Back to Courses</a>
        </div>
    </div>
</x-layouts.app>