<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\UserData;
use Generator;
use InvalidArgumentException;

final class CsvReader
{
    private const EXPECTED_COLUMNS = [
        'id',
        'first_name',
        'last_name',
        'email',
        'signup_date',
        'amount_spent',
        'country_code'
    ];

    public function __construct(
        private readonly string $filePath
    ) {
        if (!file_exists($filePath)) {
            throw new InvalidArgumentException("File not found: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new InvalidArgumentException("File is not readable: {$filePath}");
        }
    }

    /**
     * @return Generator<UserData>
     */
    public function read(): Generator
    {
        $handle = fopen($this->filePath, 'r');
        if ($handle === false) {
            throw new InvalidArgumentException("Could not open file: {$this->filePath}");
        }

        try {
            // Read and validate header
            $header = fgetcsv($handle);
            if ($header === false) {
                throw new InvalidArgumentException("Could not read CSV header");
            }

            $this->validateHeader($header);

            $lineNumber = 1;
            while (($row = fgetcsv($handle)) !== false) {
                $lineNumber++;

                try {
                    $userData = $this->parseRow($row, $header);
                    yield $userData;
                } catch (InvalidArgumentException $e) {
                    // Log invalid row but continue processing
                    error_log("Invalid row at line {$lineNumber}: {$e->getMessage()}");
                    continue;
                }
            }
        } finally {
            fclose($handle);
        }
    }

    private function validateHeader(array $header): void
    {
        if (count($header) !== count(self::EXPECTED_COLUMNS)) {
            throw new InvalidArgumentException(
                sprintf(
                    'Expected %d columns, got %d',
                    count(self::EXPECTED_COLUMNS),
                    count($header)
                )
            );
        }

        foreach (self::EXPECTED_COLUMNS as $index => $expectedColumn) {
            if (trim($header[$index]) !== $expectedColumn) {
                throw new InvalidArgumentException(
                    "Expected column '{$expectedColumn}' at position {$index}, got '{$header[$index]}'"
                );
            }
        }
    }

    private function parseRow(array $row, array $header): UserData
    {
        if (count($row) !== count($header)) {
            throw new InvalidArgumentException(
                sprintf(
                    'Row has %d columns, expected %d',
                    count($row),
                    count($header)
                )
            );
        }

        $data = array_combine($header, $row);
        if ($data === false) {
            throw new InvalidArgumentException('Failed to combine header with row data');
        }

        return UserData::fromArray($data);
    }
}
