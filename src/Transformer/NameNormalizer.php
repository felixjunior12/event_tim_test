<?php

declare(strict_types=1);

namespace App\Transformer;

use App\Model\UserData;

final class NameNormalizer
{
    public function normalize(string $name): string
    {
        return ucwords(strtolower(trim($name)));
    }

    public function normalizeUserData(UserData $userData): UserData
    {
        return new UserData(
            id: $userData->id,
            firstName: $this->normalize($userData->firstName),
            lastName: $this->normalize($userData->lastName),
            email: $userData->email,
            signupDate: $userData->signupDate,
            amountSpent: $userData->amountSpent,
            countryCode: $userData->countryCode
        );
    }
}
