<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>Security questions — {{ config('app.name', 'EPortfolio') }} Admin</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <script>
        if (localStorage.getItem('darkMode') === 'true' ||
            (localStorage.getItem('darkMode') === null && matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        {{ Vite::fonts() }}
        @vite(['resources/css/admin.css'])
    @endif
</head>
<body class="min-h-screen bg-gray-100 dark:bg-gray-950 flex items-center justify-center p-4 font-sans text-gray-900 antialiased dark:text-gray-100">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-12 h-12 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-bold text-xl mx-auto mb-4">EP</div>
            <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Security questions</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                @if ($enrolled)
                    Update your security questions (current password required)
                @else
                    Set up 3 security questions to enable password recovery
                @endif
            </p>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm">
            @if ($errors->any())
                <div role="alert" tabindex="-1" class="mb-4 p-3 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (session('status'))
                <div class="mb-4 p-3 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-red-800 text-green-700 dark:text-green-300 text-sm">
                    <p>{{ session('status') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.security-questions.store') }}" class="space-y-4">
                @csrf

                @if ($enrolled)
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Current password</label>
                        <input type="password" id="current_password" name="current_password" required autocomplete="current-password"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                @endif

                @for ($i = 0; $i < $required; $i++)
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Question {{ $i + 1 }}</label>
                        <select name="questions[{{ $i }}][key]" required
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Select a question</option>
                            @foreach ($questions as $key => $text)
                                <option value="{{ $key }}" @selected(($selected[$i] ?? '') === $key)>{{ $text }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="questions[{{ $i }}][answer]" placeholder="Your answer" required autocomplete="off"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                @endfor

                <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Save
                </button>
            </form>

            @if ($enrolled)
                <div class="mt-4 text-center">
                    <a href="{{ route('admin.dashboard') }}" class="text-sm text-indigo-600 dark:text-indigo-400 underline">Back to dashboard</a>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
