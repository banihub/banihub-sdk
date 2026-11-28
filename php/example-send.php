<?php

declare(strict_types=1);

require __DIR__ . '/BaniHubClient.php';

$apiKey = getenv('BANIHUB_API_KEY') ?: 'YOUR_BANIHUB_API_KEY';
$client = new BaniHubClient($apiKey);

$result = $client->sendEmail([
    'from_email' => 'noreply@yourdomain.com',
    'to_email' => 'customer@example.com',
    'subject' => 'Your Verification Code',
    'html_body' => '<p>Hello {{name}},</p><p>Your verification code is <strong>482910</strong>.</p>',
    'substitutions' => [
        '{{name}}' => 'Rahim',
    ],
    'opt_in_confirmed' => true,
    'categories' => ['otp', 'auth'],
], 'otp-user-42-' . date('YmdHis'));

echo "HTTP {$result['status']}\n";
print_r($result['data']);
