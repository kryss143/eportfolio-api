@props([
    'name',
    'id' => null,
    'model' => null,
    'value' => '',
    'min' => null,
    'max' => null,
    'step' => 1,
    'required' => false,
    'placeholder' => null,
])

@php
    $id = $id ?: $name;
    $model = $model ?: $name;
    $min = $min === null ? 0 : $min;
    $max = $max === null ? null : $max;
@endphp

<div class="relative w-full rounded-lg border border-gray-300 bg-white text-sm focus-within:ring-2 focus-within:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 @error($name) border-red-500 dark:border-red-500 @enderror">
    <input type="number" id="{{ $id }}" name="{{ $name }}" min="{{ $min }}" @if($max !== null) max="{{ $max }}" @endif step="{{ $step }}"
        x-model="{{ $model }}"
        value="{{ old($name, $value) }}"
        @if($placeholder) placeholder="{{ $placeholder }}" @endif
        style="-moz-appearance:textfield;"
        class="w-full appearance-none rounded-lg border-0 bg-transparent px-3 py-2 pr-16 text-sm text-gray-900 focus:outline-none focus:ring-0 dark:text-white [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror @if($required) required @endif>
    <div class="absolute top-1/2 flex -translate-y-1/2 flex-col rounded-md" style="right: 5px;">
        <button type="button" tabindex="-1" @click="{{ $model }} = Math.min({{ $max === null ? 'Infinity' : (int) $max }}, ({{ $model }} === null || {{ $model }} === '' ? 0 : Number({{ $model }})) + {{ (int) $step }})" class="flex h-4 w-6 items-center justify-center rounded bg-transparent text-gray-500 transition-all duration-150 hover:scale-125 hover:bg-transparent hover:text-indigo-500 dark:bg-transparent dark:text-gray-400 dark:hover:bg-transparent dark:hover:text-indigo-500" aria-label="Increase value">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" /></svg>
        </button>
        <button type="button" tabindex="-1" @click="{{ $model }} = Math.max({{ (int) $min }}, ({{ $model }} === null || {{ $model }} === '' ? 0 : Number({{ $model }})) - {{ (int) $step }})" class="flex h-4 w-6 items-center justify-center rounded bg-transparent text-gray-500 transition-all duration-150 hover:scale-125 hover:bg-transparent hover:text-indigo-500 dark:bg-transparent dark:text-gray-400 dark:hover:bg-transparent dark:hover:text-indigo-500" aria-label="Decrease value">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
        </button>
    </div>
</div>
@error($name)
    <p id="{{ $name }}-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
@enderror