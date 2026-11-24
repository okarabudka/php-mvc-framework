<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\LoginForm;
use App\Models\RegisterForm;
use Okarabudka\PhpMvcCore\Application;
use Okarabudka\PhpMvcCore\Controller;
use Okarabudka\PhpMvcCore\Middlewares\AuthMiddleware;
use Okarabudka\PhpMvcCore\Request;
use Okarabudka\PhpMvcCore\Response;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->registerMiddleware(new AuthMiddleware(['profile']));
    }

    public function login(Request $request, Response $response): string
    {
        $loginForm = new LoginForm();
        if ($request->isPost()) {
            $loginForm->loadData($request->getBody());

            if ($loginForm->validate() && $loginForm->login()) {
                $response->redirect('/');

                return '';
            }
        }

        $this->setLayout('auth');

        return $this->render('login', [
            'model' => $loginForm,
        ]);
    }

    public function register(Request $request, Response $response): string
    {
        $this->setLayout('auth');

        $registerForm = new RegisterForm();

        if ($request->isPost()) {
            $registerForm->loadData($request->getBody());

            if ($registerForm->validate()) {
                $registerForm->register();
                Application::$app->session->setFlash('success', 'Thank you for registering');
                $response->redirect('/');

                return '';
            }
        }

        return $this->render('register', [
            'model' => $registerForm,
        ]);
    }

    public function logout(Request $request, Response $response): void
    {
        Application::$app->logout();
        $response->redirect('/');
    }

    public function profile(): string
    {
        return $this->render('profile', [
            'user' => Application::$app->user,
        ]);
    }
}
