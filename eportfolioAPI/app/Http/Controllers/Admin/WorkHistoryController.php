<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkHistory;
use App\Services\MockDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class WorkHistoryController extends Controller
{
    use HandlesMongoFallback;

    public function index(Request $request)
    {
        if (! $this->isMongoAvailable()) {
            $items = MockDataService::get('work_histories');

            if ($request->filled('search')) {
                $needle = mb_strtolower($request->input('search'));
                $items = array_values(array_filter($items, function ($item) use ($needle) {
                    return str_contains(mb_strtolower($item['title'] ?? ''), $needle)
                        || str_contains(mb_strtolower($item['org'] ?? ''), $needle)
                        || str_contains(mb_strtolower($item['location'] ?? ''), $needle);
                }));
            }

            $workHistories = $this->mockPaginate($items);

            return view('admin.work-histories.index', compact('workHistories'));
        }

        $query = WorkHistory::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('org', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $validated = $request->validate([
            'sort' => ['sometimes', 'in:title,org,date,created_at'],
            'direction' => ['sometimes', 'in:asc,desc'],
        ]);
        $sort = $validated['sort'] ?? 'created_at';
        $direction = $validated['direction'] ?? 'desc';
        $query->orderBy($sort, $direction);

        $workHistories = $query->paginate(15)->withQueryString();

        return view('admin.work-histories.index', compact('workHistories'));
    }

    public function create()
    {
        return view('admin.work-histories.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->denyWhenMongoDown('admin.work-histories.index')) {
            return $redirect;
        }

        $validated = $this->validateWorkHistory($request);

        WorkHistory::create($validated);

        return redirect()->route('admin.work-histories.index')
            ->with('success', 'Work history entry created successfully.');
    }

    public function edit(WorkHistory $workHistory)
    {
        return view('admin.work-histories.edit', compact('workHistory'));
    }

    public function update(Request $request, WorkHistory $workHistory)
    {
        if ($redirect = $this->denyWhenMongoDown('admin.work-histories.index')) {
            return $redirect;
        }

        $validated = $this->validateWorkHistory($request);

        $workHistory->update($validated);

        return redirect()->route('admin.work-histories.index')
            ->with('success', 'Work history entry updated successfully.');
    }

    public function destroy(WorkHistory $workHistory): RedirectResponse
    {
        if ($redirect = $this->denyWhenMongoDown('admin.work-histories.index')) {
            return $redirect;
        }

        $workHistory->delete();

        return redirect()->route('admin.work-histories.index')
            ->with('success', 'Work history entry deleted successfully.');
    }

    public function bulkDelete(Request $request): RedirectResponse
    {
        if ($redirect = $this->denyWhenMongoDown('admin.work-histories.index')) {
            return $redirect;
        }

        $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['string', 'regex:/^[a-f0-9]{24}$/i'],
        ]);

        $count = WorkHistory::whereIn('_id', $request->input('ids'))->delete();

        return redirect()->route('admin.work-histories.index')
            ->with('success', "{$count} work history entry/entries deleted.");
    }

    private function validateWorkHistory(Request $request): array
    {
        $validated = $request->validate([
            'date' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'org' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'bullets' => ['required', 'array', 'min:1'],
            'bullets.*' => ['required', 'string'],
            'icon' => ['required', 'string', 'max:255'],
            'orgIcon' => ['required', 'string', 'max:255'],
        ]);

        // Normalize bullets: drop empty strings that may slip through, reindex.
        $validated['bullets'] = array_values(array_filter(
            array_map(fn ($b) => is_string($b) ? trim($b) : $b, $validated['bullets']),
            fn ($b) => $b !== ''
        ));

        if (empty($validated['bullets'])) {
            throw ValidationException::withMessages([
                'bullets' => ['At least one bullet is required.'],
            ]);
        }

        return $validated;
    }
}
