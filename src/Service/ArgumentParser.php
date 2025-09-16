<?php

declare(strict_types=1);

namespace App\Service;

final class ArgumentParser
{
    private array $options = [];

    public function __construct(array $argv)
    {
        $this->parseArguments($argv);
    }

    public function getInputFile(): string
    {
        return $this->options['input'] ?? 'input.csv';
    }

    public function getOutputFile(): string
    {
        return $this->options['output'] ?? 'output.json';
    }

    public function getCountriesFile(): string
    {
        return $this->options['countries'] ?? 'countries.json';
    }

    public function showHelp(): bool
    {
        return isset($this->options['help']) || isset($this->options['h']);
    }

    public function printHelp(): void
    {
        echo "CSV to JSON Data Transformer\n\n";
        echo "Usage: php transform.php [options]\n\n";
        echo "Options:\n";
        echo "  --input=FILE      Input CSV file (default: input.csv)\n";
        echo "  --output=FILE     Output JSON file (default: output.json)\n";
        echo "  --countries=FILE  Countries mapping file (default: countries.json)\n";
        echo "  --help, -h        Show this help message\n\n";
        echo "Example:\n";
        echo "  php transform.php --input=/app/input.csv --output=/app/output.json\n";
    }

    private function parseArguments(array $argv): void
    {
        foreach ($argv as $arg) {
            if (str_starts_with($arg, '--')) {
                $this->parseLongOption($arg);
            } elseif (str_starts_with($arg, '-')) {
                $this->parseShortOption($arg);
            }
        }
    }

    private function parseLongOption(string $arg): void
    {
        $arg = substr($arg, 2); // Remove '--'

        if (str_contains($arg, '=')) {
            [$key, $value] = explode('=', $arg, 2);
            $this->options[$key] = $value;
        } else {
            $this->options[$arg] = true;
        }
    }

    private function parseShortOption(string $arg): void
    {
        $arg = substr($arg, 1); // Remove '-'
        $this->options[$arg] = true;
    }
}
