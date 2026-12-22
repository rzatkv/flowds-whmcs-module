<?php
/**
 * FlowDS WHMCS module — client for the FlowDS public web service.
 *
 * Base URL and API key come from the addon module settings
 * (SettingsRepository); nothing is hard-coded here. Paths are relative to
 * the configured base (panel domain + /api/v1/), authentication is a
 * Bearer token, bodies are JSON. The API key is never logged.
 *
 * Every method returns:
 *   ['ok' => bool, 'status' => int, 'data' => mixed, 'error' => string]
 * where data is the decoded JSON body (null when there is none) and
 * error is '' on success, otherwise the API's own error text.
 */

namespace WHMCS\Module\Addon\Flowds\Application;

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use WHMCS\Module\Addon\Flowds\Repository\SettingsRepository;

final class ApiClient
{
    private string $baseUrl;
    private string $apiKey;

    public function __construct(string $baseUrl, string $apiKey)
    {
        $baseUrl = trim($baseUrl);
        $this->baseUrl = $baseUrl === '' ? '' : rtrim($baseUrl, '/') . '/';
        $this->apiKey = trim($apiKey);
    }

    public static function fromSettings(): self
    {
        $settings = SettingsRepository::get();
        return new self($settings['base_url'], $settings['api_key']);
    }

    // ------------------------------------------------------------------
    // Endpoints (see FlowDS docs_data.py ENDPOINTS)
    // ------------------------------------------------------------------

    /** Lightweight connectivity check: GET devices/?page_size=1 */
    public function ping(): array
    {
        return $this->request('GET', 'devices/', ['page_size' => 1]);
    }

    public function devices(array $q = []): array
    {
        return $this->request('GET', 'devices/', $q);
    }

    public function monitors(array $q = []): array
    {
        return $this->request('GET', 'monitors/', $q);
    }

    public function customers(array $q = []): array
    {
        return $this->request('GET', 'customers/', $q);
    }

    public function customerExists(string $code): array
    {
        return $this->request('GET', 'customers/exists/', ['customer_code' => $code]);
    }

    public function createCustomer(array $d): array
    {
        return $this->request('POST', 'customers/', [], $d);
    }

    public function updateCustomer(string $code, array $d): array
    {
        return $this->request('PATCH', 'customers/' . rawurlencode($code) . '/', [], $d);
    }

    public function services(array $q = []): array
    {
        return $this->request('GET', 'services/', $q);
    }

    public function createService(array $d): array
    {
        return $this->request('POST', 'services/', [], $d);
    }

    public function usage(string $code): array
    {
        return $this->request('GET', 'services/' . rawurlencode($code) . '/usage/');
    }

    /**
     * @param int|float|string $gb GiB amount, decimals allowed.
     * @param string $idempotencyKey Stable per-purchase key: FlowDS applies
     *        a purchase with the same key only once, so a timeout followed
     *        by a queue retry can never add the traffic twice. The same key
     *        must be sent on every attempt for the same purchase.
     */
    public function addTraffic(string $code, $gb, string $note = '', string $idempotencyKey = ''): array
    {
        $body = ['gb' => is_numeric($gb) ? $gb + 0 : $gb];
        if ($note !== '') {
            $body['note'] = $note;
        }
        if ($idempotencyKey !== '') {
            $body['idempotency_key'] = $idempotencyKey;
        }
        return $this->request(
            'POST',
            'services/' . rawurlencode($code) . '/add-traffic/',
            [],
            $body
        );
    }

    /** @param string $action limit|block|unlimit|unblock */
    public function control(string $code, string $action): array
    {
        if (!in_array($action, ['limit', 'block', 'unlimit', 'unblock'], true)) {
            return $this->failure(0, 'Invalid control action: ' . $action);
        }
        return $this->request(
            'POST',
            'services/' . rawurlencode($code) . '/' . $action . '/',
            [],
            []
        );
    }

    public function renew(string $code, ?string $nextStartsAt, ?string $nextEndsAt): array
    {
        $body = [];
        if ($nextStartsAt !== null && $nextStartsAt !== '') {
            $body['next_starts_at'] = $nextStartsAt;
        }
        if ($nextEndsAt !== null && $nextEndsAt !== '') {
            $body['next_ends_at'] = $nextEndsAt;
        }
        return $this->request(
            'POST',
            'services/' . rawurlencode($code) . '/renew/',
            [],
            $body
        );
    }

    /**
     * Correct the current period end date immediately (admin next-due
     * edit sync). Requires the services.write API permission.
     */
    public function updatePeriod(string $code, string $endsAtIso): array
    {
        return $this->request(
            'PATCH',
            'services/' . rawurlencode($code) . '/period/',
            [],
            ['ends_at' => $endsAtIso]
        );
    }

    public function endService(string $code): array
    {
        return $this->request(
            'POST',
            'services/' . rawurlencode($code) . '/end/',
            [],
            []
        );
    }

    public function charts(array $q = []): array
    {
        return $this->request('GET', 'charts/', $q);
    }

    public function purchases(array $q = []): array
    {
        return $this->request('GET', 'purchases/', $q);
    }

    /**
     * Follow a paginated list endpoint to the end.
     *
     * $fn receives the query array (page/page_size merged in) and must
     * return one of this client's result arrays, e.g.
     *   $api->allPages(fn (array $q) => $api->services($q), ['status' => 'active'])
     *
     * On success the merged envelope is returned:
     *   data = ['count' => total, 'next' => null, 'previous' => null,
     *           'results' => [...all rows...]]
     * On any page failing, that page's error array is returned as-is.
     */
    public function allPages(callable $fn, array $q = []): array
    {
        $results = [];
        $page = 1;
        $maxPages = 1000;

        while ($page <= $maxPages) {
            $query = array_merge($q, ['page' => $page, 'page_size' => 200]);
            $result = $fn($query);
            if (!is_array($result) || empty($result['ok'])) {
                return is_array($result)
                    ? $result
                    : $this->failure(0, 'Invalid response while paging.');
            }

            $data = $result['data'] ?? null;
            if (!is_array($data) || !isset($data['results']) || !is_array($data['results'])) {
                // Not a paginated envelope; hand it back untouched.
                return $result;
            }

            $results = array_merge($results, $data['results']);
            $count = isset($data['count']) ? (int) $data['count'] : count($results);
            $hasNext = !empty($data['next']) || count($results) < $count;
            if (!$hasNext || count($data['results']) === 0) {
                return [
                    'ok' => true,
                    'status' => (int) ($result['status'] ?? 200),
                    'data' => [
                        'count' => $count,
                        'next' => null,
                        'previous' => null,
                        'results' => $results,
                    ],
                    'error' => '',
                ];
            }
            $page++;
        }

        return $this->failure(0, 'Too many pages while reading the list.');
    }

    // ------------------------------------------------------------------
    // Transport
    // ------------------------------------------------------------------

    private function request(
        string $method,
        string $path,
        array $query = [],
        ?array $body = null
    ): array {
        if ($this->baseUrl === '' || $this->apiKey === '') {
            return $this->failure(
                0,
                'FlowDS API is not configured (base URL or API key is empty).'
            );
        }

        $query = array_filter(
            $query,
            static fn ($v) => $v !== null && $v !== ''
        );
        $url = $this->baseUrl . ltrim($path, '/');
        if ($query !== []) {
            $url .= '?' . http_build_query($query);
        }

        $headers = [
            'Authorization: Bearer ' . $this->apiKey,
            'Accept: application/json',
        ];
        $payload = null;
        if ($body !== null) {
            $payload = $body === []
                ? '{}'
                : json_encode($body, JSON_UNESCAPED_UNICODE);
            $headers[] = 'Content-Type: application/json';
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);
        if ($payload !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        }

        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        $action = $method . ' ' . $path;
        $requestSummary = [
            'method' => $method,
            'path' => $path,
            'query' => $query,
            'body' => $body,
        ];

        if ($raw === false) {
            $message = 'Connection to FlowDS API failed'
                . ($curlError !== '' ? ': ' . $curlError : '.');
            $this->log($action, $requestSummary, $message);
            return $this->failure(0, $message);
        }

        $data = null;
        if (is_string($raw) && trim($raw) !== '') {
            $decoded = json_decode($raw, true);
            $data = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        }

        $ok = $status >= 200 && $status < 300;
        $error = $ok ? '' : $this->extractError($data, $status);

        $this->log(
            $action,
            $requestSummary,
            'HTTP ' . $status . ' ' . substr((string) $raw, 0, 2000)
        );

        return [
            'ok' => $ok,
            'status' => $status,
            'data' => $data,
            'error' => $error,
        ];
    }

    private function failure(int $status, string $error): array
    {
        return ['ok' => false, 'status' => $status, 'data' => null, 'error' => $error];
    }

    /**
     * Pull a human-readable error out of an API JSON body: detail, error,
     * message or code (DRF field-error maps are flattened), falling back
     * to the HTTP status text.
     */
    private function extractError($data, int $status): string
    {
        $message = '';
        $code = '';

        if (is_array($data)) {
            foreach (['detail', 'error', 'message'] as $key) {
                if (isset($data[$key])) {
                    $message = $this->flattenErrorValue($data[$key]);
                    if ($message !== '') {
                        break;
                    }
                }
            }
            if (isset($data['code']) && is_scalar($data['code'])) {
                $code = (string) $data['code'];
            }
            if ($message === '') {
                // DRF validation map: {"field": ["message", ...], ...}
                $parts = [];
                foreach ($data as $field => $value) {
                    $text = $this->flattenErrorValue($value);
                    if ($text !== '') {
                        $parts[] = $field . ': ' . $text;
                    }
                }
                $message = implode('; ', $parts);
            }
        } elseif (is_string($data) && trim($data) !== '') {
            $message = trim($data);
        }

        if ($message !== '' && $code !== '' && !str_contains($message, $code)) {
            $message .= ' (' . $code . ')';
        }
        if ($message === '') {
            $message = $code !== '' ? $code : self::statusText($status);
        }
        return $message;
    }

    private function flattenErrorValue($value): string
    {
        if (is_string($value)) {
            return trim($value);
        }
        if (is_scalar($value)) {
            return (string) $value;
        }
        if (is_array($value)) {
            $parts = [];
            foreach ($value as $item) {
                $text = $this->flattenErrorValue($item);
                if ($text !== '') {
                    $parts[] = $text;
                }
            }
            return implode('; ', $parts);
        }
        return '';
    }

    private static function statusText(int $status): string
    {
        $texts = [
            400 => 'Bad request',
            401 => 'Unauthorized (check the API key)',
            403 => 'Forbidden (the API key lacks the required permission)',
            404 => 'Not found',
            405 => 'Method not allowed',
            409 => 'Conflict',
            422 => 'Unprocessable entity',
            429 => 'Too many requests',
            500 => 'FlowDS server error',
            502 => 'FlowDS gateway error',
            503 => 'FlowDS service unavailable',
        ];
        return 'HTTP ' . $status
            . (isset($texts[$status]) ? ' ' . $texts[$status] : '');
    }

    /**
     * Module log with the API key redacted. The key is never part of the
     * request summary; it is scrubbed from the response text and passed
     * in replaceVars as a second line of defence.
     */
    private function log(string $action, array $params, string $responseSummary): void
    {
        if (!function_exists('logModuleCall')) {
            return;
        }
        $replaceVars = [];
        if ($this->apiKey !== '') {
            $responseSummary = str_replace($this->apiKey, '***', $responseSummary);
            $replaceVars[$this->apiKey] = '***';
        }
        try {
            logModuleCall('flowds', $action, $params, $responseSummary, '', $replaceVars);
        } catch (\Throwable $e) {
            // Logging must never break the API call itself.
        }
    }
}
