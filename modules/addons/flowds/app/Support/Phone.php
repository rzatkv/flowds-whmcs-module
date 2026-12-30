<?php
/**
 * FlowDS WHMCS module — phone number normalization.
 *
 * WHMCS stores numbers with grouping spaces and the +98 country code
 * (for example "+98 912 345 6789"). FlowDS must receive the plain
 * Iranian local format with no spaces and no country code:
 * 09xxxxxxxxx.
 */

namespace WHMCS\Module\Addon\Flowds\Support;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

final class Phone
{
    /**
     * Normalize a phone number for FlowDS.
     *
     * Removes every separator WHMCS may have inserted (spaces, dashes,
     * parentheses), converts Persian/Arabic digits to Latin, and strips
     * the Iranian country prefix (+98, 0098 or a leading 98) so the
     * result is the local 09xxxxxxxxx format. A bare 9xxxxxxxxx also
     * gains its leading 0. Non-Iranian numbers keep their digits only.
     */
    public static function normalize($value): string
    {
        $digits = preg_replace('/\D+/', '', self::latinDigits((string) $value));
        if ($digits === null || $digits === '') {
            return '';
        }
        // Iranian mobile: take the final 9xxxxxxxxx, whatever prefix
        // WHMCS or the client field put before it (+98, 0098, 98, 0,
        // or a stray prefix such as 10 in 109197157139).
        if (preg_match('/(9\d{9})$/', $digits, $m)) {
            return '0' . $m[1];
        }
        return $digits;
    }

    private static function latinDigits(string $value): string
    {
        return strtr($value, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);
    }
}
