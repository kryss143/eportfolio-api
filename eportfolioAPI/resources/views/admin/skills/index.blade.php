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
        @php
            $skillIcon = function (string $skill): string {
                $s = strtolower($skill);
                return match (true) {
                    str_contains($s, 'laravel'), str_contains($s, 'php') => '<path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5" />',
                    str_contains($s, 'javascript'), str_contains($s, 'typescript'), str_contains($s, 'js') => '<path stroke-linecap="round" stroke-linejoin="round" d="M14.25 9.75 16.5 12l-2.25 2.25m-4.5 0L7.5 12l2.25-2.25M6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25Z" />',
                    str_contains($s, 'sql'), str_contains($s, 'database'), str_contains($s, 'mongo'), str_contains($s, 'redis') => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 5.625c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />',
                    str_contains($s, 'docker'), str_contains($s, 'git'), str_contains($s, 'aws'), str_contains($s, 'linux') => '<path stroke-linecap="round" stroke-linejoin="round" d="M5.25 14.25h13.5m-13.5 0a3 3 0 0 1-3-3m3 3a3 3 0 1 0 0 6h13.5a3 3 0 1 0 0-6m-16.5-3a3 3 0 0 1 3-3h13.5a3 3 0 0 1 3 3m-19.5 0a4.5 4.5 0 0 1 .9-2.7L5.737 5.1a3.375 3.375 0 0 1 2.7-1.35h7.126c1.062 0 2.062.5 2.7 1.35l2.587 3.45a4.5 4.5 0 0 1 .9 2.7" />',
                    str_contains($s, 'auth'), str_contains($s, 'jwt'), str_contains($s, 'oauth'), str_contains($s, 'security') => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />',
                    str_contains($s, 'api'), str_contains($s, 'rest'), str_contains($s, 'mvc'), str_contains($s, 'architecture') => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.429 9.75 2.25 12l4.179 2.25m0-4.5 5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0 4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0-5.571 3-5.571-3" />',
                    str_contains($s, 'ai'), str_contains($s, 'gpt'), str_contains($s, 'copilot'), str_contains($s, 'claude') => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z" />',
                    str_contains($s, 'test'), str_contains($s, 'tdd'), str_contains($s, 'ci') => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />',
                    default => '<path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />',
                };
            };
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach (['proficient' => 'Proficient', 'familiar' => 'Familiar', 'authentication' => 'Authentication', 'architecture' => 'Architecture', 'toolsPlatforms' => 'Tools & Platforms', 'practices' => 'Practices', 'ai' => 'AI Tools'] as $category => $label)
                @if (count($skills->{$category} ?? []) > 0)
                    <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-200 mb-3">{{ $label }}</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($skills->{$category} as $skill)
                                <span class="inline-flex items-center gap-2 px-3 py-1 bg-gray-100 text-gray-800 text-sm rounded-full dark:bg-gray-700 dark:text-gray-300">
                                    <svg class="size-4 shrink-0 text-indigo-500 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">{!! $skillIcon($skill) !!}</svg>
                                    {{ $skill }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-8 text-center">
            <p class="text-sm text-gray-400 mb-2">No skills are published yet.</p>
            <a href="{{ route('admin.skills.edit') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">Set up skills</a>
        </div>
    @endif
</div>
@endsection