<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SecurityQuestionController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $questions = config('security_questions.questions', []);
        $required = (int) config('security_questions.required_count', 3);

        // Pre-fill selected keys when changing (not answers).
        $selected = collect($user->security_questions ?? [])->pluck('key')->all();

        return view('admin.auth.security-questions', [
            'questions' => $questions,
            'required' => $required,
            'selected' => $selected,
            'enrolled' => $user->hasSecurityQuestions(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $questions = config('security_questions.questions', []);
        $required = (int) config('security_questions.required_count', 3);
        $keys = array_keys($questions);

        $rules = [
            'questions' => ['required', 'array', 'size:'.$required],
            'questions.*.key' => ['required', 'string', Rule::in($keys), 'distinct'],
            'questions.*.answer' => ['required', 'string', 'max:255'],
        ];

        // Re-enrollment / change requires current password.
        if ($user->hasSecurityQuestions()) {
            $rules['current_password'] = ['required', 'string'];
        }

        $validated = $request->validate($rules);

        if ($user->hasSecurityQuestions()) {
            if (! Hash::check($validated['current_password'], $user->password)) {
                throw ValidationException::withMessages([
                    'current_password' => 'The provided password is incorrect.',
                ]);
            }
        }

        $securityQuestions = collect($validated['questions'])->map(function ($qa) {
            return [
                'key' => $qa['key'],
                'answer_hash' => Hash::make($this->normalizeAnswer($qa['answer'])),
            ];
        })->values()->all();

        $user->forceFill([
            'security_questions' => $securityQuestions,
        ])->save();

        return redirect()->route('admin.dashboard')->with('status', 'Security questions saved.');
    }

    private function normalizeAnswer(string $answer): string
    {
        return mb_strtolower(trim($answer));
    }
}
