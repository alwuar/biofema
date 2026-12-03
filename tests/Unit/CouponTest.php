<?php

namespace Tests\Unit;

use App\Models\Coupon;
use PHPUnit\Framework\TestCase;

class CouponTest extends TestCase
{
    public function test_percent_and_fixed_discounts_never_exceed_the_subtotal(): void
    {
        $percent = new Coupon(['type' => 'percent', 'value' => 15]);
        $fixed = new Coupon(['type' => 'fixed', 'value' => 500]);

        $this->assertEquals(150.0, $percent->discountFor(1000));
        $this->assertEquals(300.0, $fixed->discountFor(300));
    }
}
