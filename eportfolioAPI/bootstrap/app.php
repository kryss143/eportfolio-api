<?php

use App\Http\Middleware\EnsureSecurityQuestionsEnrolled;
use App\Http\Middleware\FlagDegradedResponse;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\TrustProxies;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => IsAdmin::class,
            'security_questions_enrolled' => EnsureSecurityQuestionsEnrolled::class,
        ]);

        $middleware->append(TrustProxies::class);

        // Marks responses answered from mock data so an outage is visible to
        // clients (X-Data-Source: mock) instead of looking like fresh data.
        $middleware->append(FlagDegradedResponse::class);

        // Authenticated users hitting a "guest"-only route (admin/login) are
        // sent to the dashboard instead of falling back to "/" (bug #7).
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));

        $middleware->redirectGuestsTo(fn () => route('admin.login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
