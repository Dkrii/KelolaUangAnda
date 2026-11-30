<?php

namespace App\Support;

final class Money
{
    public static function normalize(string|int|float $amount): string
    {
        if (is_int($amount)) {
            return number_format($amount, 2, '.', '');
        }

        if (is_float($amount)) {
            return number_format($amount, 2, '.', '');
        }

        $amount = trim($amount);

        return bcadd($amount === '' ? '0' : $amount, '0', 2);
    }

    public static function add(string|int|float ...$amounts): string
    {
        $total = '0.00';

        foreach ($amounts as $amount) {
            $total = bcadd($total, self::normalize($amount), 2);
        }

        return $total;
    }

    public static function sub(string|int|float $minuend, string|int|float $subtrahend): string
    {
        return bcsub(self::normalize($minuend), self::normalize($subtrahend), 2);
    }

    public static function isNegative(string|int|float $amount): bool
    {
        return bccomp(self::normalize($amount), '0', 2) < 0;
    }

    public static function format(string|int|float|null $amount, ?string $currency = null): string
    {
        $currency = strtoupper($currency ?: (auth()->user()?->currency ?: 'IDR'));
        $num = is_numeric($amount) ? (float) $amount : 0.0;

        $localeMap = [
            'IDR' => 'id_ID',
            'USD' => 'en_US',
            'EUR' => 'de_DE',
            'SGD' => 'en_SG',
            'JPY' => 'ja_JP',
        ];

        $locale = $localeMap[$currency] ?? 'id_ID';
        $decimals = in_array($currency, ['IDR', 'JPY'], true) ? 0 : 2;

        try {
            $formatter = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
            $formatter->setAttribute(\NumberFormatter::FRACTION_DIGITS, $decimals);
            $res = $formatter->formatCurrency($num, $currency);
            if ($res !== false) {
                return $res;
            }
        } catch (\Throwable $e) {
            // fallback below
        }

        $symbolMap = [
            'IDR' => 'Rp ',
            'USD' => '$',
            'EUR' => '€',
            'SGD' => 'S$',
            'JPY' => '¥',
        ];

        $prefix = $symbolMap[$currency] ?? ($currency.' ');
        $formattedNum = in_array($currency, ['IDR', 'JPY'], true)
            ? number_format($num, 0, ',', '.')
            : number_format($num, 2, '.', ',');

        return $prefix.$formattedNum;
    }
}
