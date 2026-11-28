# BaniHub Email API v1 — Official SDKs, Examples & Webhook Verification

Official integration examples, lightweight clients, webhook signature verifiers, OpenAPI 3.1 specification, and Postman Collection for the **BaniHub Email Delivery API** (`https://api.banihub.com`).

- **Website:** [https://banihub.com](https://banihub.com)
- **Developer Portal:** [https://banihub.com/developers](https://banihub.com/developers)
- **Dashboard & API Keys:** [https://app.banihub.com/client/api-keys](https://app.banihub.com/client/api-keys)
- **Pricing:** [https://banihub.com/pricing](https://banihub.com/pricing)

---

## Base URL & Authentication

All REST API v1 requests must be sent over HTTPS to:

```text
https://api.banihub.com/api/v1
```

Authenticate using your scoped API key in the `Authorization` header:

```http
Authorization: Bearer YOUR_BANIHUB_API_KEY
Content-Type: application/json
Accept: application/json
```

> **Idempotency Support:** Pass an `Idempotency-Key` header (up to 128 characters) on `POST /v1/emails/send` to safely retry network timeouts without sending duplicate emails (24-hour replay window).

---

## Available Endpoints

| Method | Endpoint | Scope | Description |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/v1/emails/send` | `mail.send` | Queue single or batch (`to_emails`) transactional emails |
| `POST` | `/api/v1/mail/send` | `mail.send` | Alias for `/api/v1/emails/send` |
| `GET` | `/api/v1/stats` | `stats.read` | Retrieve workspace delivery, open, click & bounce telemetry |
| `GET` | `/api/v1/templates` | `templates` | List saved HTML & plain-text email templates |

---

## Quickstart Examples

### 1. cURL

```bash
curl -X POST https://api.banihub.com/api/v1/emails/send \
  -H "Authorization: Bearer YOUR_BANIHUB_API_KEY" \
  -H "Content-Type: application/json" \
  -H "Idempotency-Key: order-1042-receipt" \
  -d '{
    "from_email": "noreply@yourdomain.com",
    "to_email": "customer@example.com",
    "subject": "Your Order #1042 Receipt",
    "html_body": "<p>Thank you for your order! Your code is <strong>482910</strong>.</p>",
    "opt_in_confirmed": true
  }'
```

### 2. PHP (Zero-Dependency Client)

See [`php/BaniHubClient.php`](./php/BaniHubClient.php) and [`php/example-send.php`](./php/example-send.php):

```php
require __DIR__ . '/php/BaniHubClient.php';

$client = new BaniHubClient(getenv('BANIHUB_API_KEY'));

$response = $client->sendEmail([
    'from_email' => 'noreply@yourdomain.com',
    'to_email' => 'customer@example.com',
    'subject' => 'Your Verification Code',
    'html_body' => '<p>Your OTP code is <strong>123456</strong>.</p>',
    'opt_in_confirmed' => true,
], 'otp-user-99');
```

### 3. Node.js (Native `fetch`, Node 18+)

See [`nodejs/banihub.js`](./nodejs/banihub.js) and [`nodejs/example-send.js`](./nodejs/example-send.js):

```js
import { BaniHubClient } from './nodejs/banihub.js';

const client = new BaniHubClient(process.env.BANIHUB_API_KEY);

const result = await client.sendEmail({
  from_email: 'noreply@yourdomain.com',
  to_email: 'customer@example.com',
  subject: 'Welcome to Our App',
  html_body: '<p>Hello {{name}}, your account is active.</p>',
  substitutions: { '{{name}}': 'Rahim' },
  opt_in_confirmed: true,
}, 'welcome-rahim-1');
```

### 4. Python (`requests`)

See [`python/banihub.py`](./python/banihub.py):

```python
from banihub import BaniHubClient

client = BaniHubClient("YOUR_BANIHUB_API_KEY")
res = client.send_email(
    from_email="noreply@yourdomain.com",
    to_email="customer@example.com",
    subject="Password Reset",
    html_body="<p>Click here to reset your password.</p>",
    opt_in_confirmed=True,
    idempotency_key="reset-user-42"
)
print(res)
```

---

## Verifying Outbound Webhook Signatures

BaniHub signs every outbound webhook payload using HMAC-SHA256 with a Unix timestamp to prevent spoofing and replay attacks:

- Header: `X-BaniHub-Signature-V2: t=<unix_timestamp>,v1=<hmac_sha256_hex>`
- Signed message format: `"{timestamp}.{raw_request_body}"`
- Ready-to-use verifiers:
  - PHP: [`webhooks/verify-signature.php`](./webhooks/verify-signature.php)
  - Node.js: [`webhooks/verify-signature.js`](./webhooks/verify-signature.js)

---

## Postman & OpenAPI 3.1

- **Postman Collection:** [`postman/banihub-api-v1.postman_collection.json`](./postman/banihub-api-v1.postman_collection.json)
- **OpenAPI 3.1 Spec:** [`openapi/openapi.json`](./openapi/openapi.json)

---

## License

Released under the [MIT License](./LICENSE).
