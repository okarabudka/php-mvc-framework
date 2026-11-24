<?php

declare(strict_types=1);

use App\Models\RegisterForm;
use App\Models\User;
use Okarabudka\PhpMvcCore\Application;

// Creates the demo user once; running it again changes nothing.
const DEMO_EMAIL = 'demo@example.com';
const DEMO_PASSWORD = 'demo-password';

/** @var Application $app */
$app = require __DIR__ . '/bootstrap.php';

if (new User()->findOne(['email' => DEMO_EMAIL]) !== null) {
    echo 'Demo user ' . DEMO_EMAIL . ' already exists' . PHP_EOL;

    return;
}

$form = new RegisterForm();
$form->loadData([
    'firstname' => 'Demo',
    'lastname' => 'User',
    'email' => DEMO_EMAIL,
    'password' => DEMO_PASSWORD,
]);
$form->register();
echo 'Created demo user ' . DEMO_EMAIL . ' / ' . DEMO_PASSWORD . PHP_EOL;
