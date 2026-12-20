@props(['action'])

<form action="{{ $action }}" method="POST" class="inline"
      onsubmit="return confirm('Are you sure you want to delete this item?')">
    @csrf
    @method('DELETE')

    <button type="submit" class="inline-flex cursor-pointer items-center rounded-md bg-red-700 px-3 py-2 text-sm font-medium text-white hover:bg-red-800">Delete</button>
</form>