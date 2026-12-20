@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

<div class="space-y-4">
    <x-form-input name="name" label="Name" :value="$course->name" />

    <x-form-textarea name="description" label="Description" :value="$course->description" />

    <x-form-input
        name="duration"
        label="Duration (weeks)"
        type="number"
        min="1"
        :value="$course->duration"
    />

    <x-form-input
        name="fee"
        label="Fee"
        type="number"
        step="0.01"
        min="0"
        :value="$course->fee"
    />

    <div class="space-y-1">
        <label for="difficulty" class="block text-sm font-medium text-stone-700">Difficulty</label>

        <select id="difficulty" name="difficulty" class="block w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 focus:border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-100">
            @foreach(['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>
                    {{ $level }}
                </option>
            @endforeach
        </select>

        @error('difficulty')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-2">
        <input type="hidden" name="is_active" value="0">

        <input
            type="checkbox"
            id="is_active"
            name="is_active"
            value="1"
            @checked(old('is_active', $course->is_active))
            class="h-4 w-4 rounded border-stone-300 text-blue-800 focus:ring-blue-500"
        >

        <label for="is_active" class="text-sm font-medium text-stone-700">Active</label>
    </div>
</div>