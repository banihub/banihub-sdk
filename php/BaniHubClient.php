<?php

declare(strict_types=1);

/**
 * Lightweight BaniHub Email API v1 PHP Client (Zero external dependencies, requires ext-curl & ext-json).
 */
final class BaniHubClient
{
    private string $apiKey;
    private string $baseUrl;
    private int $timeoutSeconds;

    public function __construct(
        string $apiKey,
        string $baseUrl = 'https://api.banihub.com/api/v1',
        int $timeoutSeconds = 15
    ) {
        $this->apiKey = trim($apiKey);
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->timeoutSeconds = max(1, $timeoutSeconds);
    }

    /**
     * Send a transactional or batch email via POST /emails/send.
     *
     * @param  array<string, mixed>  $payload
     * @return array{status: int, data: array<string, mixed>}
     */
    public function sendEmail(array $payload, ?string $idempotencyKey = null): array
    {
        $headers = [];
        if ($idempotencyKey !== null && trim($idempotencyKey) !== '') {
            $headers[] = 'Idempotency-Key: ' . trim($idempotencyKey);
        }

        return $this->request('POST', '/emails/send', $payload, $headers);
    }

    /**
     * Fetch workspace email delivery & engagement stats via GET /stats.
     *
     * @return array{status: int, data: array<string, mixed>}
     */
    public function getStats(): array
    {
        return $this->request('GET', '/stats');
    }

    /**
     * List saved templates via GET /templates.
     *
     * @return array{status: int, data: array<string, mixed>}
     */
    public function getTemplates(): array
    {
        return $this->request('GET', '/templates');
    }

    /**
     * @param  array<string, mixed>|null  $body
     * @param  array<int, string>  $extraHeaders
     * @return array{status: int, data: array<string, mixed>}
     */
    private function request(string $method, string $path, ?array $body = null, array $extraHeaders = []): array
    {
        $ch = curl_init($this->baseUrl . $path);
        if ($ch === false) {
            throw new RuntimeException('Failed to initialize cURL.');
        }

        $headers = array_merge([
            'Authorization: Bearer ' . $this->apiKey,
            'Accept: application/json',
            'Content-Type: application/json',
        ], $extraHeaders);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => $this->timeoutSeconds,
            CURLOPT_CONNECTTIMEOUT => 5,
        ]);

        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        }

        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            throw new RuntimeException('BaniHub API request failed: ' . $error);
        }

        $decoded = json_decode((string) $raw, true);

        return [
            'status' => $status,
            'data' => is_array($decoded) ? $decoded : ['raw' => $raw],
        ];
    }
}
