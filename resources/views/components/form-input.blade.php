@props([
    'name',
    'label',
    'type' => 'text',
    'value' => ''
])

<div class="space-y-1">
    <label for="{{ $name }}" class="block text-sm font-medium text-stone-700">{{ $label }}</label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->merge(['class' => 'block w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 focus:border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-100']) }}
    >

    @error($name)
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>