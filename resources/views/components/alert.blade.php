@props(['type' => 'success'])

@if (session($type))
    <div class="mb-4 rounded border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-900">
        {{ session($type) }}
    </div>
@endif