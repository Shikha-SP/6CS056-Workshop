<x-layouts.app title="Edit Student">
    <div class="mx-auto w-full max-w-2xl">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-stone-900">Edit Student</h1>
            <p class="mt-1 text-sm text-stone-600">Update the student details.</p>
        </div>

        <div class="rounded-md border border-stone-200 bg-white p-4 shadow-sm sm:p-6">
            <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <x-students.form :student="$student" />
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-800 px-4 py-2 text-sm font-medium text-white hover:bg-blue-900">Update Student</button>
                    <a href="{{ route('students.show', $student) }}" class="inline-flex items-center justify-center rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>