@extends('admin.layouts.app')
@section('title', 'Edit: ' . $blog->title)
@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Edit Blog Post</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Updating: {{ $blog->title }}</p>
    </div>

    @if ($errors->any())
        <div role="alert" tabindex="-1" data-error-summary class="mb-4 p-3 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 text-sm">
            <ul class="list-disc list-inside">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form id="edit-form" method="POST" action="{{ route('admin.blogs.update', $blog) }}" class="space-y-5">
        @csrf
        @method('PUT')
        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-5 space-y-4">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title</label>
                <input type="text" id="title" name="title" value="{{ old('title', $blog->title) }}" required
                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
                @error('title')
                    <p id="title-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Slug</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $blog->slug) }}" required
                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('slug') aria-invalid="true" aria-describedby="slug-error" @enderror>
                @error('slug')
                    <p id="slug-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="excerpt" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Excerpt</label>
                <textarea id="excerpt" name="excerpt" rows="2" required
                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('excerpt') aria-invalid="true" aria-describedby="excerpt-error" @enderror>{{ old('excerpt', $blog->excerpt) }}</textarea>
                    @error('excerpt')
                        <p id="excerpt-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Publish Date</label>
                    <input type="date" id="date" name="date" value="{{ old('date', $blog->date ? \Carbon\Carbon::parse($blog->date)->format('Y-m-d') : '') }}"
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('date') aria-invalid="true" aria-describedby="date-error" @enderror>
                    @error('date')
                        <p id="date-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="readTime" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Read Time</label>
                    <input type="text" id="readTime" name="readTime" value="{{ old('readTime', $blog->readTime) }}" required
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" @error('readTime') aria-invalid="true" aria-describedby="readTime-error" @enderror>
                    @error('readTime')
                        <p id="readTime-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Content (HTML)</label>
                <textarea id="content" name="content" rows="15" required
                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white font-mono focus:ring-2 focus:ring-indigo-500" @error('content') aria-invalid="true" aria-describedby="content-error" @enderror>{{ old('content', $blog->content) }}</textarea>
                    @error('content')
                        <p id="content-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
            </div>
        </div>
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.blogs.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</a>
            <button type="button" onclick="if (confirm('Delete this post?')) { document.getElementById('delete-form').submit(); }" class="px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg">Delete</button>
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Save changes</button>
        </div>
    </form>

    <form id="delete-form" method="POST" action="{{ route('admin.blogs.destroy', $blog) }}">
        @csrf @method('DELETE')
    </form>
</div>
@endsection
