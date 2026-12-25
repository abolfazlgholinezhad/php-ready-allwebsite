<?php

namespace App\Support;

use DateTimeInterface;
use Illuminate\Support\Carbon;
use InvalidArgumentException;

class Jalali
{
    /** @var array<int, string> */
    private const array MONTHS = [
        1 => 'فروردین',
        2 => 'اردیبهشت',
        3 => 'خرداد',
        4 => 'تیر',
        5 => 'مرداد',
        6 => 'شهریور',
        7 => 'مهر',
        8 => 'آبان',
        9 => 'آذر',
        10 => 'دی',
        11 => 'بهمن',
        12 => 'اسفند',
    ];

    /** @var array<int, string> */
    private const array WEEKDAYS = [
        0 => 'یکشنبه',
        1 => 'دوشنبه',
        2 => 'سه‌شنبه',
        3 => 'چهارشنبه',
        4 => 'پنج‌شنبه',
        5 => 'جمعه',
        6 => 'شنبه',
    ];

    /**
     * تبدیل تاریخ میلادی (Carbon / DateTime / رشته) به فرمت شمسی.
     */
    public static function format(
        DateTimeInterface|string|null $date,
        string $format = 'Y/m/d',
        bool $persianDigits = false,
        string $timezone = 'Asia/Tehran',
    ): ?string {
        if ($date === null) {
            return null;
        }

        $carbon = $date instanceof DateTimeInterface
            ? Carbon::instance($date)->copy()->timezone($timezone)
            : Carbon::parse($date)->timezone($timezone);

        [$jy, $jm, $jd] = self::gregorianToJalali($carbon->year, $carbon->month, $carbon->day);

        $formatted = strtr($format, [
            'Y' => (string) $jy,
            'y' => substr((string) $jy, -2),
            'm' => str_pad((string) $jm, 2, '0', STR_PAD_LEFT),
            'n' => (string) $jm,
            'F' => self::MONTHS[$jm],
            'd' => str_pad((string) $jd, 2, '0', STR_PAD_LEFT),
            'j' => (string) $jd,
            'l' => self::WEEKDAYS[$carbon->dayOfWeek],
            'H' => $carbon->format('H'),
            'i' => $carbon->format('i'),
            's' => $carbon->format('s'),
        ]);

        return $persianDigits ? self::toPersianDigits($formatted) : $formatted;
    }

    /**
     * تبدیل رشته تاریخ شمسی (مثل 1405/10/04 یا ۱۴۰۵-۱۰-۰۴ 14:30) به شیء Carbon میلادی.
     */
    public static function parse(string $jalaliDate, string $timezone = 'Asia/Tehran'): Carbon
    {
        $normalized = trim(self::toEnglishDigits($jalaliDate));
        $parts = preg_split('/[\/\-\s:]+/', $normalized);

        if (! is_array($parts) || count($parts) < 3) {
            throw new InvalidArgumentException("فرمت تاریخ شمسی نامعتبر است: {$jalaliDate}");
        }

        return self::fromDate(
            year: (int) $parts[0],
            month: (int) $parts[1],
            day: (int) $parts[2],
            hour: (int) ($parts[3] ?? 0),
            minute: (int) ($parts[4] ?? 0),
            second: (int) ($parts[5] ?? 0),
            timezone: $timezone,
        );
    }

    /**
     * ساخت شیء Carbon میلادی از اجزای تاریخ شمسی.
     */
    public static function fromDate(
        int $year,
        int $month,
        int $day,
        int $hour = 0,
        int $minute = 0,
        int $second = 0,
        string $timezone = 'Asia/Tehran',
    ): Carbon {
        [$gy, $gm, $gd] = self::jalaliToGregorian($year, $month, $day);

        return Carbon::create($gy, $gm, $gd, $hour, $minute, $second, $timezone);
    }

    /**
     * @return array{0: int, 1: int, 2: int}
     */
    public static function gregorianToJalali(int $gYear, int $gMonth, int $gDay): array
    {
        $gDaysInMonth = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        $jDaysInMonth = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];

        $gy = $gYear - 1600;
        $gm = $gMonth - 1;
        $gd = $gDay - 1;

        $gDayNo = 365 * $gy + intdiv($gy + 3, 4) - intdiv($gy + 99, 100) + intdiv($gy + 399, 400);

        for ($i = 0; $i < $gm; $i++) {
            $gDayNo += $gDaysInMonth[$i];
        }

        if ($gm > 1 && (($gy % 4 === 0 && $gy % 100 !== 0) || ($gy % 400 === 0))) {
            $gDayNo++;
        }

        $gDayNo += $gd;
        $jDayNo = $gDayNo - 79;

        $jNp = intdiv($jDayNo, 12053);
        $jDayNo %= 12053;

        $jy = 979 + 33 * $jNp + 4 * intdiv($jDayNo, 1461);
        $jDayNo %= 1461;

        if ($jDayNo >= 366) {
            $jy += intdiv($jDayNo - 1, 365);
            $jDayNo = ($jDayNo - 1) % 365;
        }

        for ($i = 0; $i < 11 && $jDayNo >= $jDaysInMonth[$i]; $i++) {
            $jDayNo -= $jDaysInMonth[$i];
        }

        return [$jy, $i + 1, $jDayNo + 1];
    }

    /**
     * @return array{0: int, 1: int, 2: int}
     */
    public static function jalaliToGregorian(int $jYear, int $jMonth, int $jDay): array
    {
        $gDaysInMonth = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        $jDaysInMonth = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];

        $jy = $jYear - 979;
        $jm = $jMonth - 1;
        $jd = $jDay - 1;

        $jDayNo = 365 * $jy + intdiv($jy, 33) * 8 + intdiv(($jy % 33) + 3, 4);

        for ($i = 0; $i < $jm; $i++) {
            $jDayNo += $jDaysInMonth[$i];
        }

        $jDayNo += $jd;
        $gDayNo = $jDayNo + 79;

        $gy = 1600 + 400 * intdiv($gDayNo, 146097);
        $gDayNo %= 146097;

        $leap = true;

        if ($gDayNo >= 36525) {
            $gDayNo--;
            $gy += 100 * intdiv($gDayNo, 36524);
            $gDayNo %= 36524;

            if ($gDayNo >= 365) {
                $gDayNo++;
            } else {
                $leap = false;
            }
        }

        $gy += 4 * intdiv($gDayNo, 1461);
        $gDayNo %= 1461;

        if ($gDayNo >= 366) {
            $leap = false;
            $gDayNo--;
            $gy += intdiv($gDayNo, 365);
            $gDayNo %= 365;
        }

        for ($i = 0; $gDayNo >= $gDaysInMonth[$i] + ($i === 1 && $leap ? 1 : 0); $i++) {
            $gDayNo -= $gDaysInMonth[$i] + ($i === 1 && $leap ? 1 : 0);
        }

        return [$gy, $i + 1, $gDayNo + 1];
    }

    public static function toPersianDigits(string $value): string
    {
        return strtr($value, [
            '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
            '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
        ]);
    }

    public static function toEnglishDigits(string $value): string
    {
        return strtr($value, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);
    }
}
