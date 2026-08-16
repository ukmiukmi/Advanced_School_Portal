<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\View;
use App\Services\RateLimiter;

final class AuthController
{
    public function showLogin(): void
    {
        View::render('auth/login', ['title' => 'Secure Login']);
    }

    public function login(): void
    {
        Csrf::verify($_POST['csrf_token'] ?? null);

        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL) ?: '';
        $password = (string) ($_POST['password'] ?? '');
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $rateKey = 'login:' . hash('sha256', strtolower($email) . '|' . $ip);

        if (RateLimiter::tooMany($rateKey, (int) config('app.login_max_attempts'), (int) config('app.login_decay_seconds'))) {
            http_response_code(429);
            View::render('errors/429', ['title' => 'Too many attempts']);
            return;
        }

        if (!$email || !$password || !Auth::attempt($email, $password, $ip, $userAgent)) {
            RateLimiter::hit($rateKey, (int) config('app.login_decay_seconds'));
            $_SESSION['_flash']['error'] = 'Invalid credentials or inactive account.';
            $_SESSION['_old'] = ['email' => $email];
            redirect('/login');
        }

        RateLimiter::clear($rateKey);
        redirect('/dashboard');
    }

    public function logout(): void
    {
        Csrf::verify($_POST['csrf_token'] ?? null);
        Auth::logout();
        redirect('/login');
    }
}
