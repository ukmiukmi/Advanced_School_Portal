<?php
namespace App\Repositories;
use PDO;
final class PermissionRepository { public function __construct(private PDO $pdo) {} public function roleHasPermission(string $roleSlug,string $permission): bool { $sql='SELECT 1 FROM roles r JOIN role_permissions rp ON rp.role_id=r.id JOIN permissions p ON p.id=rp.permission_id WHERE r.slug=:role AND p.slug=:permission LIMIT 1'; $stmt=$this->pdo->prepare($sql); $stmt->execute(['role'=>$roleSlug,'permission'=>$permission]); return (bool)$stmt->fetchColumn(); } }
