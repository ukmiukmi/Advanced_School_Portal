<?php

namespace App\Core;

use App\Repositories\PermissionRepository;

final class Authorization
{
    public static function can(string $permission): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        if ($user['role_slug'] === 'super_admin') {
            return true;
        }

        return (new PermissionRepository(Database::pdo()))->roleHasPermission($user['role_slug'], $permission, $user['school_id']);
    }

    public static function require(string $permission): void
    {
        if (!self::can($permission)) {
            http_response_code(403);
            View::render('errors/403', ['title' => 'Forbidden']);
            exit;
        }
    }
}
