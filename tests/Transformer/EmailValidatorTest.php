<?php

declare(strict_types=1);

namespace App\Tests\Transformer;

use App\Transformer\EmailValidator;
use PHPUnit\Framework\TestCase;

final class EmailValidatorTest extends TestCase
{
    private EmailValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new EmailValidator();
    }

    public function testValidEmails(): void
    {
        $validEmails = [
            'test@example.com',
            'user.name@domain.co.uk',
            'user+tag@example.org',
            'user123@test-domain.com',
        ];

        foreach ($validEmails as $email) {
            $this->assertTrue($this->validator->isValid($email), "Email '{$email}' should be valid");
        }
    }

    public function testInvalidEmails(): void
    {
        $invalidEmails = [
            'invalid-email',
            '@example.com',
            'user@',
            'user@.com',
            'user..name@example.com',
            '',
            'user@example',
        ];

        foreach ($invalidEmails as $email) {
            $this->assertFalse($this->validator->isValid($email), "Email '{$email}' should be invalid");
        }
    }
}
