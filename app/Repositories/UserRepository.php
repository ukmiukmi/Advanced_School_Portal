<?php
namespace App\Repositories;
use PDO;
final class UserRepository { public function __construct(private PDO $pdo) {} public function findActiveByEmail(string $email): ?array { $sql='SELECT u.*, r.slug role_slug FROM users u JOIN roles r ON r.id=u.role_id WHERE u.email = :email AND u.status = "active" AND (u.locked_until IS NULL OR u.locked_until < NOW()) LIMIT 1'; $stmt=$this->pdo->prepare($sql); $stmt->execute(['email'=>$email]); return $stmt->fetch() ?: null; } }
