<?php

namespace App\Support;

/**
 * Tracks whether the current request was answered from database/mock-data.json
 * because MongoDB was unreachable or empty.
 *
 * The public API keeps returning 200 with mock content so the portfolio site
 * stays up during an outage, but the response must not look like real data:
 * FlagDegradedResponse adds `X-Data-Source: mock` and logs a warning.
 */
final class DegradedMode
{
    private static bool $active = false;

    public static function mark(): void
    {
        self::$active = true;
    }

    public static function isActive(): bool
    {
        return self::$active;
    }

    public static function reset(): void
    {
        self::$active = false;
    }
}
