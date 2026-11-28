<?php

declare(strict_types=1);

/**
 * Verify BaniHub Outbound Webhook Signature (`X-BaniHub-Signature-V2: t=<unix>,v1=<hex>`).
 */
function verifyBaniHubWebhookSignature(
    string $rawBody,
    string $signatureHeader,
    string $webhookSecret,
    int $toleranceSeconds = 300
): bool {
    $parts = [];
    foreach (explode(',', $signatureHeader) as $segment) {
        $kv = explode('=', trim($segment), 2);
        if (count($kv) === 2) {
            $parts[$kv[0]] = $kv[1];
        }
    }

    if (empty($parts['t']) || empty($parts['v1']) || ! ctype_digit($parts['t'])) {
        return false;
    }

    $timestamp = (int) $parts['t'];
    if (abs(time() - $timestamp) > $toleranceSeconds) {
        return false;
    }

    $expected = hash_hmac('sha256', $timestamp . '.' . $rawBody, $webhookSecret);

    return hash_equals($expected, $parts['v1']);
}

// Example usage in a webhook receiver endpoint:
$rawPayload = file_get_contents('php://input') ?: '';
$sigHeader = $_SERVER['HTTP_X_BANIHUB_SIGNATURE_V2'] ?? '';
$secret = getenv('BANIHUB_WEBHOOK_SECRET') ?: '';

if ($secret !== '' && ! verifyBaniHubWebhookSignature($rawPayload, $sigHeader, $secret)) {
    http_response_code(401);
    exit('Invalid signature');
}

$event = json_decode($rawPayload, true);
// Process $event['event'] (e.g. delivered, opened, clicked, bounced, complained, unsubscribed)
http_response_code(200);
echo 'OK';
