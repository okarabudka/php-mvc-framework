<?php

declare(strict_types=1);

namespace App\Models;

use Okarabudka\PhpMvcCore\Application;
use Okarabudka\PhpMvcCore\Model;

class LoginForm extends Model
{
    public string $email = '';
    public string $password = '';

    public function rules(): array
    {
        return [
            'email' => [self::RULE_REQUIRED, self::RULE_EMAIL],
            'password' => [self::RULE_REQUIRED],
        ];
    }

    public function login(): bool
    {
        $user = new User()->findOne(['email' => $this->email]);
        if ($user === null) {
            $this->addError('email', 'User does not exist with this email');

            return false;
        }

        if (!password_verify($this->password, $user->password)) {
            $this->addError('password', 'Password is incorrect');

            return false;
        }

        return Application::$app->login($user);
    }

    public function labels(): array
    {
        return [
            'email' => 'Email',
            'password' => 'Password',
        ];
    }
}
