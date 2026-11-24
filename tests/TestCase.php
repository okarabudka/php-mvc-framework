<?php

declare(strict_types=1);

namespace Tests;

use App\Models\RegisterForm;
use App\Models\User;
use Closure;
use Okarabudka\PhpMvcCore\Application;
use Okarabudka\PhpMvcCore\Request;
use Okarabudka\PhpMvcCore\Router;
use PHPUnit\Framework\TestCase as BaseTestCase;

/**
 * Boots the application with the real routes and views on a temporary SQLite database. Every request gets a fresh
 * Application, as in production, while the session and the database carry over. The users table is created here
 * because the migrations use MySQL syntax.
 */
abstract class TestCase extends BaseTestCase
{
    private const string USERS_TABLE = 'CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        email VARCHAR(255) NOT NULL UNIQUE,
        firstname VARCHAR(255) NOT NULL,
        lastname VARCHAR(255) NOT NULL,
        status TINYINT NOT NULL,
        password VARCHAR(512) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )';

    protected Application $app;

    private string $databaseFile;

    protected function setUp(): void
    {
        $_SESSION = [];
        $this->databaseFile = (string) tempnam(sys_get_temp_dir(), 'php-mvc-test');
        $this->app = $this->boot(new Request([], [], []));
        $this->app->db->pdo->exec(self::USERS_TABLE);
    }

    protected function tearDown(): void
    {
        unlink($this->databaseFile);
    }

    /**
     * Resolves one request through the router and returns the rendered body.
     *
     * @param array<string, string> $post
     */
    protected function request(string $method, string $uri, array $post = []): string
    {
        $this->app = $this->boot(new Request(['REQUEST_METHOD' => $method, 'REQUEST_URI' => $uri], [], $post));

        return $this->app->router->resolve();
    }

    /**
     * Runs one request through Application::run(), including the CSRF check and the error page, and returns the
     * output.
     *
     * @param array<string, string> $post
     */
    protected function runApplication(string $method, string $uri, array $post = []): string
    {
        $this->app = $this->boot(new Request(['REQUEST_METHOD' => $method, 'REQUEST_URI' => $uri], [], $post));
        ob_start();
        $this->app->run();

        return (string) ob_get_clean();
    }

    protected function createUser(string $email = 'ann@example.com', string $password = 'secret-password'): User
    {
        $form = new RegisterForm();
        $form->loadData([
            'firstname' => 'Ann',
            'lastname' => 'Lee',
            'email' => $email,
            'password' => $password,
        ]);

        return $form->register();
    }

    private function boot(Request $request): Application
    {
        $app = new Application(dirname(__DIR__), [
            'userClass' => User::class,
            'db' => ['dsn' => 'sqlite:' . $this->databaseFile],
        ], $request);

        /** @var Closure(Router): void $routes */
        $routes = require dirname(__DIR__) . '/routes.php';
        $routes($app->router);

        return $app;
    }
}
