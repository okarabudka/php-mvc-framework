<?php

declare(strict_types=1);

namespace Tests\Models;

use App\Models\LoginForm;
use Okarabudka\PhpMvcCore\Application;
use Tests\TestCase;

final class LoginFormTest extends TestCase
{
    public function testRequiresAValidEmailAndAPassword(): void
    {
        $form = $this->form('not-an-email', '');

        self::assertFalse($form->validate());
        self::assertSame('This field must be a valid email address', $form->getFirstError('email'));
        self::assertSame('This field is required', $form->getFirstError('password'));
    }

    public function testLoginWithCorrectPassword(): void
    {
        $user = $this->createUser('ann@example.com', 'secret-password');

        self::assertTrue($this->form('ann@example.com', 'secret-password')->login());
        self::assertFalse(Application::isGuest());
        self::assertSame($user->id, $this->app->session->get('user'));
    }

    public function testWrongPassword(): void
    {
        $this->createUser('ann@example.com', 'secret-password');
        $form = $this->form('ann@example.com', 'wrong-password');

        self::assertFalse($form->login());
        self::assertSame(LoginForm::INVALID_CREDENTIALS, $form->getFirstError('password'));
        self::assertTrue(Application::isGuest());
    }

    public function testUnknownEmailGetsTheSameAnswerAsAWrongPassword(): void
    {
        // Otherwise the form tells anyone which addresses have an account.
        $form = $this->form('nobody@example.com', 'secret-password');

        self::assertFalse($form->login());
        self::assertSame(['password' => [LoginForm::INVALID_CREDENTIALS]], $form->errors);
    }

    private function form(string $email, string $password): LoginForm
    {
        $form = new LoginForm();
        $form->loadData(['email' => $email, 'password' => $password]);

        return $form;
    }
}
