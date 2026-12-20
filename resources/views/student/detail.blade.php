<x-layouts.app title="Student Details">
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-stone-900">Student Details</h1>
            <p class="mt-1 text-sm text-stone-600">View the information for this student.</p>
        </div>

        <div class="rounded-md border border-stone-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <p class="text-sm font-medium text-stone-500">ID</p>
                    <p class="mt-1 text-base text-stone-900">{{ $student->id }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-stone-500">Name</p>
                    <p class="mt-1 text-base font-semibold text-stone-900">{{ $student->name }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-stone-500">Email</p>
                    <p class="mt-1 text-base text-stone-900 break-words">{{ $student->email }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-stone-500">Phone</p>
                    <p class="mt-1 text-base text-stone-900">{{ $student->phone }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-sm font-medium text-stone-500">Address</p>
                    <p class="mt-1 text-base text-stone-900">{{ $student->address ?? 'Not available' }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-stone-500">Date of Birth</p>
                    <p class="mt-1 text-base text-stone-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-stone-500">Age</p>
                    <p class="mt-1 text-base text-stone-900">{{ $student->date_of_birth?->age ?? 'Not available' }}</p>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center rounded-md bg-blue-800 px-4 py-2 text-sm font-medium text-white hover:bg-blue-900">Edit Student</a>
            <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Back to Students</a>
        </div>
    </div>
</x-layouts.app>