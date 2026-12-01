@extends('admin.layouts.app')

@section('title', 'Work History')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold">Work History</h1>
            <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">{{ $workHistories->total() }} entr{{ $workHistories->total() === 1 ? 'y' : 'ies' }}</p>
        </div>
        <a href="{{ route('admin.work-histories.create') }}" class="inline-flex h-9 items-center gap-2 rounded-lg bg-indigo-600 px-4 text-sm font-medium text-white hover:bg-indigo-700">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Add entry
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <form method="GET" class="flex flex-wrap items-center gap-2 border-b border-gray-200 p-3 dark:border-gray-800">
            <input type="search" id="search" name="search" value="{{ request('search') }}" placeholder="Search title, org, location…" aria-label="Search work history"
                class="h-9 w-72 rounded-lg border border-gray-300 bg-transparent px-3 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-gray-700">
            <button type="submit" class="h-9 rounded-lg border border-gray-300 px-3 text-sm font-medium hover:bg-gray-100 dark:border-gray-700 dark:hover:bg-white/5">Filter</button>
            @if (request('search'))
                <a href="{{ route('admin.work-histories.index') }}" class="h-9 rounded-lg px-3 text-sm leading-9 text-gray-500 hover:underline dark:text-gray-400">Clear</a>
            @endif
        </form>

        @if ($workHistories->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-left text-xs uppercase tracking-wide text-gray-500 dark:border-gray-800 dark:text-gray-400">
                            <th scope="col" class="px-4 py-2.5 font-medium">Role</th>
                            <th scope="col" class="px-4 py-2.5 font-medium">Org</th>
                            <th scope="col" class="px-4 py-2.5 font-medium">Date</th>
                            <th scope="col" class="px-4 py-2.5 font-medium">Location</th>
                            <th scope="col" class="px-4 py-2.5 font-medium">Bullets</th>
                            <th scope="col" class="px-4 py-2.5 font-medium"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody id="work-history-body" class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($workHistories as $entry)
                            <tr draggable="true" data-id="{{ $entry->_id ?? $entry->id }}" data-work-history-id="{{ $entry->_id ?? $entry->id }}" class="hover:bg-gray-50 dark:hover:bg-white/5 cursor-move cursor-grab">
                                <td class="px-4 py-2.5">
                                    <div class="font-medium">{{ $entry->title }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">icon: {{ $entry->icon }}</div>
                                </td>
                                <td class="px-4 py-2.5">
                                    <div>{{ $entry->org }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">orgIcon: {{ $entry->orgIcon }}</div>
                                </td>
                                <td class="px-4 py-2.5 whitespace-nowrap">{{ $entry->date }}</td>
                                <td class="px-4 py-2.5">{{ $entry->location }}</td>
                                <td class="px-4 py-2.5 tabular-nums text-gray-500 dark:text-gray-400">{{ count($entry->bullets ?? []) }}</td>
                                <td class="px-4 py-2.5">
                                    <div class="flex items-center gap-1">
                                        @if ($mongoWritable)
                                        <a href="{{ route('admin.work-histories.edit', $entry) }}" class="inline-flex size-11 items-center justify-center rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-white/5 dark:hover:text-gray-200" aria-label="Edit {{ $entry->title }}">
                                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.work-histories.destroy', $entry) }}" data-confirm="Delete this work history entry?" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex size-11 items-center justify-center rounded-lg text-gray-500 dark:text-gray-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-500/10" aria-label="Delete {{ $entry->title }}">
                                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                            </button>
                                        </form>
                                        @else
                                        <span class="text-xs text-gray-500 dark:text-gray-400" title="Saving unavailable — {{ $mongoAvailable ? 'primary unreachable' : 'MongoDB unreachable' }}">Read-only</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($workHistories->hasPages())
                <div class="border-t border-gray-200 px-4 py-3 dark:border-gray-800">{{ $workHistories->links() }}</div>
            @endif
            @if ($mongoWritable)
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        var tbody = document.getElementById('work-history-body');
                        if (!tbody) return;
                        var dragging = null;
                        tbody.addEventListener('dragstart', function (e) {
                            var tr = e.target.closest('tr');
                            if (!tr) return;
                            dragging = tr;
                            tr.classList.add('opacity-50');
                            if (e.dataTransfer) { e.dataTransfer.effectAllowed = 'move'; }
                        });
                        tbody.addEventListener('dragover', function (e) {
                            e.preventDefault();
                            if (!dragging) return;
                            var tr = e.target.closest('tr');
                            if (!tr || tr === dragging) return;
                            var rect = tr.getBoundingClientRect();
                            var before = (e.clientY - rect.top) < (rect.height / 2);
                            tbody.insertBefore(dragging, before ? tr : tr.nextSibling);
                        });
                        tbody.addEventListener('drop', function (e) {
                            e.preventDefault();
                        });
                        tbody.addEventListener('dragend', function () {
                            if (!dragging) return;
                            dragging.classList.remove('opacity-50');
                            dragging = null;
                            var ids = Array.prototype.map.call(tbody.querySelectorAll('tr[data-id]'), function (tr) {
                                return tr.getAttribute('data-id');
                            });
                            var token = (document.querySelector('meta[name="csrf-token"]') || {}).content;
                            fetch('{{ route('admin.work-histories.reorder') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': token || '',
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: JSON.stringify({ ids: ids })
                            }).catch(function () {});
                        });
                    });
                </script>
            @endif
        @else
            <div class="p-10 text-center text-sm text-gray-500 dark:text-gray-400">
                @if (request('search'))
                    No work history entries match your search.
                    <a href="{{ route('admin.work-histories.index') }}" class="ml-1 font-medium text-indigo-600 hover:underline dark:text-indigo-400">Clear filters</a>
                @else
                    No work history entries yet.
                    <a href="{{ route('admin.work-histories.create') }}" class="ml-1 font-medium text-indigo-600 hover:underline dark:text-indigo-400">Add your first entry</a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
