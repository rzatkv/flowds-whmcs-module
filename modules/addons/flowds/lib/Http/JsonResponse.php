<?php
/**
 * FlowDS WHMCS module — Ajax JSON response.
 *
 * The output buffer is cleaned and JSON is echoed before WHMCS can
 * wrap it in the admin template. The shape is the contract with
 * assets/js: {ok, data, error}. The API key is redacted from the
 * whole payload.
 */

namespace WHMCS\Module\Addon\Flowds\Http;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Support\Redactor;

final class JsonResponse
{
    /**
     * Echo the JSON envelope and end the request.
     *
     * @param mixed $data
     */
    public static function send(bool $ok, $data, ?string $error, int $httpStatus, ?string $secret): void
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        if (!headers_sent()) {
            http_response_code($httpStatus);
            header('Content-Type: application/json; charset=utf-8');
            header('Cache-Control: no-store, no-cache, must-revalidate');
        }
        echo json_encode(
            Redactor::sanitize(
                ['ok' => $ok, 'data' => $data, 'error' => $error],
                $secret
            ),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
        die;
    }
}
