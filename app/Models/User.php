<?php

declare(strict_types=1);

namespace App\Models;

use Okarabudka\PhpMvcCore\UserModel;

class User extends UserModel
{
    public const int STATUS_ACTIVE = 1;
    public const int STATUS_INACTIVE = 2;
    public const int STATUS_DELETED = 3;

    public int $id = 0;
    public string $firstname = '';
    public string $lastname = '';
    public string $email = '';
    public int $status = self::STATUS_INACTIVE;
    /** The password hash; RegisterForm hashes the plain password. */
    public string $password = '';

    public function primaryKey(): string
    {
        return 'id';
    }

    /**
     * Input is validated by the forms (RegisterForm, LoginForm), not by the entity.
     */
    public function rules(): array
    {
        return [];
    }

    public function tableName(): string
    {
        return 'users';
    }

    public function attributes(): array
    {
        return ['firstname', 'lastname', 'email', 'password', 'status'];
    }

    public function getDisplayName(): string
    {
        return $this->firstname . ' ' . $this->lastname;
    }
}
