<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use MongoDB\Driver\Exception\AuthenticationException;
use MongoDB\Driver\Exception\ConnectionException;
use MongoDB\Driver\Exception\RuntimeException as MongoRuntimeException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        try {
            if (Auth::attempt($credentials + ['is_admin' => true], $request->boolean('remember'))) {
                $request->session()->regenerate();

                // A successful login clears any stale reset lockout.
                $user = Auth::user();
                if ($user instanceof User) {
                    $user->clearResetLockout();
                }

                return redirect()->intended(route('admin.dashboard'));
            }
        } catch (ConnectionException|AuthenticationException|MongoRuntimeException $e) {
            // MongoDB Atlas connectivity / auth failures should not expose
            // internals or 500 — fall through to the generic credential error.
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showForgotPassword()
    {
        return view('admin.auth.forgot-password', [
            'step' => 1,
        ]);
    }

    /**
     * Step 1: look up the email. If it resolves to an enrolled account,
     * reveal its 3 question prompts and issue a short-lived signed token
     * binding this flow. Otherwise generic failure (no enumeration).
     */
    public function lookupSecurityQuestions(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->input('email'))->first();

        if (! $user || ! $user->hasSecurityQuestions()) {
            return back()->withErrors([
                'email' => 'The provided details do not match our records.',
            ])->onlyInput('email');
        }

        // Throttle is applied at the route level.

        $ttl = (int) config('security_questions.signed_token_ttl', 10);
        $expires = now()->addMinutes($ttl)->timestamp;
        $signature = hash_hmac('sha256', $user->email.'|'.$expires, (string) config('app.key'));

        $questionsConfig = config('security_questions.questions', []);
        $prompts = collect($user->security_questions)->map(function ($qa) use ($questionsConfig) {
            return [
                'key' => $qa['key'],
                'text' => $questionsConfig[$qa['key']] ?? $qa['key'],
            ];
        })->all();

        return view('admin.auth.forgot-password', [
            'step' => 2,
            'email' => $user->email,
            'prompts' => $prompts,
            'signed' => $signature,
            'expires' => now()->addMinutes($ttl)->timestamp,
        ]);
    }

    /**
     * Step 2: validate signed token + answers + new password, then reset.
     */
    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'signed' => ['required', 'string'],
            'expires' => ['required', 'integer'],
            'answers' => ['required', 'array'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        $fail = function (string $message) {
            return redirect()->route('admin.password.request')->withErrors(['email' => $message]);
        };

        // Verify signed token (reconstruct and check).
        if (! $user || ! $user->hasSecurityQuestions()) {
            return redirect()->route('admin.password.request')->withErrors(['email' => 'The provided details do not match our records.']);
        }

        if ($user->isResetLocked()) {
            return $fail('Too many failed attempts. Try again later.');
        }

        // Verify signature.
        $expires = (int) $validated['expires'];
        if ($expires < time()) {
            return redirect()->route('admin.password.request')->withErrors(['email' => 'The reset link has expired. Start over.']);
        }
        $expected = hash_hmac('sha256', $validated['email'].'|'.$expires, (string) config('app.key'));
        if (! hash_equals($expected, $validated['signed'])) {
            return redirect()->route('admin.password.request')->withErrors(['email' => 'Invalid reset token. Start over.']);
        }

        // Validate answers: all 3 must match.
        $stored = $user->security_questions;
        $answers = $validated['answers'];

        if (count($answers) !== count($stored)) {
            $user->recordFailedReset();

            return $fail('The provided details do not match our records.');
        }

        foreach ($stored as $i => $qa) {
            $given = $answers[$i] ?? null;
            if (! is_string($given) || ! Hash::check($this->normalizeAnswer($given), $qa['answer_hash'])) {
                $user->recordFailedReset();

                return $fail('The provided details do not match our records.');
            }
        }

        // All good — reset password.
        $user->forceFill([
            'password' => Hash::make($validated['password']),
        ])->save();

        $user->clearResetLockout();

        return redirect()->route('admin.login')->with('status', 'Your password has been reset. Sign in with your new password.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function normalizeAnswer(string $answer): string
    {
        return mb_strtolower(trim($answer));
    }
}
