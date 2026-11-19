<?php

declare(strict_types=1);

namespace App\Models;

use Okarabudka\PhpMvcCore\Model;

class ContactForm extends Model
{
    public string $subject = '';
    public string $email = '';
    public string $body = '';

    public function rules(): array
    {
        return [
            'subject' => [self::RULE_REQUIRED],
            'email' => [self::RULE_REQUIRED, self::RULE_EMAIL],
            'body' => [self::RULE_REQUIRED],
        ];
    }

    public function labels(): array
    {
        return [
            'subject' => 'Subject',
            'email' => 'Email',
            'body' => 'Body',
        ];
    }

    /**
     * The demo does not send mail; a real application would hand the message to a mailer here.
     */
    public function send(): bool
    {
        return true;
    }
}
