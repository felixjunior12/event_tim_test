<?php

declare(strict_types=1);

namespace App\Tests\Transformer;

use App\Transformer\AmountProcessor;
use PHPUnit\Framework\TestCase;

final class AmountProcessorTest extends TestCase
{
    private AmountProcessor $processor;

    protected function setUp(): void
    {
        $this->processor = new AmountProcessor();
    }

    public function testValidAmounts(): void
    {
        $this->assertEquals(10.0, $this->processor->process(10.0));
        $this->assertEquals(10.00, $this->processor->process(10.001));
        $this->assertEquals(100.50, $this->processor->process(100.5));
        $this->assertEquals(1000.00, $this->processor->process(1000.0));
    }

    public function testAmountsBelowMinimum(): void
    {
        $this->assertNull($this->processor->process(9.99));
        $this->assertNull($this->processor->process(5.0));
        $this->assertNull($this->processor->process(0.0));
        $this->assertNull($this->processor->process(-10.0));
    }

    public function testRounding(): void
    {
        $this->assertEquals(10.12, $this->processor->process(10.123));
        $this->assertEquals(10.13, $this->processor->process(10.125));
        $this->assertEquals(10.12, $this->processor->process(10.124));
    }
}
