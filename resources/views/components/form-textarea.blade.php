@props([
    'name',
    'label',
    'value' => ''
])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>

    <textarea
        name="{{ $name }}"
        id="{{ $name }}"
        rows="4"
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>