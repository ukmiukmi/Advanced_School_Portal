<?php
namespace App\Middleware;
use App\Core\Auth; use App\Core\View;
final class AuthMiddleware { public static function requireLogin(): void { if(!Auth::user()) redirect('/login'); } public static function requireGuest(): void { if(Auth::user()) redirect('/dashboard'); } }
