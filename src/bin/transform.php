<?php

declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Model\TransformedUserData;
use App\Service\ArgumentParser;
use App\Service\CsvReader;
use App\Service\CountryMapper;
use App\Service\JsonWriter;
use App\Transformer\AmountProcessor;
use App\Transformer\DateConverter;
use App\Transformer\EmailValidator;
use App\Transformer\NameNormalizer;
use App\Transformer\UserDataTransformer;

/**
 * @return Generator<TransformedUserData>
 */
function transformUserData(
    CsvReader $csvReader,
    UserDataTransformer $transformer
): Generator {
    foreach ($csvReader->read() as $userData) {
        $transformed = $transformer->transform($userData);
        if ($transformed !== null) {
            yield $transformed;
        }
    }
}

function main(): int
{
    try {
        global $argv;
        $argumentParser = new ArgumentParser($argv ?? []);

        if ($argumentParser->showHelp()) {
            $argumentParser->printHelp();
            return 0;
        }

        $inputFile = $argumentParser->getInputFile();
        $outputFile = $argumentParser->getOutputFile();
        $countriesFile = $argumentParser->getCountriesFile();

        echo "Starting CSV to JSON transformation...\n";
        echo "Input file: {$inputFile}\n";
        echo "Output file: {$outputFile}\n";
        echo "Countries file: {$countriesFile}\n\n";

        // Initialize services
        $csvReader = new CsvReader($inputFile);
        $countryMapper = new CountryMapper($countriesFile);
        $jsonWriter = new JsonWriter($outputFile);

        // Initialize transformers
        $nameNormalizer = new NameNormalizer();
        $emailValidator = new EmailValidator();
        $dateConverter = new DateConverter();
        $amountProcessor = new AmountProcessor();

        $transformer = new UserDataTransformer(
            $nameNormalizer,
            $emailValidator,
            $dateConverter,
            $amountProcessor,
            $countryMapper
        );

        // Process data
        $transformedDataGenerator = transformUserData($csvReader, $transformer);
        $jsonWriter->writeAll($transformedDataGenerator);

        echo "Transformation completed successfully!\n";
        echo "Output written to: {$outputFile}\n";

        return 0;
    } catch (Throwable $e) {
        echo "Error: " . $e->getMessage() . "\n";
        echo "File: " . $e->getFile() . "\n";
        echo "Line: " . $e->getLine() . "\n";
        return 1;
    }
}

exit(main());
