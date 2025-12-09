<?php

namespace App\Tests;

use App\DiscountCalculator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class DiscountCalculatorTest extends TestCase
{
    private DiscountCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new DiscountCalculator();
    }

    public function testCalculateWithValidPercent(): void
    {
        $this->assertEquals(85.0, $this->calculator->calculate(100, 15));
    }

    public function testCalculateWithZeroPercent(): void
    {
        $this->assertEquals(199.99, $this->calculator->calculate(199.99, 0));
    }

    public function testCalculateWithHundredPercent(): void
    {
        $this->assertEquals(0.0, $this->calculator->calculate(50, 100));
    }

    public function testCalculateRoundsToTwoDecimals(): void
    {
        $this->assertEquals(87.49, $this->calculator->calculate(99.99, 12.5));
    }

    public function testCalculateWithNegativePriceThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->calculate(-10, 10);
    }

    public function testCalculateWithPercentBelowZeroThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->calculate(10, -1);
    }

    public function testCalculateWithPercentAboveHundredThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->calculate(10, 101);
    }

    /**
     * @dataProvider couponProvider
     */
    public function testApplyCouponUsesRule(string $couponCode, float $price, float $expected): void
    {
        $this->assertEquals($expected, $this->calculator->applyCoupon($price, $couponCode));
    }

    public function testApplyCouponWithUnknownCodeThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->applyCoupon(50, 'BLACKFRIDAY');
    }

    public function testApplyCouponWithEmptyCodeThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->applyCoupon(50, '');
    }

    public static function couponProvider(): array
    {
        return [
            ['SUMMER10', 200.0, 180.0],
            ['WELCOME5', 100.0, 95.0],
            ['VIP20', 80.0, 64.0],
        ];
    }
}


