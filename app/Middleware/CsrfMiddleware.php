<?php
namespace App\Middleware;
use App\Core\Csrf;
final class CsrfMiddleware { public static function verify(): void { if(in_array($_SERVER['REQUEST_METHOD'] ?? 'GET',['POST','PUT','PATCH','DELETE'],true)) Csrf::verify($_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null); } }
