# PHP MVC Framework

[![CI](https://github.com/okarabudka/php-mvc-framework/actions/workflows/ci.yml/badge.svg)](https://github.com/okarabudka/php-mvc-framework/actions/workflows/ci.yml)

A small web application (home page, contact form, registration, login and a protected profile) built on
[php-mvc-framework-core](https://github.com/okarabudka/php-mvc-framework-core), an MVC framework core written from
scratch. One command starts it with a MySQL database, migrations and a demo user.

## Why it exists

The core library shows how an MVC framework works inside: routing, request and response, models with validation,
views, migrations, sessions and middleware. This application shows the same pieces from the user's side: how a
project is laid out on top of such a core, how controllers, form models and templates work together, and how the
whole thing is tested and run in Docker.

It was written in 2023 together with the core and brought up to date in 2026: PHP 8.5, core 2.0, a one-command
Docker setup, tests and CI.

## What you get

**A working app in one command.** `make up` builds the PHP 8.5 Apache image, starts MySQL 8.4, waits until the
database is healthy, installs dependencies, runs the migrations and creates a demo user. You only need Docker and
make.

**The usual web app flows.** Registration with validation (required fields, email format, unique email, password
length and confirmation) and password hashing, login with `password_verify`, session-based authentication, a profile
page that only logged-in users can open (403 otherwise), a contact form with flash messages, and an error page for
404/403/500.

**Safe output.** Templates and form fields HTML-escape everything they print; internal error messages are logged,
not shown.

**Tests and checks.** PHPUnit tests for the form models and for every controller action, run through the real
routes and views on SQLite. PHPStan at level max including the tests, PHP CS Fixer, and in GitHub Actions also a
Docker smoke test that logs in as the demo user, and a secret scan.

## How to use it

```bash
git clone https://github.com/okarabudka/php-mvc-framework.git && cd php-mvc-framework
make up
```

Open http://localhost:8080 and log in with the demo user:

| Email              | Password        |
|--------------------|-----------------|
| `demo@example.com` | `demo-password` |

If port 8080 (app) or 3307 (MySQL) is taken, change `HTTP_PORT` or `DB_PORT` in `.env` and run `make up` again.
`.env` is created from `.env.example` on the first run.

### Day-to-day work

| Target         | What it does                                                       |
|----------------|--------------------------------------------------------------------|
| `make up`      | Build and start containers, install dependencies, migrate and seed |
| `make down`    | Stop and remove containers (the database volume is kept)           |
| `make logs`    | Follow the container logs                                          |
| `make sh`      | Open a shell in the app container                                  |
| `make migrate` | Apply database migrations                                          |
| `make seed`    | Create the demo user (does nothing if it exists)                   |
| `make test`    | Run the PHPUnit tests                                              |
| `make stan`    | Run PHPStan                                                        |
| `make cs`      | Check code style                                                   |
| `make fix`     | Fix code style                                                     |
| `make check`   | Code style, PHPStan and tests                                      |
| `make help`    | List all targets                                                   |

Step debugging with Xdebug is opt-in: `docker compose build --build-arg INSTALL_XDEBUG=true app`.

## Architecture

```
public/index.php ─▶ bootstrap.php (.env, Application) ─▶ routes.php ─▶ Application::run()
                                                                         │
             Router ─▶ AuthMiddleware ─▶ SiteController / AuthController ─▶ models ─▶ views in layouts
```

| Path               | Contents                                                                          |
|--------------------|-----------------------------------------------------------------------------------|
| `public/index.php` | Front controller                                                                  |
| `bootstrap.php`    | Loads `.env` and creates the `Application`; shared by the web, migrations and seed |
| `routes.php`       | All routes, also used by the tests                                                |
| `app/Controllers/` | `SiteController` (home, contacts), `AuthController` (register, login, logout, profile) |
| `app/Models/`      | `User` (database model), `LoginForm`, `ContactForm`                               |
| `views/`           | Templates, the `main` and `auth` layouts and the error page                       |
| `migrations/`      | Numbered migrations, applied by `php migrations.php`                              |
| `seed.php`         | Creates the demo user                                                             |
| `tests/`           | Model and controller tests                                                        |
| `docker/`          | PHP 8.5 Apache image and MySQL configuration                                      |

The framework classes come from `okarabudka/php-mvc-framework-core` `^2.0`; its README explains the request cycle.

## Testing

```bash
make test
```

The tests boot the application with the real routes and views on a temporary SQLite database, so they need neither
MySQL nor network. Each request in a test creates a fresh `Application`, as a real request does, while the session
and the database carry over between requests.

## Status

Maintained.

## License

MIT, see [LICENSE](LICENSE).
