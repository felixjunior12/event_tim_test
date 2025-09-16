<?php

declare(strict_types=1);

namespace App\Model;

final readonly class UserData
{
    public function __construct(
        public int $id,
        public string $firstName,
        public string $lastName,
        public string $email,
        public string $signupDate,
        public float $amountSpent,
        public string $countryCode
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            firstName: $data['first_name'],
            lastName: $data['last_name'],
            email: $data['email'],
            signupDate: $data['signup_date'],
            amountSpent: (float) $data['amount_spent'],
            countryCode: $data['country_code']
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'signup_date' => $this->signupDate,
            'amount_spent' => $this->amountSpent,
            'country_code' => $this->countryCode,
        ];
    }
}
