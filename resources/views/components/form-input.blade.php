@props([
    'name',
    'label',
    'type' => 'text',
    'value' => ''
])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes }}
    >

    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>