<?php

declare(strict_types=1);

namespace App\Model;

final readonly class TransformedUserData
{
    public function __construct(
        public int $id,
        public string $firstName,
        public string $lastName,
        public string $email,
        public string $signupDate,
        public float $amountSpent,
        public string $country,
        public LoyaltyLevel $loyaltyLevel
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'signup_date' => $this->signupDate,
            'amount_spent' => $this->amountSpent,
            'country' => $this->country,
            'loyalty_level' => $this->loyaltyLevel->value,
        ];
    }
}
