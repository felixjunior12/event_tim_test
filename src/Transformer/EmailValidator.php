<?php

declare(strict_types=1);

namespace App\Transformer;

final class EmailValidator
{
    public function isValid(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}
