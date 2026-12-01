@extends('admin.layouts.app')

@section('title', 'Profile')

@section('content')
<div x-data="{ editing: {{ $errors->any() ? 'true' : 'false' }} }" class="max-w-2xl space-y-6">
    <div>
        <h1 class="text-xl font-semibold">Profile</h1>
        <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Manage your account details and password.</p>
    </div>

    {{-- ID card --}}
    <div class="flex items-center gap-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <div class="shrink-0">
            @php
                $avatarPath = $user->avatar ?? $user->photo ?? $user->image ?? $user->profile_photo ?? $user->profile_image ?? $user->avatar_path;
            @endphp
            @if ($avatarPath)
                <img src="{{ $avatarPath }}" alt="Profile photo"
                    class="h-24 w-24 rounded-full object-cover border border-gray-200 dark:border-gray-700">
            @else
                <span class="flex h-24 w-24 items-center justify-center rounded-full bg-indigo-100 text-2xl font-semibold text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300 border border-gray-200 dark:border-gray-700">
                    {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                </span>
            @endif
        </div>

        <div class="min-w-0 flex-1">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $user->name }}</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
            <span class="mt-2 inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300">Admin</span>
        </div>

        <button type="button" @click="editing = !editing"
            class="inline-flex h-9 items-center rounded-lg border border-gray-200 bg-white px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
            Edit
        </button>
    </div>

    {{-- Edit form (hidden by default) --}}
    <div x-show="editing" x-cloak class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-5" id="profile-form">
            @csrf
            @method('PUT')
            <input type="file" id="avatar" name="avatar" accept="image/*" class="hidden"
                @error('avatar') aria-invalid="true" aria-describedby="avatar-error" @enderror>

            @if ($errors->any())
                <div role="alert" class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @error('avatar')
                <p id="avatar-error" class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror

            @php
                $avatarPath = $user->avatar ?? $user->photo ?? $user->image ?? $user->profile_photo ?? $user->profile_image ?? $user->avatar_path;
            @endphp
            <div class="flex items-center gap-4">
                <label for="avatar" class="group relative block h-16 w-16 cursor-pointer">
                    @if ($avatarPath)
                        <img src="{{ $avatarPath }}" alt="Profile photo"
                            class="h-16 w-16 rounded-full object-cover border border-gray-200 dark:border-gray-700">
                    @else
                        <span class="flex h-16 w-16 items-center justify-center rounded-full bg-indigo-100 text-lg font-semibold text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300 border border-gray-200 dark:border-gray-700">
                            {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                        </span>
                    @endif
                    <span class="absolute inset-0 flex items-center justify-center rounded-full bg-black/50 text-xs font-medium text-white opacity-0 transition-opacity group-hover:opacity-100">
                        Change
                    </span>
                </label>
                <p class="text-xs text-gray-500 dark:text-gray-400">Hover to upload</p>
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div class="border-t border-gray-200 dark:border-gray-800 pt-5">
                <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-3">Change password</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Leave blank to keep your current password.</p>

                <div class="space-y-4">
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Current password</label>
                        <input type="password" id="current_password" name="current_password" autocomplete="current-password"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">New password</label>
                        <input type="password" id="password" name="password" autocomplete="new-password"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm new password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="inline-flex h-9 items-center rounded-lg bg-indigo-600 px-4 text-sm font-medium text-white hover:bg-indigo-700">
                    Save
                </button>
                <button type="button" @click="editing = false" class="text-sm text-gray-500 hover:underline dark:text-gray-400">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('avatar')?.addEventListener('change', function () {
        if (this.files && this.files.length) {
            document.getElementById('profile-form').submit();
        }
    });
</script>
@endsection