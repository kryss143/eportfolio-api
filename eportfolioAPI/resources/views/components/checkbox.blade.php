@props([
    'name',
    'id' => null,
    'value' => '1',
    'checked' => false,
    'label' => '',
    'labelClass' => 'text-sm text-gray-700 dark:text-gray-300',
])

@php
    $id = $id ?: $name;
@endphp

<label for="{{ $id }}" class="flex items-center gap-2 cursor-pointer">
    <span class="relative inline-flex shrink-0">
        <input
            type="checkbox"
            id="{{ $id }}"
            name="{{ $name }}"
            value="{{ $value }}"
            @checked($checked)
            {{ $attributes->merge(['class' => 'peer appearance-none h-4 w-4 rounded border border-gray-300 dark:border-gray-600 bg-transparent checked:bg-indigo-600 checked:border-indigo-600 focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-400']) }}
        >
        <svg class="pointer-events-none absolute inset-0 m-auto h-3.5 w-3.5 text-white opacity-0 peer-checked:opacity-100" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
            <path d="M12.207 4.793a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0l-2-2a1 1 0 011.414-1.414L6.5 9.086l4.293-4.293a1 1 0 011.414 0z" />
        </svg>
    </span>
    <span class="{{ $labelClass }}">{{ $label }}</span>
</label>