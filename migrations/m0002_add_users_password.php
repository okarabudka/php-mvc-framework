<?php

declare(strict_types=1);

namespace Migrations;

use Okarabudka\PhpMvcCore\Application;
use Okarabudka\PhpMvcCore\Db\Migration;

class m0002_add_users_password implements Migration
{
    public function up(): void
    {
        $db = Application::$app->db;
        $SQL = 'ALTER TABLE users ADD COLUMN password VARCHAR(512) NOT NULL ;';
        $db->pdo->exec($SQL);
    }

    public function down(): void
    {
        $db = Application::$app->db;
        $SQL = 'ALTER TABLE users DROP COLUMN password;';
        $db->pdo->exec($SQL);
    }
}
