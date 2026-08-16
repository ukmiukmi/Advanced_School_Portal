<?php

namespace App\Core;

use RuntimeException;

final class Tenant
{
    public static function currentSchoolId(): int
    {
        $schoolId = Auth::schoolId();
        if (!$schoolId) {
            throw new RuntimeException('Tenant context required for school-scoped operation.');
        }

        return $schoolId;
    }

    public static function scopeSql(string $alias = ''): string
    {
        if (Auth::isSuperAdmin()) {
            return '1 = 1';
        }

        $column = ($alias !== '' ? rtrim($alias, '.') . '.' : '') . 'school_id';
        return $column . ' = :tenant_school_id';
    }

    public static function bind(array $params = []): array
    {
        if (!Auth::isSuperAdmin()) {
            $params['tenant_school_id'] = self::currentSchoolId();
        }

        return $params;
    }

    public static function assertSchool(?int $recordSchoolId): void
    {
        if (!Auth::isSuperAdmin() && $recordSchoolId !== self::currentSchoolId()) {
            http_response_code(403);
            View::render('errors/403', ['title' => 'Forbidden']);
            exit;
        }
    }
}
