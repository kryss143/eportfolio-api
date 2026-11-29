<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\TechCategory;
use App\Http\Controllers\Controller;
use App\Http\Resources\TechSkillResource;
use App\Models\TechSkill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class TechSkillController extends Controller
{
    use FallbackData;

    public function index(Request $request): AnonymousResourceCollection
    {
        // Bug #13: bound per_page; Bug #15: validate category values.
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'category' => ['sometimes', 'string', Rule::in(array_column(TechCategory::cases(), 'value'))],
        ]);

        $techSkills = $this->withFallback(function () use ($request, $validated) {
            $query = TechSkill::query();

            if ($request->filled('category')) {
                $query->where('category', $validated['category']);
            }

            $query->orderBy('label');

            return $query->paginate($validated['per_page'] ?? 50);
        }, 'tech_skills');

        return TechSkillResource::collection($techSkills);
    }

    public function byCategory(string $category): JsonResponse
    {
        // Bug #15: unknown categories are a client error, not "no skills".
        $validated = validator(
            ['category' => $category],
            ['category' => ['required', 'string', Rule::in(array_column(TechCategory::cases(), 'value'))]]
        )->validate();

        // The category arrives as a route parameter, but the mock fallback
        // filters read request input — merge it so the fallback is filtered,
        // exactly like the index() path does below.
        request()->merge(['category' => $validated['category']]);

        $skills = $this->withFallback(
            fn () => TechSkill::where('category', $validated['category'])->orderBy('label')->get(),
            'tech_skills'
        );

        // withFallback returns the queried Collection on the DB path but a
        // LengthAwarePaginator on the mock path. collect() prefers toArray()
        // (the paginator's response envelope), so the models must be unwrapped
        // explicitly or the filter below reads properties off envelope keys.
        $items = match (true) {
            $skills instanceof LengthAwarePaginator => $skills->getCollection(),
            $skills instanceof Collection => $skills,
            default => collect($skills),
        };

        // Filter real DB results defensively (enum vs raw values) — the
        // mock rows carry a plain 'category' string, the DB rows a cast
        // TechCategory enum, so normalize both sides to the raw string.
        // Comparing against the enum class name never matched (an enum is not
        // Stringable) and casting the enum threw, so test the instance instead.
        $filtered = $items
            ->filter(fn ($s) => ($s->category instanceof TechCategory ? $s->category->value : (string) ($s->category ?? '')) === $validated['category'])
            ->values();

        return response()->json([
            'category' => $validated['category'],
            'count' => $filtered->count(),
            'skills' => TechSkillResource::collection($filtered),
        ]);
    }
}
