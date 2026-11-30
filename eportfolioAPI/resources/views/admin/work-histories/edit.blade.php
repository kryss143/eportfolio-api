@extends('admin.layouts.app')

@section('title', 'Edit Work History Entry')

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Edit Work History Entry</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Update this work history record.</p>
    </div>

    @if ($errors->any())
        <div role="alert" tabindex="-1" data-error-summary class="mb-4 p-3 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 text-sm">
            <ul class="list-disc list-inside">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.work-histories.update', $workHistory) }}" class="space-y-5">
        @csrf
        @method('PUT')
        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-5 space-y-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $workHistory->title) }}" required
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
                    @error('title')
                        <p id="title-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="org" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Organization <span class="text-red-500">*</span></label>
                    <input type="text" id="org" name="org" value="{{ old('org', $workHistory->org) }}" required
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('org') aria-invalid="true" aria-describedby="org-error" @enderror>
                    @error('org')
                        <p id="org-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date <span class="text-red-500">*</span></label>
                    <input type="text" id="date" name="date" value="{{ old('date', $workHistory->date) }}" required placeholder="e.g. Jan 2024 - Present"
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('date') aria-invalid="true" aria-describedby="date-error" @enderror>
                    @error('date')
                        <p id="date-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Location <span class="text-red-500">*</span></label>
                    <input type="text" id="location" name="location" value="{{ old('location', $workHistory->location) }}" required
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('location') aria-invalid="true" aria-describedby="location-error" @enderror>
                    @error('location')
                        <p id="location-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="icon" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Icon <span class="text-red-500">*</span></label>
                    <input type="text" id="icon" name="icon" value="{{ old('icon', $workHistory->icon) }}" required placeholder="e.g. briefcase"
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('icon') aria-invalid="true" aria-describedby="icon-error" @enderror>
                    @error('icon')
                        <p id="icon-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">WorkHistoryIconName value from eportfolio app.</p>
                </div>
                <div>
                    <label for="orgIcon" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Org Icon <span class="text-red-500">*</span></label>
                    <input type="text" id="orgIcon" name="orgIcon" value="{{ old('orgIcon', $workHistory->orgIcon) }}" required placeholder="e.g. building"
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('orgIcon') aria-invalid="true" aria-describedby="orgIcon-error" @enderror>
                    @error('orgIcon')
                        <p id="orgIcon-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">OrgIconType value from eportfolio app.</p>
                </div>
            </div>

            <fieldset x-data="{ bullets: {{ Js::from(old('bullets', $workHistory->bullets ?? [''])) }} }">
                <legend class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bullets <span class="text-red-500">*</span></legend>
                <div class="space-y-2">
                    <template x-for="(bullet, index) in bullets" :key="index">
                        <div class="flex items-start gap-2">
                            <textarea :name="'bullets[' + index + ']'" :aria-label="'Bullet ' + (index + 1)" x-model="bullets[index]" rows="2" required
                                class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500"
                                placeholder="Describe an accomplishment or responsibility"></textarea>
                            <button type="button" @click="bullets.splice(index, 1)" x-show="bullets.length > 1"
                                class="mt-1 shrink-0 rounded-lg p-2 text-gray-500 dark:text-gray-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-500/10" aria-label="Remove bullet">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                    </template>
                </div>
                <button type="button" @click="bullets.push('')"
                    class="mt-2 inline-flex items-center gap-1 text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Add bullet
                </button>
            </fieldset>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.work-histories.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Save changes</button>
        </div>
    </form>

    <div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-6">
        <h2 class="text-sm font-medium text-red-600 dark:text-red-400">Delete entry</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">This permanently removes the work history entry.</p>
        <form method="POST" action="{{ route('admin.work-histories.destroy', $workHistory) }}" class="mt-3" onsubmit="return confirm('Delete this work history entry?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg">Delete entry</button>
        </form>
    </div>
</div>
@endsection
