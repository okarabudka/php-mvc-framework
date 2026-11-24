<?php

declare(strict_types=1);

namespace Migrations;

use Okarabudka\PhpMvcCore\Application;
use Okarabudka\PhpMvcCore\Db\Migration;

class m0003_add_users_email_unique implements Migration
{
    public function up(): void
    {
        // The unique rule only checks before the insert; two parallel registrations both pass it.
        Application::$app->db->pdo->exec('ALTER TABLE users ADD UNIQUE INDEX users_email_unique (email)');
    }

    public function down(): void
    {
        Application::$app->db->pdo->exec('ALTER TABLE users DROP INDEX users_email_unique');
    }
}
