<?php

declare(strict_types=1);

namespace Tests\Models;

use App\Models\ContactForm;
use PHPUnit\Framework\TestCase;

final class ContactFormTest extends TestCase
{
    public function testAllFieldsAreRequired(): void
    {
        $form = new ContactForm();

        self::assertFalse($form->validate());
        self::assertSame(['subject', 'email', 'body'], array_keys($form->errors));
    }

    public function testEmailMustBeValid(): void
    {
        $form = new ContactForm();
        $form->loadData(['subject' => 'Hi', 'email' => 'nope', 'body' => 'Text']);

        self::assertFalse($form->validate());
        self::assertSame('This field must be a valid email address', $form->getFirstError('email'));
    }

    public function testValidMessageIsSent(): void
    {
        $form = new ContactForm();
        $form->loadData(['subject' => 'Hi', 'email' => 'ann@example.com', 'body' => 'Text']);

        self::assertTrue($form->validate());
        self::assertTrue($form->send());
    }
}
