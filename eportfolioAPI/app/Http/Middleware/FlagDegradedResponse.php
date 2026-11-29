<?php

namespace App\Http\Middleware;

use App\Support\DegradedMode;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class FlagDegradedResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        // Long-lived workers (Octane, queue) reuse the process; never inherit
        // a previous request's verdict.
        DegradedMode::reset();

        $response = $next($request);

        if (DegradedMode::isActive()) {
            $response->headers->set('X-Data-Source', 'mock');
            $response->headers->set('X-Data-Degraded', 'mongo-unavailable');
            // Mock content must never be cached by a CDN or browser and then
            // served as if it were live data.
            $response->headers->set('Cache-Control', 'no-store, private');

            Log::warning('Response served from mock data: MongoDB unavailable.', [
                'method' => $request->method(),
                'path' => $request->path(),
            ]);
        }

        return $response;
    }
}
