<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    /**
     * The trusted proxies for this application.
     *
     * Only these peers may supply X-Forwarded-* headers. This used to be
     * '*', which trusts every hop: a client could send a different
     * X-Forwarded-For on each request, change $request->ip(), and never trip
     * the login throttle (verified: 9/9 attempts accepted with rotating
     * headers, 429 on the 6th with a fixed one).
     *
     * @var array<int, string>|string|null
     */
    protected $proxies = [];

    /**
     * Build the trusted list from config so a real proxy hop can be added
     * without editing this class.
     */
    public function __construct()
    {
        $configured = config('app.trusted_proxies', '127.0.0.1,::1');

        $this->proxies = is_array($configured)
            ? array_values($configured)
            : array_values(array_filter(array_map('trim', explode(',', (string) $configured))));
    }

    /**
     * The headers that should be used to detect proxies.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;
}
