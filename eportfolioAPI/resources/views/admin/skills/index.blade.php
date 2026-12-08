@extends('admin.layouts.app')
@section('title', 'Skills')
@section('content')
<div class="space-y-4">
    <div class="flex items-end justify-between gap-4 flex-wrap">
        <div>
            <h1 class="text-xl font-semibold">Skills</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Skill categories for your portfolio.</p>
        </div>
        <a href="{{ route('admin.skills.edit') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125" /></svg>
            Edit skills
        </a>
    </div>

    @if ($skills)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach (['proficient' => 'Proficient', 'familiar' => 'Familiar', 'authentication' => 'Authentication', 'architecture' => 'Architecture', 'toolsPlatforms' => 'Tools & Platforms', 'practices' => 'Practices', 'ai' => 'AI'] as $category => $label)
                <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
                    <h3 class="text-sm font-semibold mb-3">{{ $label }}</h3>
                    <div class="flex flex-wrap gap-1.5">
                        @php
                        $skillIcon = function (string $skill): string {
                            $s = strtolower($skill);
                            return match (true) {
                                str_contains($s, 'laravel'), str_contains($s, 'php') => '<path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5" />',
                                default => '<path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />',
                            };
                        };
                    @endphp
                    @foreach ($skills->$category as $skill)
                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded text-xs">
                                <svg class="size-3 shrink-0 text-indigo-500 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">{!! $skillIcon($skill) !!}</svg>
                                {{ $skill }}
                            </span>
                        @endforeach
                        @if (count($skills->$category ?? []) === 0)
                            <span class="text-xs text-gray-500 dark:text-gray-400">No skills in this category.</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-8 text-center">
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">No skills configured yet.</p>
            <a href="{{ route('admin.skills.edit') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">Set up skills</a>
        </div>
    @endif
</div>
@endsection
