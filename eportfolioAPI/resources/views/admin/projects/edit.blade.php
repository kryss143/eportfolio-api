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
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    @php
                        // status is a ProjectStatus enum via the model cast.
                        $currentStatus = $project->status instanceof \App\Enums\ProjectStatus
                            ? $project->status->value
                            : $project->status;
                    @endphp
                    <select id="status" name="status" required
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('status') aria-invalid="true" aria-describedby="status-error" @enderror>
                        <option value="built" {{ old('status', $currentStatus) === 'built' ? 'selected' : '' }}>Built</option>
                        <option value="in-progress" {{ old('status', $currentStatus) === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                    </select>
                    @error('status')
                        <p id="status-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-end">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="featured" value="1" {{ old('featured', $project->featured) ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Featured project</span>
                    </label>
                </div>
                <div>
                    <label for="priority" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Homepage Priority</label>
                    <input type="number" id="priority" name="priority" value="{{ old('priority', $project->priority ?? 0) }}" min="0"
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('priority') aria-invalid="true" aria-describedby="priority-error" @enderror>
                    @error('priority')
                        <p id="priority-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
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
                        <img src="{{ Storage::disk('public')->url($project->image) }}" alt="Current image" class="w-16 h-16 rounded-lg object-cover border border-gray-200 dark:border-gray-700">
                    @else
                        <span class="flex w-16 h-16 items-center justify-center rounded-lg bg-gray-100 text-xs font-medium text-gray-500 dark:bg-gray-800 dark:text-gray-400 border border-gray-200 dark:border-gray-700">
                            No image
                        </span>
                    @endif
                    <span class="absolute inset-0 flex items-center justify-center rounded-lg bg-black/50 text-xs font-medium text-white opacity-0 transition-opacity group-hover:opacity-100">
                        Change
                    </span>
                </label>
                <div>
                    <p class="text-sm font-medium">{{ $project->image ? 'Current image' : 'Project image' }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Hover to upload</p>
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

            <fieldset>
                <legend class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Technologies</legend>
                <div class="space-y-2">
                    @foreach (old('technologies', $project->technologies ?? []) as $i => $tech)
                        <input type="text" name="technologies[]" value="{{ $tech }}" {{ $i === 0 ? 'required' : '' }}
                            aria-label="Technology {{ $i + 1 }}"
                            placeholder="Technology name"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    @endforeach
                    @if (count(old('technologies', $project->technologies ?? [])) === 0)
                        <input type="text" name="technologies[]" required aria-label="Technology 1" placeholder="e.g. React"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    @endif
                </div>
            </fieldset>

            <fieldset>
                <legend class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Metrics</legend>
                <div class="space-y-2">
                    @foreach (old('metrics', $project->metrics ?? []) as $i => $metric)
                        <input type="text" name="metrics[]" value="{{ $metric }}" {{ $i === 0 ? 'required' : '' }}
                            aria-label="Metric {{ $i + 1 }}"
                            placeholder="Key metric or highlight"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    @endforeach
                    @if (count(old('metrics', $project->metrics ?? [])) === 0)
                        <input type="text" name="metrics[]" required aria-label="Metric 1" placeholder="e.g. Full CRUD across 3 entity types"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    @endif
                </div>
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
@endsection
