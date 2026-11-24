<?php

declare(strict_types=1);

namespace App\Models;

use Okarabudka\PhpMvcCore\Application;
use Okarabudka\PhpMvcCore\Model;

class LoginForm extends Model
{
    public const string INVALID_CREDENTIALS = 'Email or password is incorrect';

    /** Verified for unknown emails, so they take as long as a wrong password. */
    private const string DUMMY_HASH = '$2y$12$1gQOi9kDdmEtltMl.sX4QO9/0VSWsXLDXOfNGSOTYTQzYNFZ3rcnW';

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
        // One answer for both cases, so the form does not reveal which emails have an account.
        if (!password_verify($this->password, $user->password ?? self::DUMMY_HASH) || $user === null) {
            $this->addError('password', self::INVALID_CREDENTIALS);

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
