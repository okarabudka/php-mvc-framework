<?php

declare(strict_types=1);

namespace Tests\Controllers;

use Tests\TestCase;

final class SiteControllerTest extends TestCase
{
    public function testHomeGreetsGuest(): void
    {
        $html = $this->request('GET', '/');

        self::assertStringContainsString('<title>Home</title>', $html);
        self::assertStringContainsString('Welcome, guest.', $html);
        self::assertStringContainsString('href="/login"', $html);
    }

    public function testHomeGreetsLoggedInUser(): void
    {
        $this->app->login($this->createUser());

        $html = $this->request('GET', '/');

        self::assertStringContainsString('Welcome, Ann Lee.', $html);
        self::assertStringContainsString('<form action="/logout" method="post"', $html);
        self::assertStringNotContainsString('href="/logout"', $html);
    }

    public function testContactsRendersEmptyForm(): void
    {
        $html = $this->request('GET', '/contacts');

        self::assertStringContainsString('<form action="" method="post">', $html);
        self::assertStringContainsString('name="subject"', $html);
        self::assertStringContainsString('<textarea name="body"', $html);
        self::assertStringContainsString('</form>', $html);
        self::assertStringNotContainsString('is-invalid', $html);
    }

    public function testContactFormCarriesTheCsrfToken(): void
    {
        $html = $this->request('GET', '/contacts');

        self::assertStringContainsString('name="_csrf" value="' . $this->app->session->csrfToken() . '"', $html);
    }

    public function testPostWithoutCsrfTokenIsRejected(): void
    {
        $html = $this->runApplication('POST', '/contacts', ['subject' => 'Hi', 'email' => 'a@b.cd', 'body' => 'Text']);

        self::assertSame(403, $this->app->response->getStatusCode());
        self::assertStringContainsString('The form has expired', $html);
        self::assertNull($this->app->response->getHeader('Location'));
    }

    public function testPostWithCsrfTokenIsAccepted(): void
    {
        $token = $this->app->session->csrfToken();

        $this->runApplication('POST', '/contacts', ['subject' => 'Hi', 'email' => 'a@b.cd', 'body' => 'Text', '_csrf' => $token]);

        self::assertSame('/contacts', $this->app->response->getHeader('Location'));
    }

    public function testInvalidContactShowsErrorsAndKeepsInput(): void
    {
        $html = $this->request('POST', '/contacts', ['subject' => '<b>Hi</b>', 'email' => 'nope', 'body' => 'Keep me']);

        self::assertStringContainsString('class="form-control is-invalid"', $html);
        self::assertStringContainsString('This field must be a valid email address', $html);
        self::assertStringContainsString('value="&lt;b&gt;Hi&lt;/b&gt;"', $html);
        self::assertStringContainsString('>Keep me</textarea>', $html);
        self::assertNull($this->app->response->getHeader('Location'));
    }

    public function testValidContactSetsFlashAndRedirects(): void
    {
        $html = $this->request('POST', '/contacts', ['subject' => 'Hi', 'email' => 'ann@example.com', 'body' => 'Text']);

        self::assertSame('', $html);
        self::assertSame('/contacts', $this->app->response->getHeader('Location'));
        self::assertSame('Thank you for contacting us.', $this->app->session->getFlash('success'));
    }
}
