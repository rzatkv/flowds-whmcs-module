<?php
/**
 * FlowDS WHMCS module — secret redaction for output data.
 *
 * The API key must never reach the browser or a log line; every
 * payload leaving the module passes through here.
 */

namespace WHMCS\Module\Addon\Flowds\Support;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

final class Redactor
{
    /** Recursively strip the API key (and any secret) out of output data. */
    public static function sanitize($data, ?string $secret)
    {
        if ($secret === null || $secret === '') {
            return $data;
        }
        if (is_string($data)) {
            return str_replace($secret, '***', $data);
        }
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = self::sanitize($value, $secret);
            }
        }
        return $data;
    }
}
