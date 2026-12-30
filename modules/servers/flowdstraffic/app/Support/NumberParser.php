<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\FlowdsTraffic\Support;

/** Tolerant numeric parsing for admin-entered values. */
final class NumberParser
{
    /**
     * Parse a number that may contain Persian/Arabic digits, thousands
     * separators or a Persian decimal separator. Returns float or null.
     */
    public static function parse($value)
    {        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }
        if (!is_string($value)) {
            return null;
        }
        $value = strtr(trim($value), [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            '٫' => '.', '٬' => '', ',' => '', ' ' => '',
        ]);
        if ($value === '' || !is_numeric($value)) {
            return null;
        }
        return (float) $value;
    }
}
