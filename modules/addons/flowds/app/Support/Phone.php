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
        if (strpos($digits, '0098') === 0) {
            $digits = substr($digits, 4);
        } elseif (strpos($digits, '98') === 0 && strlen($digits) === 12) {
            $digits = substr($digits, 2);
        }
        if (strlen($digits) === 10 && $digits[0] === '9') {
            $digits = '0' . $digits;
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
