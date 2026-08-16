<?php
use App\Controllers\AuthController; use App\Controllers\DashboardController;
$router->get('/', fn() => redirect('/login'));
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/dashboard', [DashboardController::class, 'index']);
