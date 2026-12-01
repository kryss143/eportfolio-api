<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSecurityQuestionsEnrolled
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && method_exists($user, 'hasSecurityQuestions') && ! $user->hasSecurityQuestions()) {
            // Allow the enrollment routes themselves and logout.
            if (! $request->routeIs('admin.security-questions.*') && ! $request->routeIs('admin.logout')) {
                return redirect()->route('admin.security-questions.show');
            }
        }

        return $next($request);
    }
}
