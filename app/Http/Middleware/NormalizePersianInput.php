<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TransformsRequest;

class NormalizePersianInput extends TransformsRequest
{
    /**
     * فیلدهایی که نباید دستکاری شوند (رمزهای عبور و داده‌های امضاشده Livewire).
     *
     * @var list<string>
     */
    protected array $except = [
        'current_password',
        'password',
        'password_confirmation',
        'snapshot',
        'checksum',
    ];

    /**
     * تبدیل اعداد فارسی/عربی به انگلیسی و حروف «ي / ى / ك» به «ی / ک».
     */
    protected function transform($key, $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        $attribute = str_contains((string) $key, '.')
            ? substr((string) $key, strrpos((string) $key, '.') + 1)
            : (string) $key;

        if (in_array($attribute, $this->except, true)) {
            return $value;
        }

        return strtr($value, [
            'ي' => 'ی',
            'ى' => 'ی',
            'ك' => 'ک',
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);
    }
}
