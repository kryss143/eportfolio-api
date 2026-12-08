<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kryss — Full-Stack Developer Portfolio</title>
    <meta name="description" content="Full-stack developer portfolio showcasing projects, skills, and blog posts.">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        {{-- Injects the generated font-face rules and preloads for Instrument Sans.
             Without this the family is declared in the theme but never served, so
             every page silently fell back to the system sans. --}}
        {{ Vite::fonts() }}
        @vite(['resources/css/app.css', 'resources/css/landing.css'])
    @endif
</head>
<body class="bg-gray-950 text-gray-100 antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[70] focus:rounded-lg focus:bg-indigo-600 focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white">Skip to content</a>

    {{-- Nav --}}
    <nav class="fixed top-0 w-full z-50 bg-gray-950/80 backdrop-blur-md border-b border-gray-800/50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 min-h-14 py-2 sm:py-0 flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
            <a href="#" class="font-bold text-lg">Kryss<span class="text-indigo-400">.</span></a>
            <div class="flex items-center gap-2 sm:gap-6 text-sm text-gray-400">
                <a href="#projects" class="hidden sm:inline hover:text-white transition-colors">Projects</a>
                <a href="#skills" class="hidden sm:inline hover:text-white transition-colors">Skills</a>
                <a href="#blog" class="hidden sm:inline hover:text-white transition-colors">Blog</a>
                <a href="{{ route('admin.login') }}" class="px-3 py-1.5 border border-gray-700 rounded-lg hover:border-indigo-400 hover:text-indigo-400 transition-colors text-xs">Admin</a>
                <button type="button" id="mobile-nav-toggle" class="sm:hidden inline-flex size-11 items-center justify-center rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white transition-colors" aria-expanded="false" aria-controls="mobile-nav" aria-label="Open menu">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                </button>
            </div>
        </div>
        <div id="mobile-nav" class="hidden sm:hidden border-t border-gray-800/50 bg-gray-950/95 backdrop-blur-md">
            <div class="max-w-6xl mx-auto px-4 py-3 flex flex-col gap-1 text-sm text-gray-400">
                <a href="#projects" class="rounded-lg px-3 py-2 hover:bg-gray-800 hover:text-white transition-colors">Projects</a>
                <a href="#skills" class="rounded-lg px-3 py-2 hover:bg-gray-800 hover:text-white transition-colors">Skills</a>
                <a href="#blog" class="rounded-lg px-3 py-2 hover:bg-gray-800 hover:text-white transition-colors">Blog</a>
            </div>
        </div>
    </nav>

    <main id="main">

    {{-- Hero --}}
    <section class="min-h-screen flex items-center justify-center px-6 pt-14">
        <div class="max-w-3xl text-center">
            @php
                $profileCardBadge = isset($profileCard) && $profileCard ? $profileCard->statusBadge() : ['label' => 'Working', 'dot' => 'bg-red-400'];
                $profileCardLabel = isset($profileCard) && $profileCard ? $profileCard->statusLabel() : 'Working';
            @endphp
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-[#1E222B] border border-gray-600/60 rounded-full text-white text-sm font-medium mb-6">
                <span class="w-2 h-2 rounded-full {{ $profileCardBadge['dot'] }} {{ $profileCardBadge['dot'] === 'bg-emerald-400' ? 'animate-pulse motion-reduce:animate-none' : '' }}"></span>
                {{ $profileCardLabel }}
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight leading-tight">
                Building full-stack<br>
                <span class="text-indigo-400">web applications</span>
            </h1>
            @php
                // Never invent a figure: a missing year or project count is left out of
                // the sentence instead of defaulting to a plausible-looking number.
                $heroRole = $experience['position'] ?? 'Full-Stack Developer';
                $heroYears = $experience['yearsOfExperience'] ?? null;
                $heroCounts = array_values(array_filter([
                    ($experience['soloProjects'] ?? null) !== null ? $experience['soloProjects'].' solo' : null,
                    ($experience['collabProjects'] ?? null) !== null ? $experience['collabProjects'].' collaborative' : null,
                ]));
                $heroIntro = $heroRole.($heroYears ? ' with '.$heroYears.'+ years of experience' : '').'.';
                $heroBuild = count($heroCounts)
                    ? 'I build '.implode(' and ', $heroCounts).' projects across frontend, backend, and deployment.'
                    : '';
            @endphp
            <p class="mt-6 text-lg text-gray-400 max-w-xl mx-auto leading-relaxed">{{ $heroIntro }} {{ $heroBuild }}</p>

            {{-- Metrics --}}
            <div class="mt-10 grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-2xl mx-auto">
                @foreach ($metrics as $metric)
                    <div class="p-4 bg-gray-900/50 border border-gray-800 rounded-xl">
                        <div class="text-2xl font-bold tabular-nums text-white">{{ number_format($metric['value']) }}{{ $metric['suffix'] ?? '' }}</div>
                        <div class="text-xs text-gray-400 mt-1">{{ $metric['label'] }}</div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 flex items-center justify-center gap-4">
                <a href="#projects" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-medium rounded-xl transition-colors">View projects</a>
                <a href="#blog" class="px-6 py-3 border border-gray-700 hover:border-gray-500 text-sm font-medium rounded-xl transition-colors">Read blog</a>
            </div>
        </div>
    </section>

    {{-- Projects --}}
    <section id="projects" class="py-24 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="mb-12">
                <h2 class="text-3xl font-bold">Projects</h2>
                <p class="text-gray-400 mt-2">A selection of things I've built.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse ($projects as $project)
                    @php
                        // Screenshots live in the frontend's public dir and are not part of
                        // this repo, so only emit an <img> when the file is really there.
                        // The gradient plate is the honest fallback, never a broken image.
                        $shot = $project['image'] ?? null;
                        $isDataOrUrl = $shot && (str_starts_with((string) $shot, 'data:') || str_starts_with((string) $shot, 'http'));
                        $shotPath = $shot && ! $isDataOrUrl ? ltrim(preg_replace('#^\./#', '', $shot), '/') : null;
                        $hasShot = $isDataOrUrl || ($shotPath && file_exists(public_path($shotPath)));
                    @endphp
                    <div class="group bg-gray-900/50 border border-gray-800 rounded-2xl overflow-hidden hover:border-gray-700 transition-colors reveal">
                        <div class="h-48 bg-gradient-to-br from-indigo-500/10 to-purple-500/10 flex items-center justify-center relative overflow-hidden">
                            @if ($hasShot)
                                <img src="{{ $isDataOrUrl ? $shot : asset($shotPath) }}" alt="{{ $project['title'] }} screenshot"
                                    class="absolute inset-0 h-full w-full object-cover" loading="lazy" decoding="async">
                            @else
                                <div class="text-4xl font-bold text-gray-600" aria-hidden="true">{{ substr($project['title'], 0, 1) }}</div>
                            @endif
                            @if (($project['status'] ?? null) === 'in-progress')
                                <span class="absolute top-3 right-3 inline-flex items-center gap-1.5 px-2 py-0.5 bg-amber-500/20 text-amber-400 text-xs rounded-full border border-amber-500/30">
                                    <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>In progress
                                </span>
                            @endif
                            @if ($project['featured'] ?? false)
                                <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-2 py-0.5 bg-sky-500/20 text-sky-400 text-xs rounded-full border border-sky-500/30">
                                    <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>Featured
                                </span>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-2">{{ $project['title'] }}</h3>
                            <p class="text-sm text-gray-400 leading-relaxed mb-4">{{ Str::limit($project['description'], 120) }}</p>
                            <div class="flex flex-wrap gap-1.5 mb-4">
                                @foreach (array_slice($project['technologies'] ?? [], 0, 4) as $tech)
                                    <span class="px-2 py-0.5 bg-gray-800 text-gray-300 text-xs rounded-md">{{ $tech }}</span>
                                @endforeach
                                @if (count($project['technologies'] ?? []) > 4)
                                    <span class="px-2 py-0.5 text-gray-400 text-xs">+{{ count($project['technologies']) - 4 }}</span>
                                @endif
                            </div>
                            <div class="flex items-center gap-3 text-sm">
                                @if ($project['githubLink'] ?? null)
                                    <a href="{{ $project['githubLink'] }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition-colors flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                                        Code
                                    </a>
                                @endif
                                @if ($project['demoLink'] ?? null)
                                    <a href="{{ $project['demoLink'] }}" target="_blank" rel="noopener noreferrer" class="text-indigo-400 hover:text-indigo-300 transition-colors flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" /></svg>
                                        Live demo
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">No projects are published yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Skills --}}
    <section id="skills" class="py-24 px-6 bg-gray-900/30">
        <div class="max-w-6xl mx-auto">
            <div class="mb-12">
                <h2 class="text-3xl font-bold">Skills & Technologies</h2>
                <p class="text-gray-300 mt-2">Tools and technologies I work with.</p>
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
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach (['proficient' => 'Proficient', 'familiar' => 'Familiar', 'authentication' => 'Authentication', 'architecture' => 'Architecture', 'toolsPlatforms' => 'Tools & Platforms', 'practices' => 'Practices', 'ai' => 'AI Tools'] as $key => $label)
                        @if (count($skills[$key] ?? []) > 0)
                            <div class="bg-gray-900/50 border border-gray-800 rounded-xl p-5">
                                <h3 class="text-base font-semibold text-gray-200 mb-3">{{ $label }}</h3>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($skills[$key] as $skill)
                                        <span class="inline-flex items-center gap-2 px-3 py-1 bg-gray-800 text-gray-300 text-sm rounded-full">
                                            <svg class="size-4 shrink-0 text-indigo-400/80" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">{!! $skillIcon($skill) !!}</svg>
                                            {{ $skill }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif

            @if (empty($skills) && $groupedSkills->isEmpty())
                <p class="text-sm text-gray-400">No skills are published yet.</p>
            @endif

            {{-- Tech skill icons --}}
            @if ($groupedSkills->count() > 0)
                <div class="mt-12">
                    <h3 class="text-base font-semibold text-gray-300 uppercase tracking-wider mb-6">Tech Stack</h3>
                    @foreach ($groupedSkills as $category => $catSkills)
                        <div class="mb-6">
                            <h4 class="text-sm text-gray-300 uppercase tracking-wider mb-3 capitalize">{{ $category }}</h4>
                            <div class="flex flex-wrap gap-3">
                                @foreach ($catSkills as $skill)
                                    @php
                                        // Logo paths come from the frontend's public dir and are not
                                        // shipped with this API repo, so a fresh clone would 404 on
                                        // every icon. Only emit an <img> when the file is present;
                                        // the label alone is the intended fallback.
                                        $logo = $skill['logo'] ? ltrim(preg_replace('#^\./#', '', $skill['logo']), '/') : null;
                                    @endphp
                                    <div class="flex items-center gap-3 px-4 py-2.5 bg-gray-900/50 border border-gray-800 rounded-lg hover:border-gray-700 transition-colors">
                                        @if ($logo && file_exists(public_path($logo)))
                                            <img src="{{ asset($logo) }}" alt="" class="w-6 h-6" loading="lazy" decoding="async" onerror="this.style.display='none'">
                                        @endif
                                        <span class="text-base text-gray-300">{{ $skill['label'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Blog --}}
    <section id="blog" class="py-24 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="mb-12">
                <h2 class="text-3xl font-bold">Blog</h2>
                <p class="text-gray-400 mt-2">Thoughts on development, architecture, and tools.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($blogs as $blog)
                    <article class="bg-gray-900/50 border border-gray-800 rounded-xl p-6 hover:border-gray-700 transition-colors reveal">
                        <div class="flex items-center gap-2 text-xs text-gray-400 mb-3">
                            {{-- Bug #4 (2026-09-25): Carbon::parse(null) returns "now", so
                                 a missing date rendered as today. Guard it. --}}
                            @if (! empty($blog['date']))
                                <time class="tabular-nums">{{ \Carbon\Carbon::parse($blog['date'])->format('M d, Y') }}</time>
                                <span>·</span>
                            @endif
                            <span>{{ $blog['readTime'] }}</span>
                        </div>
                        <h3 class="font-semibold mb-2 leading-snug">{{ $blog['title'] }}</h3>
                        <p class="text-sm text-gray-400 leading-relaxed">{{ Str::limit($blog['excerpt'], 100) }}</p>
                    </article>
                @empty
                    <p class="text-sm text-gray-400">No posts are published yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    </main>

    {{-- Footer --}}
    <footer class="py-12 px-6 border-t border-gray-800/50">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-sm text-gray-400">© {{ date('Y') }} Kryss. Built with Laravel + Tailwind CSS.</p>
            <div class="flex items-center gap-4 text-sm text-gray-400">
                <a href="{{ route('admin.login') }}" class="hover:text-white transition-colors">Admin</a>
                <a href="/docs" class="hover:text-white transition-colors">API Docs</a>
            </div>
        </div>
    </footer>

    <script>
        // Reveal cards as they enter the viewport. The hidden state is armed here,
        // never in the markup: if this script fails, is blocked, or the visitor
        // prefers reduced motion, the cards are visible from the start.
        (function () {
            if (! ('IntersectionObserver' in window)) return;
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (! entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.reveal').forEach(function (el) {
                el.classList.add('reveal-armed');
                observer.observe(el);
            });
        })();

        // Mobile nav toggle: keeps section links reachable on small screens.
        (function () {
            var toggle = document.getElementById('mobile-nav-toggle');
            var menu = document.getElementById('mobile-nav');
            if (!toggle || !menu) return;

            function closeMenu() {
                menu.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.setAttribute('aria-label', 'Open menu');
            }

            toggle.addEventListener('click', function () {
                var open = toggle.getAttribute('aria-expanded') === 'true';
                if (open) {
                    closeMenu();
                } else {
                    menu.classList.remove('hidden');
                    toggle.setAttribute('aria-expanded', 'true');
                    toggle.setAttribute('aria-label', 'Close menu');
                }
            });

            menu.querySelectorAll('a[href]').forEach(function (link) {
                link.addEventListener('click', closeMenu);
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
                    closeMenu();
                    toggle.focus();
                }
            });
        })();
    </script>
</body>
</html>
