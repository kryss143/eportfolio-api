@props([
    'name',
    'id' => null,
    'model' => null,
    'open' => null,
    'value' => '',
    'options' => [],
    'required' => false,
])

@php
    $id = $id ?: $name;
    $model = $model ?: $name;
    $open = $open ?: $name.'Open';

    $map = collect($options)->toArray();
    if (array_is_list($map)) {
        $map = array_combine($map, $map) ?: [];
    }
    $firstLabel = array_values($map)[0] ?? '';
    $selectedLabel = $map[$value] ?? $firstLabel;
@endphp

<div>
    <input type="hidden" id="{{ $id }}" name="{{ $name }}" x-model="{{ $model }}" @if($required) required @endif>

    <div class="relative">
        <button type="button" id="{{ $id }}-button"
            @click="{{ $open }} = !{{ $open }}"
            class="group relative flex w-full items-center justify-between rounded-lg border border-gray-300 bg-white pl-3 pr-12 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white @error($name) border-red-500 dark:border-red-500 @enderror"
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
            <span class="text-gray-900 transition-colors duration-150 hover:text-indigo-500 dark:text-white dark:hover:text-indigo-400"
                x-text="({{ \Illuminate\Support\Js::from($map) }})[{{ $model }}] ?? @js($firstLabel)">
                {{ $selectedLabel }}
            </span>
            <span class="absolute top-1/2 flex h-4 w-6 -translate-y-1/2 items-center justify-center rounded bg-transparent text-gray-500 transition-all duration-150 group-hover:scale-125 group-hover:bg-transparent group-hover:text-indigo-500 dark:bg-transparent dark:text-gray-400 dark:group-hover:bg-transparent dark:group-hover:text-indigo-400" style="right: 5px;">
                <svg class="size-4 shrink-0 transition-all duration-150 dark:text-gray-400" :class="{{ $open }} ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </span>
        </button>

        <div x-show="{{ $open }}" x-cloak x-transition @click.outside="{{ $open }} = false"
            class="absolute z-10 mt-1 w-full overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg dark:border-gray-600 dark:bg-gray-700">
            @foreach($map as $optValue => $optLabel)
                <button type="button" @click="{{ $model }} = @js((string) $optValue); {{ $open }} = false"
                    class="flex w-full items-center px-3 py-2 text-sm transition-colors"
                    :class="{{ $model }} === @js((string) $optValue) ? 'font-medium text-indigo-500 dark:text-indigo-400' : 'text-gray-900 hover:bg-gray-100 hover:text-indigo-500 dark:text-gray-100 dark:hover:bg-gray-600 dark:hover:text-indigo-400'">
                    {{ $optLabel }}
                </button>
            @endforeach
        </div>
    </div>

    @error($name)
        <p id="{{ $name }}-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>