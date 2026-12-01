<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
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
            // Audit post-mongo Bug 3 (2026-09-28): the role check is part of the
            // credential query, not a post-attempt branch. The previous flow
            // attempt() → check is_admin → logout + distinct "You do not have
            // admin access" error confirmed password validity to anyone probing
            // /admin/login with a valid non-admin account (free credential
            // oracle). Folding 'is_admin' into attempt() makes wrong-role take
            // the identical generic-failure path — note the boolean: Mongo
            // compares strictly, and the stored flag is a real bool, so int 1
            // would never match (verified live).
            if (Auth::attempt($credentials + ['is_admin' => true], $request->boolean('remember'))) {
                $request->session()->regenerate();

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
        return view('admin.auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (ConnectionException|AuthenticationException|MongoRuntimeException $e) {
            // MongoDB outages should not expose internals or 500 — fall
            // through to the generic broker status.
            $status = Password::RESET_THROTTLED;
        }

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('admin.auth.reset-password', [
            'request' => $request,
            'token' => $token,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        try {
            $status = Password::reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function ($user, string $password) {
                    $user->forceFill(['password' => $password])->save();
                }
            );
        } catch (ConnectionException|AuthenticationException|MongoRuntimeException $e) {
            $status = Password::INVALID_TOKEN;
        }

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('admin.login')->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
