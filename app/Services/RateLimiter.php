<?php

namespace App\Services;

final class RateLimiter
{
    public static function tooMany(string $key, int $maxAttempts, int $decaySeconds): bool
    {
        $bucket = self::bucket($key, $decaySeconds);
        return $bucket['count'] >= $maxAttempts;
    }

    public static function hit(string $key, int $decaySeconds): void
    {
        $bucket = self::bucket($key, $decaySeconds);
        $bucket['count']++;
        $_SESSION['_rate_limits'][$key] = $bucket;
    }

    public static function clear(string $key): void
    {
        unset($_SESSION['_rate_limits'][$key]);
    }

    private static function bucket(string $key, int $decaySeconds): array
    {
        $bucket = $_SESSION['_rate_limits'][$key] ?? [
            'count' => 0,
            'expires_at' => time() + $decaySeconds,
        ];

        if (time() > $bucket['expires_at']) {
            $bucket = [
                'count' => 0,
                'expires_at' => time() + $decaySeconds,
            ];
        }

        $_SESSION['_rate_limits'][$key] = $bucket;
        return $bucket;
    }
}
