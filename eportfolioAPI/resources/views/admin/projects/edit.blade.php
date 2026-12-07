@extends('admin.layouts.app')

@section('title', 'Edit: ' . $project->title)

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Edit Project</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Updating: {{ $project->title }}</p>
    </div>

    @if ($errors->any())
        <div role="alert" tabindex="-1" data-error-summary class="mb-4 p-3 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-5 space-y-4">
            <h2 class="text-sm font-semibold border-b border-gray-200 dark:border-gray-700 pb-2">Basic Information</h2>

            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title</label>
                <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" required
                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
                @error('title')
                    <p id="title-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                <textarea id="description" name="description" rows="3" required
                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description', $project->description) }}</textarea>
                    @error('description')
                        <p id="description-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
            </div>

            <div>
                <label for="outcome" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Outcome</label>
                <textarea id="outcome" name="outcome" rows="2" required
                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('outcome') aria-invalid="true" aria-describedby="outcome-error" @enderror>{{ old('outcome', $project->outcome) }}</textarea>
                    @error('outcome')
                        <p id="outcome-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @php
                    // status is a ProjectStatus enum via the model cast.
                    $currentStatus = $project->status instanceof \App\Enums\ProjectStatus
                        ? $project->status->value
                        : $project->status;
                @endphp
                <div x-data="{ status: @js(old('status', $currentStatus)), statusOpen: false }">
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    <x-dropdown name="status" id="status" model="status" open="statusOpen" :value="old('status', $currentStatus)" :options="['built' => 'Built', 'in-progress' => 'In Progress']" required />
                </div>
                <div>
                    <p class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1" aria-hidden="true">&nbsp;</p>
                    <div class="flex items-center h-[38px]">
                        <x-checkbox name="featured" :checked="(bool) old('featured', $project->featured)" label="Featured project" />
                    </div>
                </div>
                <div x-data="{ priority: @js(old('priority', $project->priority ?? 0)), priorityOpen: false }">
                    <label for="priority" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Homepage Priority</label>
                    <x-number-input name="priority" id="priority" model="priority" :value="old('priority', $project->priority ?? 0)" min="0" />
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Lower numbers appear first on the homepage. Leave blank for no priority.</p>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-5 space-y-4">
            <h2 class="text-sm font-semibold border-b border-gray-200 dark:border-gray-700 pb-2">Links & Media</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="githubLink" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">GitHub URL</label>
                    <input type="url" id="githubLink" name="githubLink" value="{{ old('githubLink', $project->githubLink) }}"
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('githubLink') aria-invalid="true" aria-describedby="githubLink-error" @enderror>
                    @error('githubLink')
                        <p id="githubLink-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="demoLink" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Demo URL</label>
                    <input type="url" id="demoLink" name="demoLink" value="{{ old('demoLink', $project->demoLink) }}"
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('demoLink') aria-invalid="true" aria-describedby="demoLink-error" @enderror>
                    @error('demoLink')
                        <p id="demoLink-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-4">
                <label for="image" class="group relative block w-16 h-16 cursor-pointer">
                    @if ($project->image)
                        @if (str_starts_with((string) $project->image, 'data:') || str_starts_with((string) $project->image, 'http'))
                            <img id="image-preview" src="{{ $project->image }}" alt="Current image" class="w-16 h-16 rounded-lg object-cover border border-gray-200 dark:border-gray-700">
                        @else
                            <img id="image-preview" src="{{ Storage::disk('public')->url($project->image) }}" alt="Current image" class="w-16 h-16 rounded-lg object-cover border border-gray-200 dark:border-gray-700">
                        @endif
                    @else
                        <span id="image-placeholder" class="flex w-16 h-16 items-center justify-center rounded-lg bg-gray-100 text-xs font-medium text-gray-500 dark:bg-gray-800 dark:text-gray-400 border border-gray-200 dark:border-gray-700">
                            No image
                        </span>
                        <img id="image-preview" src="" alt="Selected image" class="hidden w-16 h-16 rounded-lg object-cover border border-gray-200 dark:border-gray-700">
                    @endif
                    <span class="absolute inset-0 flex items-center justify-center rounded-lg bg-black/50 text-xs font-medium text-white opacity-0 transition-opacity group-hover:opacity-100">
                        Change
                    </span>
                </label>
                <div class="min-w-0">
                    <p id="image-name" class="text-sm font-medium truncate">{{ $project->image ? 'Current image' : 'Project image' }}</p>
                    <p id="image-meta" class="text-xs text-gray-500 dark:text-gray-400">Hover to upload</p>
                </div>
            </div>

            <input type="file" id="image" name="image" accept="image/*" class="hidden"
                @error('image') aria-invalid="true" aria-describedby="image-error" @enderror>
            @error('image')
                <p id="image-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-5 space-y-4">
            <h2 class="text-sm font-semibold border-b border-gray-200 dark:border-gray-700 pb-2">Technologies & Metrics</h2>

            <fieldset x-data="{ technologies: {{ Js::from(old('technologies', $project->technologies ?: [''])) }} }">
                <legend class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Technologies</legend>
                <div class="space-y-2">
                    <template x-for="(tech, index) in technologies" :key="index">
                        <div class="flex items-start gap-2">
                            <input type="text" :name="'technologies[' + index + ']'" x-model="technologies[index]" :required="index === 0"
                                :aria-label="'Technology ' + (index + 1)"
                                placeholder="Technology name"
                                class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                            <button type="button" @click="technologies.splice(index, 1)" x-show="technologies.length > 1"
                                class="mt-1 shrink-0 rounded-lg p-2 text-gray-500 dark:text-gray-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-500/10" aria-label="Remove technology">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                    </template>
                </div>
                <button type="button" @click="technologies.push('')" aria-label="Add another technology"
                    class="mt-2 inline-flex items-center gap-1 text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Add technology
                </button>
            </fieldset>

            <fieldset x-data="{ metrics: {{ Js::from(old('metrics', $project->metrics ?: [''])) }} }">
                <legend class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Metrics</legend>
                <div class="space-y-2">
                    <template x-for="(metric, index) in metrics" :key="index">
                        <div class="flex items-start gap-2">
                            <input type="text" :name="'metrics[' + index + ']'" x-model="metrics[index]" :required="index === 0"
                                :aria-label="'Metric ' + (index + 1)"
                                placeholder="Key metric or highlight"
                                class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                            <button type="button" @click="metrics.splice(index, 1)" x-show="metrics.length > 1"
                                class="mt-1 shrink-0 rounded-lg p-2 text-gray-500 dark:text-gray-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-500/10" aria-label="Remove metric">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                    </template>
                </div>
                <button type="button" @click="metrics.push('')" aria-label="Add another metric"
                    class="mt-2 inline-flex items-center gap-1 text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Add metric
                </button>
            </fieldset>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</a>
            <button type="submit" form="delete-form" class="px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg">Delete</button>
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Save changes</button>
        </div>
    </form>

    <form id="delete-form" method="POST" action="{{ route('admin.projects.destroy', $project) }}" data-confirm="Delete this project permanently?">
        @csrf
        @method('DELETE')
    </form>
</div>

<script>
    (function () {
        const input = document.getElementById('image');
        const preview = document.getElementById('image-preview');
        const placeholder = document.getElementById('image-placeholder');
        const nameEl = document.getElementById('image-name');
        const metaEl = document.getElementById('image-meta');
        if (!input) return;
        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;
            if (preview) {
                const url = URL.createObjectURL(file);
                preview.src = url;
                preview.classList.remove('hidden');
            }
            if (placeholder) {
                placeholder.classList.add('hidden');
            }
            if (nameEl) {
                nameEl.textContent = file.name;
            }
            if (metaEl) {
                const kb = Math.round(file.size / 1024);
                metaEl.textContent = (file.type || 'image') + ' · ' + kb + ' KB';
            }
        });
    })();
</script>
@endsection
