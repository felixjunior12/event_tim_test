<?php

declare(strict_types=1);

namespace App\Transformer;

final class AmountProcessor
{
    private const MIN_AMOUNT = 10.0;

    public function process(float $amount): ?float
    {
        $rounded = round($amount, 2);

        if ($rounded < self::MIN_AMOUNT) {
            return null;
        }

        return $rounded;
    }
}
