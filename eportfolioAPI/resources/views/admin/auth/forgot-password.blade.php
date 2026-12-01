<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>Forgot password — {{ config('app.name', 'EPortfolio') }} Admin</title>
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
    <div class="w-full max-w-sm">
        <div class="text-center mb-8">
            <div class="w-12 h-12 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-bold text-xl mx-auto mb-4">EP</div>
            <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Forgot password</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                @if (($step ?? 1) === 1)
                    Enter your email to look up your security questions
                @else
                    Answer your security questions to reset your password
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
                <div class="mb-4 p-3 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 text-sm">
                    <p>{{ session('status') }}</p>
                </div>
            @endif

            @if (($step ?? 1) === 1)
                <form method="POST" action="{{ route('admin.password.email') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Continue
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.password.reset') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">
                    <input type="hidden" name="signed" value="{{ $signed }}">
                    <input type="hidden" name="expires" value="{{ $expires }}">

                    @foreach ($prompts as $i => $p)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ $p['text'] }}</label>
                            <input type="text" name="answers[{{ $i }}]" required autocomplete="off"
                                class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    @endforeach

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">New password</label>
                        <input type="password" id="password" name="password" required autocomplete="new-password"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm new password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Reset password
                    </button>
                </form>
            @endif

            <div class="mt-4 text-center">
                <a href="{{ route('admin.login') }}" class="text-sm text-indigo-600 dark:text-indigo-400 underline">Back to sign in</a>
            </div>
        </div>
    </div>
</body>
</html>
