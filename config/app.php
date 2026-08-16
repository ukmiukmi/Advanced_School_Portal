<?php
return [
    'name' => env('APP_NAME', 'Advanced School Portal'),
    'env' => env('APP_ENV', 'production'),
    'debug' => filter_var(env('APP_DEBUG', false), FILTER_VALIDATE_BOOLEAN),
    'url' => env('APP_URL', 'http://localhost'),
    'timezone' => env('APP_TIMEZONE', 'UTC'),
    'key' => env('APP_KEY', ''),
    'session_lifetime' => (int) env('SESSION_LIFETIME', 7200),
    'session_secure' => filter_var(env('SESSION_SECURE', true), FILTER_VALIDATE_BOOLEAN),
    'login_max_attempts' => (int) env('LOGIN_MAX_ATTEMPTS', 5),
    'login_decay_seconds' => (int) env('LOGIN_DECAY_SECONDS', 900),
];
