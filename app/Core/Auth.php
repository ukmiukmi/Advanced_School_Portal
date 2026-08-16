<?php

namespace App\Core;

use App\Repositories\UserRepository;
use App\Services\AuditLogger;

final class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['auth_user'] ?? null;
    }

    public static function id(): ?int
    {
        return self::user()['id'] ?? null;
    }

    public static function schoolId(): ?int
    {
        return self::user()['school_id'] ?? null;
    }

    public static function isSuperAdmin(): bool
    {
        return (self::user()['role_slug'] ?? '') === 'super_admin';
    }

    public static function attempt(string $email, string $password, string $ip, string $userAgent): bool
    {
        $pdo = Database::pdo();
        $users = new UserRepository($pdo);
        $audit = new AuditLogger($pdo);
        $user = $users->findActiveByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $audit->log(null, null, 'failed_login', 'users', null, null, ['email' => $email], $ip, $userAgent);
            return false;
        }

        $users->markLoggedIn((int) $user['id']);
        Session::regenerate();

        $_SESSION['auth_user'] = [
            'id' => (int) $user['id'],
            'school_id' => $user['school_id'] !== null ? (int) $user['school_id'] : null,
            'name' => $user['name'],
            'email' => $user['email'],
            'role_slug' => $user['role_slug'],
        ];

        $audit->log((int) $user['id'], $_SESSION['auth_user']['school_id'], 'login', 'users', (int) $user['id'], null, null, $ip, $userAgent);
        return true;
    }

    public static function logout(): void
    {
        $user = self::user();
        if ($user) {
            (new AuditLogger(Database::pdo()))->log($user['id'], $user['school_id'], 'logout', 'users', $user['id'], null, null, $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '');
        }

        Session::destroy();
    }
}
