<?php

declare(strict_types=1);

namespace App\Tests\Transformer;

use App\Model\UserData;
use App\Transformer\NameNormalizer;
use PHPUnit\Framework\TestCase;

final class NameNormalizerTest extends TestCase
{
    private NameNormalizer $normalizer;

    protected function setUp(): void
    {
        $this->normalizer = new NameNormalizer();
    }

    public function testNormalizeName(): void
    {
        $this->assertEquals('John', $this->normalizer->normalize('john'));
        $this->assertEquals('John', $this->normalizer->normalize('JOHN'));
        $this->assertEquals('John', $this->normalizer->normalize('  john  '));
        $this->assertEquals('John Doe', $this->normalizer->normalize('john doe'));
        $this->assertEquals('Mary Jane', $this->normalizer->normalize('MARY JANE'));
    }

    public function testNormalizeUserData(): void
    {
        $userData = new UserData(
            id: 1,
            firstName: '  john  ',
            lastName: 'DOE',
            email: 'john@example.com',
            signupDate: '2023-11-15',
            amountSpent: 100.0,
            countryCode: 'US'
        );

        $normalized = $this->normalizer->normalizeUserData($userData);

        $this->assertEquals('John', $normalized->firstName);
        $this->assertEquals('Doe', $normalized->lastName);
        $this->assertEquals(1, $normalized->id);
        $this->assertEquals('john@example.com', $normalized->email);
    }
}
