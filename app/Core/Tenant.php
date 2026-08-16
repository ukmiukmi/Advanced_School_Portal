<?php
namespace App\Core;
final class Tenant { public static function currentSchoolId(): int { $id=Auth::schoolId(); if(!$id){ throw new \RuntimeException('Tenant context required for school-scoped operation.'); } return $id; } public static function scopeSql(string $alias=''): string { $column=($alias ? rtrim($alias,'.').'.' : '').'school_id'; return Auth::isSuperAdmin() ? '1=1' : "$column = :tenant_school_id"; } public static function bind(array $params=[]): array { if(!Auth::isSuperAdmin()) $params['tenant_school_id']=self::currentSchoolId(); return $params; } }
