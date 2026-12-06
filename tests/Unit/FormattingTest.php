<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class FormattingTest extends TestCase
{
    public function test_euro_uses_italian_formatting(): void
    {
        $this->assertSame('1.250,00 €', euro(1250));
        $this->assertSame('149,00 €', euro(149));
    }

    public function test_italian_date_uses_day_month_year(): void
    {
        $this->assertSame('12/03/2026', italian_date('2026-03-12'));
    }

    public function test_discount_percent_is_rounded(): void
    {
        $this->assertSame(21, discount_percent(189, 149));
    }
}
