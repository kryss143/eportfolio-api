<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use App\Models\ProfileCard;
use App\Services\MockDataService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileCardController extends Controller
{
    use HandlesMongoFallback;

    public function edit()
    {
        if (! $this->isMongoAvailable()) {
            $mock = MockDataService::get('experiences')[0] ?? [];

            $profileCard = $this->toModel([
                'status' => ProfileCard::STATUS_WORKING,
                'company' => null,
                'techStack' => [],
                'experienceYears' => isset($mock['yearsOfExperience'])
                    ? (int) $mock['yearsOfExperience']
                    : null,
            ]);

            return view('admin.profile-card.edit', compact('profileCard'));
        }

        $profileCard = ProfileCard::singleton();

        // Prefill from the experience summary when no override is saved, so
        // the badge always reflects the years maintained on the Experience page.
        if ($profileCard->experienceYears === null) {
            $profileCard->experienceYears = Experience::first()?->yearsOfExperience;
        }

        return view('admin.profile-card.edit', compact('profileCard'));
    }

    public function update(Request $request)
    {
        if ($redirect = $this->denyWhenMongoDown('admin.profile-card.edit')) {
            return $redirect;
        }

        // Blank rows in the tech-stack inputs should not count towards
        // the word limit (or fail the required rule).
        $request->merge([
            'techStack' => collect($request->input('techStack', []))
                ->map(fn ($word) => is_string($word) ? trim($word) : $word)
                ->filter(fn ($word) => is_string($word) && $word !== '')
                ->values()
                ->all(),
        ]);

        $validated = $request->validate([
            'status' => ['required', Rule::in([
                ProfileCard::STATUS_WORKING,
                ProfileCard::STATUS_OPEN_FOR_WORK,
            ])],
            'company' => ['nullable', 'string', 'max:60'],
            'techStack' => ['required', 'array', 'min:1', 'max:20'],
            'techStack.*' => ['required', 'string', 'max:30'],
            'experienceYears' => ['nullable', 'integer', 'min:0', 'max:60'],
        ]);

        // When open for work, the company is no longer relevant — drop it so
        // the badge reads "Open to Work" instead of "Open to Work at …".
        if ($validated['status'] === ProfileCard::STATUS_OPEN_FOR_WORK) {
            $validated['company'] = null;
        }

        ProfileCard::singleton()->update($validated);

        return redirect()->route('admin.profile-card.edit')
            ->with('success', 'Profile card updated successfully.');
    }
}
