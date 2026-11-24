<?php

declare(strict_types=1);

namespace Tests\Models;

use App\Models\RegisterForm;
use App\Models\User;
use Tests\TestCase;

final class RegisterFormTest extends TestCase
{
    public function testValidRegistration(): void
    {
        $form = $this->form();

        self::assertTrue($form->validate(), implode(', ', array_merge(...array_values($form->errors))));
    }

    public function testRequiredFields(): void
    {
        $form = new RegisterForm();

        self::assertFalse($form->validate());
        self::assertSame(['firstname', 'lastname', 'email', 'password', 'confirmPassword'], array_keys($form->errors));
    }

    public function testPasswordLengthAndConfirmation(): void
    {
        $short = $this->form(['password' => 'short', 'confirmPassword' => 'short']);
        self::assertFalse($short->validate());
        self::assertSame('Min length of this field must be 8', $short->getFirstError('password'));

        $mismatch = $this->form(['confirmPassword' => 'something-else']);
        self::assertFalse($mismatch->validate());
        self::assertSame('This field must be the same as Password', $mismatch->getFirstError('confirmPassword'));
    }

    public function testLongPassphrasesAreAccepted(): void
    {
        $passphrase = 'correct horse battery staple and a long tail';
        self::assertTrue($this->form(['password' => $passphrase, 'confirmPassword' => $passphrase])->validate());

        $tooLong = str_repeat('x', 65);
        $form = $this->form(['password' => $tooLong, 'confirmPassword' => $tooLong]);
        self::assertFalse($form->validate());
        self::assertSame('Max length of this field must be 64', $form->getFirstError('password'));
    }

    public function testEmailMustBeUnique(): void
    {
        $this->createUser('taken@example.com');

        $form = $this->form(['email' => 'taken@example.com']);

        self::assertFalse($form->validate());
        self::assertSame('Record with this Email already exists', $form->getFirstError('email'));
    }

    public function testRegisterStoresAnInactiveUserWithTheHashedPassword(): void
    {
        $user = $this->form()->register();

        $stored = new User()->findOne(['email' => 'ann@example.com']);

        self::assertNotNull($stored);
        self::assertSame($user->id, $stored->id);
        self::assertSame(User::STATUS_INACTIVE, $stored->status);
        self::assertNotSame('secret-password', $stored->password);
        self::assertTrue(password_verify('secret-password', $stored->password));
        self::assertSame('Ann Lee', $stored->getDisplayName());
    }

    public function testSavingTheUserAgainKeepsTheHash(): void
    {
        // The entity used to hash in save(), so every second save() hashed the hash.
        $user = $this->form()->register();
        $hash = $user->password;

        $user->email = 'copy@example.com';
        $user->save();

        self::assertSame($hash, new User()->findOne(['email' => 'copy@example.com'])?->password);
    }

    /**
     * @param array<string, string> $overrides
     */
    private function form(array $overrides = []): RegisterForm
    {
        $form = new RegisterForm();
        $form->loadData($overrides + [
            'firstname' => 'Ann',
            'lastname' => 'Lee',
            'email' => 'ann@example.com',
            'password' => 'secret-password',
            'confirmPassword' => 'secret-password',
        ]);

        return $form;
    }
}
