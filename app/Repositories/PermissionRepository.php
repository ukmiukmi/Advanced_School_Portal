<?php

namespace App\Repositories;

use PDO;

final class PermissionRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function roleHasPermission(string $roleSlug, string $permission, ?int $schoolId): bool
    {
        $sql = <<<'SQL'
            SELECT 1
            FROM roles r
            INNER JOIN role_permissions rp ON rp.role_id = r.id
            INNER JOIN permissions p ON p.id = rp.permission_id
            WHERE r.slug = :role_slug
              AND p.slug = :permission
              AND (r.school_id IS NULL OR r.school_id = :school_id)
            LIMIT 1
        SQL;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'role_slug' => $roleSlug,
            'permission' => $permission,
            'school_id' => $schoolId,
        ]);

        return (bool) $stmt->fetchColumn();
    }
}
