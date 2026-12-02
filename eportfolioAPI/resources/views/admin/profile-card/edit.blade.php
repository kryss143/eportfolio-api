@extends('admin.layouts.app')
@section('title', 'Profile Card')
@section('content')
<div class="max-w-2xl" x-data="{
        status: @js(old('status', $profileCard->status ?? \App\Models\ProfileCard::STATUS_WORKING)),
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
            <span class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                <span class="size-2 rounded-full" :class="dotClass" aria-hidden="true"></span>
                <span x-text="statusLabel">Working</span>
            </span>

            <span class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 dark:border-gray-700 dark:bg-gray-900">
                <span class="text-lg font-semibold text-sky-600 tabular-nums dark:text-sky-300" x-text="years !== null && years !== '' ? years + '+' : '—'"></span>
                <span class="text-xs text-gray-500 dark:text-gray-400">Years Experience</span>
            </span>

            <span class="inline-flex flex-wrap items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-2 dark:border-gray-700 dark:bg-gray-900">
                <span class="text-xs text-gray-500 dark:text-gray-400">Tech Stack</span>
                <template x-for="word in words" :key="word">
                    <span class="rounded bg-gray-100 px-1.5 py-0.5 text-xs text-cyan-700 dark:bg-gray-800 dark:text-cyan-300" x-text="word"></span>
                </template>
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
                <select id="status" name="status" x-model="status" required
                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 @error('status') border-red-500 dark:border-red-500 @enderror" @error('status') aria-invalid="true" aria-describedby="status-error" @enderror>
                    <option value="working">Working</option>
                    <option value="open_for_work">Open for Work</option>
                </select>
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
                <input type="number" id="experienceYears" name="experienceYears" min="0" max="60"
                    x-model="years"
                    value="{{ old('experienceYears', $profileCard->experienceYears) }}"
                    class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 @error('experienceYears') border-red-500 dark:border-red-500 @enderror" @error('experienceYears') aria-invalid="true" aria-describedby="experienceYears-error" @enderror>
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
