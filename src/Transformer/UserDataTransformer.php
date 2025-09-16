<?php

declare(strict_types=1);

namespace App\Transformer;

use App\Model\UserData;
use App\Model\TransformedUserData;
use App\Model\LoyaltyLevel;
use App\Service\CountryMapper;

final class UserDataTransformer implements TransformerInterface
{
    public function __construct(
        private readonly NameNormalizer $nameNormalizer,
        private readonly EmailValidator $emailValidator,
        private readonly DateConverter $dateConverter,
        private readonly AmountProcessor $amountProcessor,
        private readonly CountryMapper $countryMapper
    ) {}

    public function transform(UserData $userData): ?TransformedUserData
    {
        // Validate email
        if (!$this->emailValidator->isValid($userData->email)) {
            return null;
        }

        // Process amount
        $processedAmount = $this->amountProcessor->process($userData->amountSpent);
        if ($processedAmount === null) {
            return null;
        }

        // Normalize names
        $normalizedUserData = $this->nameNormalizer->normalizeUserData($userData);

        // Convert date
        $isoDate = $this->dateConverter->convertToIso8601Utc($normalizedUserData->signupDate);

        // Map country code
        $countryName = $this->countryMapper->getCountryName($normalizedUserData->countryCode);

        // Determine loyalty level
        $loyaltyLevel = LoyaltyLevel::fromAmountSpent($processedAmount);

        return new TransformedUserData(
            id: $normalizedUserData->id,
            firstName: $normalizedUserData->firstName,
            lastName: $normalizedUserData->lastName,
            email: $normalizedUserData->email,
            signupDate: $isoDate,
            amountSpent: $processedAmount,
            country: $countryName,
            loyaltyLevel: $loyaltyLevel
        );
    }
}
