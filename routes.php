<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\SiteController;
use Okarabudka\PhpMvcCore\Router;

return static function (Router $router): void {
    $router->get('/', [SiteController::class, 'home']);
    $router->get('/contacts', [SiteController::class, 'contacts']);
    $router->post('/contacts', [SiteController::class, 'contacts']);

    $router->get('/login', [AuthController::class, 'login']);
    $router->post('/login', [AuthController::class, 'login']);
    $router->get('/register', [AuthController::class, 'register']);
    $router->post('/register', [AuthController::class, 'register']);
    $router->post('/logout', [AuthController::class, 'logout']);
    $router->get('/profile', [AuthController::class, 'profile']);
};
