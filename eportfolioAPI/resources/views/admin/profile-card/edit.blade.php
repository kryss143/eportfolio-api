@extends('admin.layouts.app')
@section('title', 'Profile Card')
@section('content')
<div class="max-w-2xl" x-data="{
        status: @js(old('status', $profileCard->status ?? \App\Models\ProfileCard::STATUS_WORKING)),
        statusOpen: false,
        company: @js(old('company', $profileCard->company ?? '')),
        stack: @js(array_pad(array_slice(old('techStack', $profileCard->techStack ?? []), 0, 4), 4, '')),
        years: @js(old('experienceYears', $profileCard->experienceYears)),
        get dotClass() {
            return this.status === 'open_for_work' ? 'bg-emerald-400' : 'bg-red-400';
        },
        get statusLabel() {
            const label = this.status === 'open_for_work' ? 'Open for Work' : 'Working';
            const company = (this.company ?? '').trim();
            return company === '' ? label : `${label} at ${company}`;
        },
        get words() {
            return this.stack.filter(word => word.trim() !== '');
        }
    }">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Profile Card</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">The floating badges shown over your portfolio photo.</p>
    </div>

    {{-- Live preview of the floating badge content; follows the theme toggle --}}
    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-wrap items-center gap-3">
            <span class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-transparent px-4 py-2 text-sm font-medium text-gray-800 dark:border-gray-700 dark:text-gray-200">
                <span class="size-2 rounded-full" :class="dotClass" aria-hidden="true"></span>
                <span x-text="statusLabel">Working</span>
            </span>

            <div class="inline-flex flex-col rounded-xl border border-gray-200 bg-white px-4 py-3 dark:border-gray-700 dark:bg-gray-900">
                <span class="mb-1 text-xs font-medium text-gray-500 dark:text-gray-400">Tech Stack</span>
                <template x-for="word in words" :key="word">
                    <span class="text-base font-medium leading-tight text-gray-900 dark:text-gray-100" x-text="word"></span>
                </template>
            </div>

            <span class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 dark:border-gray-700 dark:bg-gray-900">
                <span class="text-lg font-semibold text-sky-600 tabular-nums dark:text-sky-300" x-text="years !== null && years !== '' ? years + '+' : '—'"></span>
                <span class="text-xs text-gray-500 dark:text-gray-400">Years Experience</span>
            </span>
        </div>
    </div>

    @if ($errors->any())
        <div role="alert" tabindex="-1" data-error-summary class="mb-4 p-3 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 text-sm">
            <ul class="list-disc list-inside">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.profile-card.update') }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-5 space-y-5">
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                <div class="relative">
                    <input type="hidden" name="status" x-model="status">
                    <button type="button" id="status"
                        @click="statusOpen = !statusOpen"
                        class="group relative flex w-full items-center justify-between rounded-lg border border-gray-300 bg-white pl-3 pr-12 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white @error('status') border-red-500 dark:border-red-500 @enderror" @error('status') aria-invalid="true" aria-describedby="status-error" @enderror>
                        <span class="text-gray-900 transition-colors duration-150 hover:text-indigo-500 dark:text-white dark:hover:text-indigo-400">
                            <span x-show="status !== 'open_for_work'" @if(old('status', $profileCard->status ?? \App\Models\ProfileCard::STATUS_WORKING) === 'open_for_work') style="display:none" @endif>Working</span>
                            <span x-show="status === 'open_for_work'" @if(old('status', $profileCard->status ?? \App\Models\ProfileCard::STATUS_WORKING) !== 'open_for_work') style="display:none" @endif>Open for Work</span>
                        </span>
                        <span class="absolute top-1/2 flex h-4 w-6 -translate-y-1/2 items-center justify-center rounded bg-transparent text-gray-500 transition-all duration-150 group-hover:scale-125 group-hover:bg-transparent group-hover:text-indigo-500 dark:bg-transparent dark:text-gray-400 dark:group-hover:bg-transparent dark:group-hover:text-indigo-400" style="right: 5px;">
                            <svg class="size-4 shrink-0 transition-all duration-150 dark:text-gray-400" :class="statusOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </span>
                    </button>
                    <div x-show="statusOpen" x-cloak x-transition @click.outside="statusOpen = false"
                        class="absolute z-10 mt-1 w-full overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg dark:border-gray-600 dark:bg-gray-700">
                        <button type="button" @click="status = 'working'; statusOpen = false"
                            class="flex w-full items-center px-3 py-2 text-sm transition-colors"
                            :class="status === 'working' ? 'font-medium text-indigo-500 dark:text-indigo-400' : 'text-gray-900 hover:bg-gray-100 hover:text-indigo-500 dark:text-gray-100 dark:hover:bg-gray-600 dark:hover:text-indigo-400'">
                            Working
                        </button>
                        <button type="button" @click="status = 'open_for_work'; statusOpen = false"
                            class="flex w-full items-center px-3 py-2 text-sm transition-colors"
                            :class="status === 'open_for_work' ? 'font-medium text-indigo-500 dark:text-indigo-400' : 'text-gray-900 hover:bg-gray-100 hover:text-indigo-500 dark:text-gray-100 dark:hover:bg-gray-600 dark:hover:text-indigo-400'">
                            Open for Work
                        </button>
                    </div>
                </div>
                @error('status')
                    <p id="status-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Controls the colour of the status bullet — green for available, red for employed.</p>
            </div>

            <div>
                <label for="company" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Company</label>
                <input type="text" id="company" name="company" maxlength="60"
                    x-model="company"
                    value="{{ old('company', $profileCard->company) }}"
                    placeholder="e.g. Thorne Consulting"
                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 @error('company') border-red-500 dark:border-red-500 @enderror" @error('company') aria-invalid="true" aria-describedby="company-error" @enderror>
                @error('company')
                    <p id="company-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Appended to the status, e.g. “Working at Thorne Consulting”. Leave blank to omit.</p>
            </div>

            <fieldset>
                <legend class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tech Stack</legend>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @for ($i = 0; $i < 4; $i++)
                        <input type="text" name="techStack[]" maxlength="30"
                            x-model="stack[{{ $i }}]"
                            aria-label="Tech stack item {{ $i + 1 }}"
                            placeholder="e.g. {{ ['React', 'TypeScript', 'Node.js', 'PostgreSQL'][$i] }}"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    @endfor
                </div>
                @error('techStack')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                @error('techStack.*')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Up to four words. Blank rows are ignored.</p>
            </fieldset>

            <div>
                <label for="experienceYears" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Years of Experience</label>
                <div class="relative w-full rounded-lg border border-gray-300 bg-white text-sm focus-within:ring-2 focus-within:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 @error('experienceYears') border-red-500 dark:border-red-500 @enderror">
                    <input type="number" id="experienceYears" name="experienceYears" min="0" max="60"
                        x-model="years"
                        value="{{ old('experienceYears', $profileCard->experienceYears) }}"
                        style="-moz-appearance:textfield;"
                        class="w-full appearance-none rounded-lg border-0 bg-transparent px-3 py-2 pr-16 text-sm text-gray-900 focus:outline-none focus:ring-0 dark:text-white [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none" @error('experienceYears') aria-invalid="true" aria-describedby="experienceYears-error" @enderror>
                    <div class="absolute top-1/2 flex -translate-y-1/2 flex-col rounded-md" style="right: 5px;">
                        <button type="button" tabindex="-1" @click="years = Math.min(60, (years === null || years === '' ? 0 : Number(years)) + 1)" class="flex h-4 w-6 items-center justify-center rounded bg-transparent text-gray-500 transition-all duration-150 hover:scale-125 hover:bg-transparent hover:text-indigo-500 dark:bg-transparent dark:text-gray-400 dark:hover:bg-transparent dark:hover:text-indigo-400" aria-label="Increase years">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" /></svg>
                        </button>
                        <button type="button" tabindex="-1" @click="years = Math.max(0, (years === null || years === '' ? 0 : Number(years)) - 1)" class="flex h-4 w-6 items-center justify-center rounded bg-transparent text-gray-500 transition-all duration-150 hover:scale-125 hover:bg-transparent hover:text-indigo-500 dark:bg-transparent dark:text-gray-400 dark:hover:bg-transparent dark:hover:text-indigo-400" aria-label="Decrease years">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                        </button>
                    </div>
                </div>
                @error('experienceYears')
                    <p id="experienceYears-error" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">The badge shows this value with a “+” suffix. Defaults to the years on the Experience page when left blank.</p>
            </div>
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Save changes</button>
        </div>
    </form>
</div>
@endsection
