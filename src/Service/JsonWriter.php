<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\TransformedUserData;
use Generator;
use InvalidArgumentException;
use RuntimeException;

final class JsonWriter
{
    private bool $isFirstItem = true;

    public function __construct(
        private readonly string $outputPath
    ) {
        $this->ensureOutputDirectory();
    }

    public function writeHeader(): void
    {
        $handle = $this->openFile();
        fwrite($handle, "[\n");
        fclose($handle);
    }

    public function writeItem(TransformedUserData $userData): void
    {
        $handle = $this->openFile('a');

        if (!$this->isFirstItem) {
            fwrite($handle, ",\n");
        }

        $json = json_encode($userData->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            fclose($handle);
            throw new RuntimeException('Failed to encode user data to JSON');
        }

        // Indent the JSON for proper formatting
        $indentedJson = $this->indentJson($json);
        fwrite($handle, $indentedJson);

        $this->isFirstItem = false;
        fclose($handle);
    }

    public function writeFooter(): void
    {
        $handle = $this->openFile('a');
        fwrite($handle, "\n]");
        fclose($handle);
    }

    /**
     * @param Generator<TransformedUserData> $userDataGenerator
     */
    public function writeAll(Generator $userDataGenerator): void
    {
        $this->writeHeader();

        foreach ($userDataGenerator as $userData) {
            $this->writeItem($userData);
        }

        $this->writeFooter();
    }

    private function openFile(string $mode = 'w')
    {
        $handle = fopen($this->outputPath, $mode);
        if ($handle === false) {
            throw new RuntimeException("Could not open output file: {$this->outputPath}");
        }

        return $handle;
    }

    private function ensureOutputDirectory(): void
    {
        $directory = dirname($this->outputPath);
        if (!is_dir($directory)) {
            if (!mkdir($directory, 0755, true)) {
                throw new RuntimeException("Could not create output directory: {$directory}");
            }
        }
    }

    private function indentJson(string $json): string
    {
        $lines = explode("\n", $json);
        $indentedLines = array_map(fn($line) => '    ' . $line, $lines);
        return implode("\n", $indentedLines);
    }
}
