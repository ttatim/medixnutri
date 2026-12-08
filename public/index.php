<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Core\Auth;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\PatientController;
use App\Controllers\DietController;
use App\Controllers\EvolutionController;
use App\Controllers\AdminController;
use App\Controllers\ReceiptController;

$router = new Router();

// Public routes
$router->get('/', function () {
    if (Auth::check()) {
        header('Location: /dashboard');
        exit;
    }
    header('Location: /login');
    exit;
});

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);

// Protected routes
$router->get('/dashboard', [DashboardController::class, 'index']);

$router->get('/patients', [PatientController::class, 'index']);
$router->get('/patients/create', [PatientController::class, 'create']);
$router->post('/patients', [PatientController::class, 'store']);
$router->get('/patients/edit', [PatientController::class, 'edit']);
$router->post('/patients/update', [PatientController::class, 'update']);

$router->get('/diets', [DietController::class, 'index']);
$router->post('/diets', [DietController::class, 'store']);
$router->get('/diets/pdf', [DietController::class, 'pdf']);

$router->get('/evolutions', [EvolutionController::class, 'index']);
$router->post('/evolutions', [EvolutionController::class, 'store']);

$router->get('/receipts', [ReceiptController::class, 'index']);
$router->get('/receipts/create', [ReceiptController::class, 'create']);
$router->post('/receipts', [ReceiptController::class, 'store']);

// Admin
$router->get('/admin/users', [AdminController::class, 'users']);
$router->get('/admin/users/create', [AdminController::class, 'createUser']);
$router->post('/admin/users', [AdminController::class, 'storeUser']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
