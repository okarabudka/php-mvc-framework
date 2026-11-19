<?php

declare(strict_types=1);

use Okarabudka\PhpMvcCore\Application;

/** @var Application $app */
$app = require __DIR__ . '/bootstrap.php';
$app->db->applyMigrations();
