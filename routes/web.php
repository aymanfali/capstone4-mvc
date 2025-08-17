<?php

use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\UserController;
use App\Core\Router;

$router = new Router();

$router->get('/capstone4-mvc/public/auth/register', [AuthController::class, 'showRegister']);
$router->post('/capstone4-mvc/public/auth/register', [AuthController::class, 'register']);
$router->get('/capstone4-mvc/public/auth/login', [AuthController::class, 'showLogin']);
$router->post('/capstone4-mvc/public/auth/login', [AuthController::class, 'login']);
$router->get('/capstone4-mvc/public/auth/logout', [AuthController::class, 'logout']);

$router->get('/capstone4-mvc/public/home', [HomeController::class, 'index']);

$router->get('/capstone4-mvc/public/users', [UserController::class, 'index']);
$router->get('/capstone4-mvc/public/users/create', [UserController::class, 'create']);
$router->post('/capstone4-mvc/public/users', [UserController::class, 'store']);
$router->get('/capstone4-mvc/public/users/edit', [UserController::class, 'edit']);
$router->post('/capstone4-mvc/public/users/update', [UserController::class, 'update']);
$router->post('/capstone4-mvc/public/users/delete', [UserController::class, 'delete']);
