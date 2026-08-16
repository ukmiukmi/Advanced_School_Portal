<?php
namespace App\Core;
final class Csrf { public static function token(): string { return $_SESSION['_csrf'] ??= bin2hex(random_bytes(32)); } public static function field(): string { return '<input type="hidden" name="csrf_token" value="'.e(self::token()).'">'; } public static function verify(?string $token): void { if(!$token || !hash_equals($_SESSION['_csrf'] ?? '', $token)){ http_response_code(419); View::render('errors/419'); exit; } } }
