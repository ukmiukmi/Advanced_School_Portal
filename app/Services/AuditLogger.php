<?php

namespace App\Services;

use PDO;
use Throwable;

final class AuditLogger
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function log(?int $userId, ?int $schoolId, string $action, string $entity, ?int $entityId, mixed $old, mixed $new, string $ip, string $userAgent): void
    {
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO audit_logs (user_id, school_id, action, entity_type, entity_id, old_values, new_values, ip_address, user_agent, created_at)
                 VALUES (:user_id, :school_id, :action, :entity_type, :entity_id, :old_values, :new_values, :ip_address, :user_agent, NOW())'
            );

            $stmt->execute([
                'user_id' => $userId,
                'school_id' => $schoolId,
                'action' => $action,
                'entity_type' => $entity,
                'entity_id' => $entityId,
                'old_values' => $old !== null ? json_encode($old, JSON_THROW_ON_ERROR) : null,
                'new_values' => $new !== null ? json_encode($new, JSON_THROW_ON_ERROR) : null,
                'ip_address' => $ip,
                'user_agent' => mb_substr($userAgent, 0, 500),
            ]);
        } catch (Throwable $exception) {
            error_log('Audit log failure: ' . $exception->getMessage());
        }
    }
}
