<?php

namespace App\Repositories;

use PDO;

final class UserRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findActiveByEmail(string $email): ?array
    {
        $sql = <<<'SQL'
            SELECT u.*, r.slug AS role_slug
            FROM users u
            INNER JOIN roles r ON r.id = u.role_id
            LEFT JOIN schools s ON s.id = u.school_id
            WHERE u.email = :email
              AND u.status = 'active'
              AND u.deleted_at IS NULL
              AND (u.locked_until IS NULL OR u.locked_until < NOW())
              AND (u.school_id IS NULL OR s.status = 'active')
            LIMIT 1
        SQL;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);

        return $stmt->fetch() ?: null;
    }

    public function markLoggedIn(int $userId): void
    {
        $stmt = $this->pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $userId]);
    }
}
