<?php

declare(strict_types=1);

namespace App\Transformer;

use DateTime;
use DateTimeZone;
use InvalidArgumentException;

final class DateConverter
{
    public function convertToIso8601Utc(string $dateString): string
    {
        try {
            $date = new DateTime($dateString);
            $date->setTimezone(new DateTimeZone('UTC'));
            return $date->format('c'); // ISO 8601 format
        } catch (\Exception $e) {
            throw new InvalidArgumentException("Invalid date format: {$dateString}", 0, $e);
        }
    }
}
