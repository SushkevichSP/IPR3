<?php

namespace App;

class DiscountCalculator
{
    /**
     * Coupon codes mapped to percentage discounts.
     *
     * @var array<string, float>
     */
    private array $couponRules = [
        'SUMMER10' => 10.0,
        'WELCOME5' => 5.0,
        'VIP20' => 20.0,
    ];

    /**
     * Calculate price after applying a percentage discount.
     *
     * @param float $price            Base price, must be non-negative.
     * @param float $discountPercent  Discount percent between 0 and 100 inclusive.
     *
     * @return float Discounted price rounded to 2 decimals.
     */
    public function calculate(float $price, float $discountPercent): float
    {
        if ($price < 0) {
            throw new \InvalidArgumentException('Price must be non-negative.');
        }

        if ($discountPercent < 0 || $discountPercent > 100) {
            throw new \InvalidArgumentException('Discount percent must be between 0 and 100.');
        }

        $multiplier = 1 - ($discountPercent / 100);

        return round($price * $multiplier, 2);
    }

    /**
     * Apply coupon by code using predefined percentage rules.
     *
     * @param float  $price      Base price, must be non-negative.
     * @param string $couponCode Coupon code that maps to a discount rule.
     *
     * @return float Discounted price using coupon rule.
     */
    public function applyCoupon(float $price, string $couponCode): float
    {
        if ($couponCode === '') {
            throw new \InvalidArgumentException('Coupon code cannot be empty.');
        }

        if (!array_key_exists($couponCode, $this->couponRules)) {
            throw new \InvalidArgumentException('Unknown coupon code.');
        }

        $discountPercent = $this->couponRules[$couponCode];

        return $this->calculate($price, $discountPercent);
    }
}


