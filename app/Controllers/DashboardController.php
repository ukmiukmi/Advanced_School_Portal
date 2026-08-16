<?php
namespace App\Controllers;
use App\Core\Auth; use App\Core\View; use App\Middleware\AuthMiddleware;
final class DashboardController { public function index(): void { AuthMiddleware::requireLogin(); View::render('dashboard/index',['user'=>Auth::user()]); } }
