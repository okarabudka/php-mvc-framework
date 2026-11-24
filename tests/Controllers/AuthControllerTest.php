<?php

declare(strict_types=1);

namespace Tests\Controllers;

use App\Models\User;
use Okarabudka\PhpMvcCore\Application;
use Okarabudka\PhpMvcCore\Exception\ForbiddenException;
use Tests\TestCase;

final class AuthControllerTest extends TestCase
{
    public function testRegisterFormUsesAuthLayout(): void
    {
        $html = $this->request('GET', '/register');

        self::assertStringContainsString('<title>Register</title>', $html);
        self::assertStringContainsString('name="confirmPassword"', $html);
        self::assertStringNotContainsString('navbar', $html);
    }

    public function testRegisterCreatesUserAndRedirects(): void
    {
        $html = $this->request('POST', '/register', [
            'firstname' => 'Ann',
            'lastname' => 'Lee',
            'email' => 'ann@example.com',
            'password' => 'secret-password',
            'confirmPassword' => 'secret-password',
        ]);

        self::assertSame('', $html);
        self::assertSame('/', $this->app->response->getHeader('Location'));
        self::assertSame('Thank you for registering', $this->app->session->getFlash('success'));
        self::assertNotNull(new User()->findOne(['email' => 'ann@example.com']));
    }

    public function testInvalidRegistrationShowsErrors(): void
    {
        $html = $this->request('POST', '/register', ['firstname' => 'Ann', 'email' => 'ann@example.com']);

        self::assertStringContainsString('value="Ann"', $html);
        self::assertStringContainsString('is-invalid', $html);
        self::assertNull(new User()->findOne(['email' => 'ann@example.com']));
    }

    public function testLoginWithValidCredentialsRedirectsHome(): void
    {
        $this->createUser('ann@example.com', 'secret-password');

        $html = $this->request('POST', '/login', ['email' => 'ann@example.com', 'password' => 'secret-password']);

        self::assertSame('', $html);
        self::assertSame('/', $this->app->response->getHeader('Location'));
        self::assertFalse(Application::isGuest());
    }

    public function testLoginWithWrongPasswordShowsError(): void
    {
        $this->createUser('ann@example.com', 'secret-password');

        $html = $this->request('POST', '/login', ['email' => 'ann@example.com', 'password' => 'wrong-password']);

        self::assertStringContainsString('Email or password is incorrect', $html);
        self::assertTrue(Application::isGuest());
    }

    public function testProfileIsForbiddenForGuests(): void
    {
        $this->expectException(ForbiddenException::class);

        $this->request('GET', '/profile');
    }

    public function testProfileShowsLoggedInUser(): void
    {
        $this->app->login($this->createUser('ann@example.com'));

        $html = $this->request('GET', '/profile');

        self::assertStringContainsString('Ann Lee', $html);
        self::assertStringContainsString('ann@example.com', $html);
    }

    public function testLogout(): void
    {
        $this->app->login($this->createUser());

        $this->request('POST', '/logout');

        self::assertTrue(Application::isGuest());
        self::assertSame('/', $this->app->response->getHeader('Location'));
    }

    public function testLogoutIsNotReachableByGet(): void
    {
        // A link or an <img src="/logout"> on any page must not log the user out.
        $this->app->login($this->createUser());

        $this->runApplication('GET', '/logout');

        self::assertSame(404, $this->app->response->getStatusCode());
        self::assertFalse(Application::isGuest());
    }

    public function testUnknownPageRendersNotFound(): void
    {
        $html = $this->runApplication('GET', '/missing');

        self::assertSame(404, $this->app->response->getStatusCode());
        self::assertStringContainsString('404 - Page not found', $html);
    }

    public function testGuestOnProfileGets403Page(): void
    {
        $html = $this->runApplication('GET', '/profile');

        self::assertSame(403, $this->app->response->getStatusCode());
        self::assertStringContainsString('403 - You don&#039;t have permission', $html);
    }
}
