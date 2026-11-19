<?php

declare(strict_types=1);

namespace Tests\Models;

use App\Models\User;
use Tests\TestCase;

final class UserTest extends TestCase
{
    public function testValidRegistration(): void
    {
        $user = $this->user();

        self::assertTrue($user->validate(), implode(', ', array_merge(...array_values($user->errors))));
    }

    public function testRequiredFields(): void
    {
        $user = new User();

        self::assertFalse($user->validate());
        self::assertSame(['firstname', 'lastname', 'email', 'password', 'confirmPassword'], array_keys($user->errors));
    }

    public function testPasswordLengthAndConfirmation(): void
    {
        $short = $this->user(['password' => 'short', 'confirmPassword' => 'short']);
        self::assertFalse($short->validate());
        self::assertSame('Min length of this field must be 8', $short->getFirstError('password'));

        $mismatch = $this->user(['confirmPassword' => 'something-else']);
        self::assertFalse($mismatch->validate());
        self::assertSame('This field must be the same as Password', $mismatch->getFirstError('confirmPassword'));
    }

    public function testEmailMustBeUnique(): void
    {
        $this->createUser('taken@example.com');

        $user = $this->user(['email' => 'taken@example.com']);

        self::assertFalse($user->validate());
        self::assertSame('Record with this Email already exists', $user->getFirstError('email'));
    }

    public function testSaveHashesPasswordAndStoresInactiveUser(): void
    {
        $user = $this->createUser('ann@example.com', 'secret-password');

        $stored = new User()->findOne(['email' => 'ann@example.com']);

        self::assertNotNull($stored);
        self::assertSame($user->id, $stored->id);
        self::assertSame(User::STATUS_INACTIVE, $stored->status);
        self::assertNotSame('secret-password', $stored->password);
        self::assertTrue(password_verify('secret-password', $stored->password));
        self::assertSame('Ann Lee', $stored->getDisplayName());
    }

    /**
     * @param array<string, string> $overrides
     */
    private function user(array $overrides = []): User
    {
        $user = new User();
        $user->loadData($overrides + [
            'firstname' => 'Ann',
            'lastname' => 'Lee',
            'email' => 'ann@example.com',
            'password' => 'secret-password',
            'confirmPassword' => 'secret-password',
        ]);

        return $user;
    }
}
