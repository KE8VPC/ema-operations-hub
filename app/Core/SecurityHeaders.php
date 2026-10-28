<?php
declare(strict_types=1);
namespace App\Core;

final class SecurityHeaders
{
    // Deliberately avoid script/connect/frame source allowlists here: map,
    // media and provider workflows require separate compatibility acceptance.
    public const BASELINE_CSP = "base-uri 'self'; object-src 'none'; frame-ancestors 'self'";

    public static function send(): void
    {
        if (headers_sent()) return;
        // Additional policies intersect with an earlier policy rather than
        // replacing a stronger one. Dedicated dashboard routes retain their
        // existing, stricter response policy.
        header('Content-Security-Policy: '.self::BASELINE_CSP, false);
    }
}
