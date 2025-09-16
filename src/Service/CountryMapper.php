<?php

declare(strict_types=1);

namespace App\Service;

use InvalidArgumentException;
use RuntimeException;

final class CountryMapper
{
    private array $countryMap = [];

    public function __construct(
        private readonly string $countriesFilePath
    ) {
        $this->loadCountries();
    }

    public function getCountryName(string $countryCode): string
    {
        $normalizedCode = strtoupper(trim($countryCode));

        if (!isset($this->countryMap[$normalizedCode])) {
            throw new InvalidArgumentException("Unknown country code: {$countryCode}");
        }

        return $this->countryMap[$normalizedCode];
    }

    private function loadCountries(): void
    {
        if (!file_exists($this->countriesFilePath)) {
            throw new RuntimeException("Countries file not found: {$this->countriesFilePath}");
        }

        $content = file_get_contents($this->countriesFilePath);
        if ($content === false) {
            throw new RuntimeException("Could not read countries file: {$this->countriesFilePath}");
        }

        $countries = json_decode($content, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException("Invalid JSON in countries file: " . json_last_error_msg());
        }

        if (!is_array($countries)) {
            throw new RuntimeException("Countries file must contain a JSON object");
        }

        $this->countryMap = array_change_key_case($countries, CASE_UPPER);
    }
}
