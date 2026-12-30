<?php
/** ApiTransport — extracted from ApiClient; same methods, same behavior. */

namespace WHMCS\Module\Addon\Flowds\Services\Concerns;

use WHMCS\Module\Addon\Flowds\Models\Setting;

trait ApiTransport
{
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

}
