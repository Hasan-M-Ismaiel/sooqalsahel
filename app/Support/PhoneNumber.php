<?php

namespace App\Support;

class PhoneNumber
{
    private const DIGITS = [
        '٠' => '0',
        '١' => '1',
        '٢' => '2',
        '٣' => '3',
        '٤' => '4',
        '٥' => '5',
        '٦' => '6',
        '٧' => '7',
        '٨' => '8',
        '٩' => '9',
        '۰' => '0',
        '۱' => '1',
        '۲' => '2',
        '۳' => '3',
        '۴' => '4',
        '۵' => '5',
        '۶' => '6',
        '۷' => '7',
        '۸' => '8',
        '۹' => '9',
    ];

    /** يرجع الرقم بصيغة 9639XXXXXXXX إذا كان جوّالاً سورياً، وإلا null */
    public static function syrianMobile(?string $raw): ?string
    {
        if ($raw === null || trim($raw) === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', strtr($raw, self::DIGITS));

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '963' . substr($digits, 1);
        } elseif (preg_match('/^9\d{8}$/', $digits)) {
            $digits = '963' . $digits;
        }

        return preg_match('/^9639\d{8}$/', $digits) ? $digits : null;
    }

    /** 963944123456 → 0944 ••• 456 */
    public static function mask(string $digits): string
    {
        $local = '0' . substr($digits, 3);

        return substr($local, 0, 4) . ' ••• ' . substr($local, -3);
    }

    /** أول رقم جوّال سوري صالح من قائمة أرقام (واتساب ثم الهاتف) */
    public static function firstSyrianMobile(?string ...$raws): ?string
    {
        foreach ($raws as $raw) {
            if ($number = self::syrianMobile($raw)) {
                return $number;
            }
        }

        return null;
    }
}
