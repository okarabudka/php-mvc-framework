<?php

declare(strict_types=1);

use Okarabudka\PhpMvcCore\Application;
use Okarabudka\PhpMvcCore\Router;

/** @var Application $app */
$app = require dirname(__DIR__) . '/bootstrap.php';

/** @var Closure(Router): void $routes */
$routes = require dirname(__DIR__) . '/routes.php';
$routes($app->router);

$app->run();
