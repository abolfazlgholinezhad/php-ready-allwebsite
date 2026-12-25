<?php

namespace Tests\Unit;

use App\Support\Jalali;
use Illuminate\Support\Carbon;
use InvalidArgumentException;
use Tests\TestCase;

class JalaliTest extends TestCase
{
    public function test_gregorian_date_formats_to_jalali(): void
    {
        $date = Carbon::parse('2026-12-25 10:30:00', 'UTC');

        $this->assertSame('1405/10/04', Jalali::format($date));
        $this->assertSame('جمعه ۴ دی ۱۴۰۵ - ۱۴:۰۰', Jalali::format($date, 'l j F Y - H:i', true));
        $this->assertNull(Jalali::format(null));
    }

    public function test_carbon_to_jalali_macro_works(): void
    {
        $date = Carbon::parse('2026-12-25 10:30:00', 'UTC');

        $this->assertSame('1405/10/04', $date->toJalali());
        $this->assertSame('۱۴۰۵/۱۰/۰۴', $date->toJalali('Y/m/d', true));
    }

    public function test_jalali_date_string_parses_to_gregorian_carbon(): void
    {
        $parsed = Jalali::parse('۱۴۰۵/۱۰/۰۴');

        $this->assertSame('2026-12-25', $parsed->toDateString());
    }

    public function test_invalid_jalali_date_throws_exception(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Jalali::parse('invalid-date');
    }

    public function test_digit_conversion_helpers(): void
    {
        $this->assertSame('۰۱۲۳۴۵۶۷۸۹', Jalali::toPersianDigits('0123456789'));
        $this->assertSame('01234567890123456789', Jalali::toEnglishDigits('۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩'));
    }
}
