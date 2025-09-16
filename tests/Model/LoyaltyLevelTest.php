<?php

declare(strict_types=1);

namespace App\Tests\Model;

use App\Model\LoyaltyLevel;
use PHPUnit\Framework\TestCase;

final class LoyaltyLevelTest extends TestCase
{
    public function testFromAmountSpent(): void
    {
        $this->assertEquals(LoyaltyLevel::BRONZE, LoyaltyLevel::fromAmountSpent(50.0));
        $this->assertEquals(LoyaltyLevel::BRONZE, LoyaltyLevel::fromAmountSpent(99.99));
        $this->assertEquals(LoyaltyLevel::SILVER, LoyaltyLevel::fromAmountSpent(100.0));
        $this->assertEquals(LoyaltyLevel::SILVER, LoyaltyLevel::fromAmountSpent(250.0));
        $this->assertEquals(LoyaltyLevel::SILVER, LoyaltyLevel::fromAmountSpent(500.0));
        $this->assertEquals(LoyaltyLevel::GOLD, LoyaltyLevel::fromAmountSpent(500.01));
        $this->assertEquals(LoyaltyLevel::GOLD, LoyaltyLevel::fromAmountSpent(1000.0));
    }

    public function testValues(): void
    {
        $this->assertEquals('Bronze', LoyaltyLevel::BRONZE->value);
        $this->assertEquals('Silver', LoyaltyLevel::SILVER->value);
        $this->assertEquals('Gold', LoyaltyLevel::GOLD->value);
    }
}
