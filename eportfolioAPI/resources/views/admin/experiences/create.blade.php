@extends('admin.layouts.app')

@section('title', 'Add Experience')

@section('content')
<div class="max-w-lg">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Add Experience</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Create an experience summary entry.</p>
    </div>

    @if ($errors->any())
        <div role="alert" tabindex="-1" data-error-summary class="mb-4 p-3 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 text-sm">
            <ul class="list-disc list-inside">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.experiences.store') }}" class="space-y-5">
        @csrf
        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-5 space-y-4">
            <div>
                <label for="position" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Position <span class="text-red-500">*</span></label>
                <input type="text" id="position" name="position" value="{{ old('position') }}" required
                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('position') aria-invalid="true" aria-describedby="position-error" @enderror>
                @error('position')
                    <p id="position-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label for="yearsOfExperience" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Years <span class="text-red-500">*</span></label>
                    <input type="number" id="yearsOfExperience" name="yearsOfExperience" value="{{ old('yearsOfExperience') }}" min="0" required
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('yearsOfExperience') aria-invalid="true" aria-describedby="yearsOfExperience-error" @enderror>
                    @error('yearsOfExperience')
                        <p id="yearsOfExperience-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="soloProjects" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Solo <span class="text-red-500">*</span></label>
                    <input type="number" id="soloProjects" name="soloProjects" value="{{ old('soloProjects') }}" min="0" required
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('soloProjects') aria-invalid="true" aria-describedby="soloProjects-error" @enderror>
                    @error('soloProjects')
                        <p id="soloProjects-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="collabProjects" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Collab <span class="text-red-500">*</span></label>
                    <input type="number" id="collabProjects" name="collabProjects" value="{{ old('collabProjects') }}" min="0" required
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('collabProjects') aria-invalid="true" aria-describedby="collabProjects-error" @enderror>
                    @error('collabProjects')
                        <p id="collabProjects-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.experiences.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Create experience</button>
        </div>
    </form>
</div>
@endsection
